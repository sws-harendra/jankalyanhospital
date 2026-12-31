<?php

namespace Tests\Feature;

use App\Models\AppointmentEnquiry;
use App\Models\ContactEnquiry;
use App\Models\Doctor;
use App\Models\HospitalSetting;
use App\Models\Service;
use App\Models\Speciality;
use App\Models\User;
use Database\Seeders\HospitalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HospitalWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(HospitalSeeder::class);
    }

    public function test_all_public_pages_load_successfully(): void
    {
        $doctor = Doctor::published()->firstOrFail();
        $speciality = Speciality::published()->firstOrFail();
        $service = Service::published()->firstOrFail();

        $routes = [
            route('home'),
            route('about'),
            route('doctors.index'),
            route('doctors.show', $doctor->slug),
            route('specialities.index'),
            route('specialities.show', $speciality->slug),
            route('services.index'),
            route('services.show', $service->slug),
            route('opd-charges'),
            route('facilities'),
            route('gallery'),
            route('contact'),
            route('appointment.create'),
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
        }
    }

    public function test_seo_sitemap_and_robots_render_properly(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee(route('doctors.index'));

        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap:');
    }

    public function test_doctors_search_and_speciality_filter_work(): void
    {
        $this->get(route('doctors.index', ['q' => 'Rajesh']))
            ->assertOk()
            ->assertSee('Dr. Rajesh Kumar Sharma');

        $this->get(route('doctors.index', ['speciality' => 'gynaecology']))
            ->assertOk()
            ->assertSee('Dr. Priya Verma');
    }

    public function test_contact_enquiry_submission_validates_and_saves(): void
    {
        $this->post(route('contact.store'), [])
            ->assertSessionHasErrors(['full_name', 'mobile_number', 'subject', 'message']);

        $this->post(route('contact.store'), [
            'full_name' => 'Mahesh Yadav',
            'mobile_number' => '+91 9876543210',
            'email' => 'mahesh@example.com',
            'subject' => 'OPD Timing Enquiry',
            'message' => 'Please share morning OPD timings for General Medicine.',
        ])->assertRedirect(route('contact'))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_enquiries', [
            'full_name' => 'Mahesh Yadav',
            'status' => 'new',
        ]);
    }

    public function test_appointment_enquiry_is_saved_as_pending_verification(): void
    {
        $doctor = Doctor::published()->firstOrFail();
        $speciality = Speciality::published()->firstOrFail();

        $this->post(route('appointment.store'), [
            'patient_name' => 'Kavita Singh',
            'mobile_number' => '9876543210',
            'doctor_id' => $doctor->id,
            'speciality_id' => $speciality->id,
            'preferred_date' => now()->addDay()->format('Y-m-d'),
            'preferred_time' => 'Morning (09:00 AM - 12:00 PM)',
            'message' => 'Routine checkup enquiry.',
        ])->assertRedirect(route('appointment.create'))
            ->assertSessionHas('appointment_success');

        $enquiry = AppointmentEnquiry::query()->where('patient_name', 'Kavita Singh')->firstOrFail();
        $this->assertSame('pending_verification', $enquiry->status);
        $this->assertStringStartsWith('JKEH-', $enquiry->reference_code);
    }

    public function test_admin_routes_require_authenticated_active_admin(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $nonAdmin = User::factory()->create([
            'role' => 'patient',
            'is_active' => true,
        ]);

        $this->actingAs($nonAdmin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_manage_doctors_with_image_upload_and_settings(): void
    {
        Storage::fake('public');

        $admin = User::query()->where('email', 'admin@jankalyanhospital.org')->firstOrFail();

        $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'Admin@12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();

        $speciality = Speciality::firstOrFail();
        $photo = UploadedFile::fake()->image('doctor.jpg', 400, 300);

        $this->post(route('admin.doctors.store'), [
            'name' => 'Dr. Suresh Nair',
            'qualification' => 'MBBS, DM (Cardiology)',
            'designation' => 'Consultant Cardiologist',
            'experience_years' => 10,
            'opd_fee' => '₹300',
            'consultation_type' => 'Specialist OPD',
            'available_days' => 'Mon - Fri',
            'opd_timing' => '10:00 AM - 01:00 PM',
            'sort_order' => 10,
            'speciality_ids' => [$speciality->id],
            'photo' => $photo,
            'is_published' => 1,
            'is_featured' => 1,
        ])->assertRedirect(route('admin.doctors.index'));

        $created = Doctor::query()->where('name', 'Dr. Suresh Nair')->firstOrFail();
        $this->assertNotNull($created->photo_path);
        Storage::disk('public')->assertExists($created->photo_path);

        // Toggle publish
        $this->patch(route('admin.doctors.toggle-publish', $created))->assertRedirect();
        $this->assertFalse($created->fresh()->is_published);

        // Hospital settings update reflects on public page
        $this->put(route('admin.settings.update'), [
            'active_tab' => 'profile',
            'hospital_name' => 'Jan Kalyan Charitable Emergency Hospital',
            'trust_name' => 'Run By Jan Kalyan Charitable Trust',
            'emergency_phone' => '+91 91111 22222',
            'primary_phone' => '+91 91111 33333',
            'address' => 'Main Road, Hospital Chowk',
        ])->assertRedirect();

        $this->assertSame('+91 91111 22222', HospitalSetting::current()->emergency_phone);
        $this->get(route('home'))->assertSee('+91 91111 22222');

        // Delete doctor
        $this->delete(route('admin.doctors.destroy', $created))->assertRedirect(route('admin.doctors.index'));
        $this->assertSoftDeleted('doctors', ['id' => $created->id]);
    }

    public function test_all_admin_modules_load_and_enquiry_verification_works(): void
    {
        $admin = User::query()->where('email', 'admin@jankalyanhospital.org')->firstOrFail();
        $this->actingAs($admin);

        $adminPages = [
            route('admin.dashboard'),
            route('admin.settings.edit', ['tab' => 'profile']),
            route('admin.settings.edit', ['tab' => 'about']),
            route('admin.settings.edit', ['tab' => 'website']),
            route('admin.homepage-sections.index'),
            route('admin.statistics.index'),
            route('admin.doctors.index'),
            route('admin.specialities.index'),
            route('admin.services.index'),
            route('admin.opd-charges.index'),
            route('admin.doctor-schedules.index'),
            route('admin.facilities.index'),
            route('admin.galleries.index'),
            route('admin.testimonials.index'),
            route('admin.faqs.index'),
            route('admin.appointment-enquiries.index'),
            route('admin.contact-enquiries.index'),
            route('admin.seo-settings.index'),
            route('admin.profile.edit'),
        ];

        foreach ($adminPages as $url) {
            $this->get($url)->assertOk();
        }

        // Verify admin can update appointment enquiry status
        $enquiry = AppointmentEnquiry::create([
            'reference_code' => 'JKEH-TEST-0001',
            'patient_name' => 'Test Patient',
            'mobile_number' => '9999999999',
            'preferred_date' => now()->addDay(),
            'preferred_time' => 'Morning',
            'status' => 'pending_verification',
        ]);

        $this->put(route('admin.appointment-enquiries.update', $enquiry), [
            'status' => 'verified',
            'admin_notes' => 'Confirmed with patient over phone.',
        ])->assertRedirect();

        $this->assertSame('verified', $enquiry->fresh()->status);
    }
}
