<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\HomepageSection;
use App\Models\HospitalSetting;
use App\Models\HospitalStatistic;
use App\Models\OpdCharge;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\Speciality;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $pickImg = function (string $preferred, ?string $fallback = null): ?string {
            if (file_exists(storage_path('app/public/' . $preferred))) {
                return $preferred;
            }
            if ($fallback && file_exists(storage_path('app/public/' . $fallback))) {
                return $fallback;
            }
            return null;
        };

        // 1. Default Admin Account
        User::query()->updateOrCreate(
            ['email' => 'admin@jankalyanhospital.org'],
            [
                'name' => 'Hospital Administrator',
                'password' => Hash::make('Admin@12345'),
                'role' => 'super_admin',
                'is_active' => true,
                'phone' => '+91 90000 00000',
            ]
        );

        // 2. Hospital Settings (Official Branding from Logo + Configurable Placeholders)
        HospitalSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'hospital_name' => 'Jan Kalyan Charitable Emergency Hospital',
                'trust_name' => 'Run By Jan Kalyan Charitable Trust',
                'tagline' => 'Compassionate Care, 24x7 Emergency Readiness, and Charitable Multi-Speciality Services',
                'logo_path' => 'images/logo.jpg',
                'emergency_phone' => '+91 90000 00001 (Demo)',
                'primary_phone' => '+91 90000 00002 (Demo)',
                'secondary_phone' => '+91 90000 00003 (Demo)',
                'whatsapp_number' => '+919000000002',
                'email' => 'info@jankalyanhospital.org',
                'address' => 'Hospital Campus Address (Update in Admin Panel -> Hospital Profile)',
                'city' => 'City Name',
                'state' => 'State',
                'pincode' => '000000',
                'google_maps_link' => 'https://maps.google.com',
                'opd_timings_summary' => 'Mon - Sat: 09:00 AM - 02:00 PM & 04:00 PM - 07:00 PM',
                'working_hours' => 'Emergency & Casualty: 24x7 Open | OPD: Mon - Sat',
                'hero_badge' => '24x7 Emergency & Multi-Speciality Charitable Care',
                'hero_heading' => 'Your Health, Our Priority. Compassionate Care, Advanced Treatment.',
                'hero_subheading' => 'Jan Kalyan Charitable Emergency Hospital, run by Jan Kalyan Charitable Trust, delivers dependable emergency stabilization, experienced OPD consultations, and essential diagnostic services with transparency and care.',
                'hero_image' => $pickImg('seed/hospital_building_1.jpg', 'seed/icu_ward_1.jpg'),
                'about_summary' => 'Jan Kalyan Charitable Emergency Hospital is a community-focused healthcare institution established under Jan Kalyan Charitable Trust to make ethical medical consultations, 24x7 emergency care, and diagnostic facilities accessible and transparent.',
                'history' => "Founded with a charitable mission by Jan Kalyan Charitable Trust, the hospital has been structured to bridge timely emergency care and dependable multi-speciality outpatient & inpatient services for families in the region.\n\n(Note: Hospital history and milestones can be updated directly from Admin Panel -> About Us Content.)",
                'mission' => 'To provide ethical, compassionate, and affordable emergency and multi-speciality healthcare to every patient with dignity and clinical integrity.',
                'vision' => 'To serve as a trusted community hospital recognized for 24x7 emergency readiness, transparent medical guidance, and patient-centred care.',
                'core_values' => [
                    'Compassionate Patient Care',
                    'Ethical Medical Practice',
                    '24x7 Emergency Readiness',
                    'Transparent Consultation Information',
                    'Clean & Hygienic Clinical Spaces',
                ],
                'infrastructure_summary' => 'Our campus includes a 24x7 Emergency & Casualty Ward, Intensive Care Unit (ICU), Operation Theatre, Pathology & Diagnostic Laboratory, Digital X-Ray, Pharmacy, Outpatient Consultation Chambers, and Inpatient Wards.',
                'why_choose_us_summary' => 'We combine qualified medical professionals, clear OPD schedules, charitable trust values, and essential emergency & diagnostic infrastructure under one roof.',
                'certifications' => [
                    'Run by Registered Charitable Trust (Update registration details in Admin Panel)',
                    '24x7 Emergency & Trauma Support Protocol',
                ],
                'opd_fee_note' => 'Consultation fees and timings are subject to change. Please contact the hospital for the latest information.',
                'footer_description' => 'Jan Kalyan Charitable Emergency Hospital — Run By Jan Kalyan Charitable Trust. Providing 24x7 emergency care, specialist OPD consultations, and diagnostic support.',
            ]
        );

        // 3. Homepage Sections
        $sections = [
            [
                'section_key' => 'hero',
                'badge' => '24x7 Emergency & Multi-Speciality Care',
                'title' => 'Your Health, Our Priority. Compassionate Care, Advanced Treatment.',
                'subtitle' => 'Jan Kalyan Charitable Emergency Hospital',
                'description' => 'Run by Jan Kalyan Charitable Trust — providing round-the-clock emergency response, specialist OPD consultations, ICU support, and reliable diagnostics.',
                'image_path' => $pickImg('seed/hospital_building_1.jpg', 'seed/icu_ward_1.jpg'),
                'primary_button_text' => 'Appointment Enquiry',
                'secondary_button_text' => 'Explore Services',
                'sort_order' => 1,
            ],
            [
                'section_key' => 'about',
                'badge' => 'About Our Hospital',
                'title' => 'Ethical & Compassionate Care Under Jan Kalyan Charitable Trust',
                'subtitle' => 'Community-Centred Multi-Speciality Hospital',
                'description' => 'We focus on timely emergency intervention, attentive doctor consultations, clean inpatient wards, and transparent healthcare guidance for every family.',
                'image_path' => $pickImg('seed/hospital_reception_1.jpg', 'seed/pharmacy_1.jpg'),
                'sort_order' => 2,
            ],
            [
                'section_key' => 'specialities',
                'badge' => 'Medical Departments',
                'title' => 'Our Medical Specialities',
                'subtitle' => 'Dedicated clinical departments led by qualified specialists.',
                'sort_order' => 3,
            ],
            [
                'section_key' => 'doctors',
                'badge' => 'Our Medical Team',
                'title' => 'Meet Our Experienced Doctors (Sample Demo Profiles)',
                'subtitle' => 'Update doctor profiles, qualifications, OPD schedules, and fees anytime from the Admin Panel.',
                'sort_order' => 4,
            ],
            [
                'section_key' => 'services',
                'badge' => 'Clinical & Diagnostic Services',
                'title' => 'Our Healthcare Services',
                'subtitle' => 'Emergency, OPD, IPD, ICU, Operation Theatre, Diagnostic Lab, and Pharmacy.',
                'sort_order' => 5,
            ],
            [
                'section_key' => 'opd_charges',
                'badge' => 'Transparent OPD Information',
                'title' => 'OPD Charges & Consultation Fees',
                'subtitle' => 'Indicative sample fee structure (configurable from Admin Panel).',
                'sort_order' => 6,
            ],
            [
                'section_key' => 'facilities',
                'badge' => 'Hospital Infrastructure',
                'title' => 'Hospital Facilities & Infrastructure',
                'subtitle' => 'Designed for rapid emergency care, hygiene, and patient comfort.',
                'sort_order' => 7,
            ],
            [
                'section_key' => 'why_choose_us',
                'badge' => 'Why Choose Us',
                'title' => 'Trusted Care with Charitable Trust Values',
                'subtitle' => 'Focused on clinical safety, patient dignity, and clear communication.',
                'sort_order' => 8,
            ],
            [
                'section_key' => 'testimonials',
                'badge' => 'Patient Feedback',
                'title' => 'Patient Testimonials (Sample Demo)',
                'subtitle' => 'Sample placeholder reviews for layout demonstration — manage real approved reviews in Admin Panel.',
                'sort_order' => 9,
            ],
            [
                'section_key' => 'gallery',
                'badge' => 'Hospital Campus',
                'title' => 'Photo Gallery',
                'subtitle' => 'Explore our hospital departments, ICU, pharmacy, ambulance, and facilities.',
                'sort_order' => 10,
            ],
            [
                'section_key' => 'faq',
                'badge' => 'Helpful Information',
                'title' => 'Frequently Asked Questions',
                'subtitle' => 'Common questions regarding OPD timings, emergency support, and appointments.',
                'sort_order' => 11,
            ],
            [
                'section_key' => 'cta',
                'badge' => '24x7 Medical Assistance',
                'title' => 'Need Medical Assistance? Contact Our Hospital Today.',
                'description' => 'Call our 24x7 emergency desk or submit an OPD appointment enquiry for verification by our reception team.',
                'sort_order' => 12,
            ],
        ];

        foreach ($sections as $sec) {
            HomepageSection::query()->updateOrCreate(
                ['section_key' => $sec['section_key']],
                $sec + ['is_active' => true]
            );
        }

        // 4. Hospital Statistics (Configurable Placeholders — not fabricated claims)
        $stats = [
            ['label' => 'Specialist Doctors', 'value_text' => '15+ (Demo)', 'icon_name' => 'user-round-check', 'description' => 'Configurable in Admin', 'sort_order' => 1],
            ['label' => 'Medical Specialities', 'value_text' => '14 (Demo)', 'icon_name' => 'stethoscope', 'description' => 'Multi-speciality OPD', 'sort_order' => 2],
            ['label' => 'Emergency Care', 'value_text' => '24x7', 'icon_name' => 'siren', 'description' => 'Round-the-clock desk', 'sort_order' => 3],
            ['label' => 'Hospital Beds', 'value_text' => '50+ (Demo)', 'icon_name' => 'bed-double', 'description' => 'ICU & Inpatient Wards', 'sort_order' => 4],
            ['label' => 'Departments', 'value_text' => '10+ (Demo)', 'icon_name' => 'building-2', 'description' => 'Clinical & Diagnostics', 'sort_order' => 5],
            ['label' => 'Patient Support', 'value_text' => 'OPD & IPD', 'icon_name' => 'heart-handshake', 'description' => 'Charitable Trust Care', 'sort_order' => 6],
        ];
        foreach ($stats as $st) {
            HospitalStatistic::query()->updateOrCreate(['label' => $st['label']], $st + ['is_active' => true]);
        }

        // 5. Medical Specialities (All 14 from Master Prompt)
        $specialitySeed = [
            ['name' => 'General Medicine', 'slug' => 'general-medicine', 'icon_name' => 'stethoscope', 'short_description' => 'Comprehensive primary & internal medicine care for acute fevers, chronic conditions, diabetes, and hypertension.', 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'General Surgery', 'slug' => 'general-surgery', 'icon_name' => 'scissors', 'short_description' => 'Safe surgical evaluation and operative care for abdominal, soft-tissue, and emergency surgical conditions.', 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Orthopaedics', 'slug' => 'orthopaedics', 'icon_name' => 'bone', 'short_description' => 'Fracture trauma care, joint pain management, bone injuries, and orthopaedic rehabilitation.', 'is_featured' => true, 'sort_order' => 3],
            ['name' => 'Gynaecology', 'slug' => 'gynaecology', 'icon_name' => 'baby', 'short_description' => 'Women’s health, antenatal consultations, maternity support, and gynaecological care.', 'is_featured' => true, 'sort_order' => 4],
            ['name' => 'Paediatrics', 'slug' => 'paediatrics', 'icon_name' => 'smile', 'short_description' => 'Dedicated medical care for infants, children, and adolescents including growth and immunization guidance.', 'is_featured' => true, 'sort_order' => 5],
            ['name' => 'Cardiology', 'slug' => 'cardiology', 'icon_name' => 'heart-pulse', 'short_description' => 'Cardiac evaluation, blood pressure & ECG screening, and chest pain assessment.', 'is_featured' => true, 'sort_order' => 6],
            ['name' => 'Neurology', 'slug' => 'neurology', 'icon_name' => 'brain', 'short_description' => 'Consultation for headaches, stroke stabilization, seizures, and neurological disorders.', 'is_featured' => true, 'sort_order' => 7],
            ['name' => 'Emergency Medicine', 'slug' => 'emergency-medicine', 'icon_name' => 'siren', 'short_description' => '24x7 rapid emergency triage, trauma stabilization, accident care, and critical resuscitation.', 'is_featured' => true, 'sort_order' => 8],
            ['name' => 'Dermatology', 'slug' => 'dermatology', 'icon_name' => 'sparkles', 'short_description' => 'Diagnosis and management of skin, hair, and nail conditions.', 'is_featured' => false, 'sort_order' => 9],
            ['name' => 'ENT', 'slug' => 'ent', 'icon_name' => 'ear', 'short_description' => 'Ear, nose, throat, sinus, and hearing-related outpatient consultations.', 'is_featured' => false, 'sort_order' => 10],
            ['name' => 'Ophthalmology', 'slug' => 'ophthalmology', 'icon_name' => 'eye', 'short_description' => 'Comprehensive eye examination, vision screening, and ocular care.', 'is_featured' => false, 'sort_order' => 11],
            ['name' => 'Urology', 'slug' => 'urology', 'icon_name' => 'droplets', 'short_description' => 'Kidney stone, urinary tract, and urological consultation services.', 'is_featured' => false, 'sort_order' => 12],
            ['name' => 'Dentistry', 'slug' => 'dentistry', 'icon_name' => 'shield-plus', 'short_description' => 'Oral health checkups, dental hygiene, and preventive dental care.', 'is_featured' => false, 'sort_order' => 13],
            ['name' => 'Physiotherapy', 'slug' => 'physiotherapy', 'icon_name' => 'activity', 'short_description' => 'Post-injury and post-surgical mobility rehabilitation and pain relief therapy.', 'is_featured' => false, 'sort_order' => 14],
        ];

        $specModels = [];
        foreach ($specialitySeed as $sp) {
            $specModels[$sp['slug']] = Speciality::query()->updateOrCreate(
                ['slug' => $sp['slug']],
                $sp + [
                    'full_description' => $sp['short_description'] . "\n\nOur {$sp['name']} department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.",
                    'conditions_treated' => ['Outpatient Consultation', 'Diagnostic Evaluation', 'Follow-up Care'],
                    'procedures_offered' => ['Specialist OPD Assessment', 'Treatment Planning', 'Referral & Emergency Coordination'],
                    'is_published' => true,
                ]
            );
        }

        // 6. Sample Doctors (Clearly marked as Demo Profiles, editable in Admin Panel)
        $doctorSeed = [
            [
                'name' => 'Dr. Rajesh Kumar Sharma (Demo)',
                'slug' => 'dr-rajesh-kumar-sharma-demo',
                'qualification' => 'MBBS, MD (General Medicine)',
                'designation' => 'Senior Consultant Physician (Sample Profile)',
                'experience_years' => 15,
                'experience_label' => '15+ Years (Demo)',
                'photo_path' => $pickImg('seed/doctor_patient_1.jpg'),
                'opd_fee' => '₹200 (Demo)',
                'consultation_type' => 'General OPD',
                'available_days' => 'Mon - Sat',
                'opd_timing' => '09:30 AM - 01:30 PM',
                'languages' => 'Hindi, English',
                'speciality_slug' => 'general-medicine',
                'sort_order' => 1,
            ],
            [
                'name' => 'Dr. Priya Verma (Demo)',
                'slug' => 'dr-priya-verma-demo',
                'qualification' => 'MBBS, MS (Obstetrics & Gynaecology)',
                'designation' => 'Consultant Gynaecologist (Sample Profile)',
                'experience_years' => 11,
                'experience_label' => '11+ Years (Demo)',
                'photo_path' => $pickImg('seed/doctor_portrait_2.jpg'),
                'opd_fee' => '₹250 (Demo)',
                'consultation_type' => 'Specialist OPD',
                'available_days' => 'Mon - Sat',
                'opd_timing' => '10:00 AM - 02:00 PM',
                'languages' => 'Hindi, English',
                'speciality_slug' => 'gynaecology',
                'sort_order' => 2,
            ],
            [
                'name' => 'Dr. Amitabh Singh (Demo)',
                'slug' => 'dr-amitabh-singh-demo',
                'qualification' => 'MBBS, MS (General Surgery)',
                'designation' => 'Consultant Surgeon (Sample Profile)',
                'experience_years' => 14,
                'experience_label' => '14+ Years (Demo)',
                'photo_path' => $pickImg('seed/doctor_portrait_3.jpg'),
                'opd_fee' => '₹250 (Demo)',
                'consultation_type' => 'Surgical OPD',
                'available_days' => 'Mon - Sat',
                'opd_timing' => '11:00 AM - 03:00 PM',
                'languages' => 'Hindi, English',
                'speciality_slug' => 'general-surgery',
                'sort_order' => 3,
            ],
            [
                'name' => 'Dr. Neha Gupta (Demo)',
                'slug' => 'dr-neha-gupta-demo',
                'qualification' => 'MBBS, MD (Paediatrics)',
                'designation' => 'Consultant Paediatrician (Sample Profile)',
                'experience_years' => 9,
                'experience_label' => '9+ Years (Demo)',
                'photo_path' => $pickImg('seed/doctor_portrait_4.jpg'),
                'opd_fee' => '₹200 (Demo)',
                'consultation_type' => 'Paediatric OPD',
                'available_days' => 'Mon - Sat',
                'opd_timing' => '10:00 AM - 01:00 PM',
                'languages' => 'Hindi, English',
                'speciality_slug' => 'paediatrics',
                'sort_order' => 4,
            ],
            [
                'name' => 'Dr. Vikram Patel (Demo)',
                'slug' => 'dr-vikram-patel-demo',
                'qualification' => 'MBBS, MS (Orthopaedics)',
                'designation' => 'Orthopaedic & Trauma Specialist (Sample Profile)',
                'experience_years' => 12,
                'experience_label' => '12+ Years (Demo)',
                'photo_path' => $pickImg('seed/doctor_portrait_5.jpg'),
                'opd_fee' => '₹250 (Demo)',
                'consultation_type' => 'Orthopaedic OPD',
                'available_days' => 'Mon, Wed, Fri, Sat',
                'opd_timing' => '04:00 PM - 07:00 PM',
                'languages' => 'Hindi, English',
                'speciality_slug' => 'orthopaedics',
                'sort_order' => 5,
            ],
            [
                'name' => 'Dr. Anjali Mishra (Demo)',
                'slug' => 'dr-anjali-mishra-demo',
                'qualification' => 'MBBS, MEM (Emergency Medicine)',
                'designation' => 'Emergency & Critical Care Officer (Sample Profile)',
                'experience_years' => 8,
                'experience_label' => '8+ Years (Demo)',
                'photo_path' => $pickImg('seed/doctor_portrait_6.jpg'),
                'opd_fee' => '24x7 Casualty',
                'consultation_type' => 'Emergency Triage',
                'available_days' => 'All Days (24x7 Roster)',
                'opd_timing' => '24x7 Emergency Duty',
                'languages' => 'Hindi, English',
                'speciality_slug' => 'emergency-medicine',
                'sort_order' => 6,
            ],
        ];

        foreach ($doctorSeed as $docData) {
            $specSlug = $docData['speciality_slug'];
            unset($docData['speciality_slug']);

            $doctor = Doctor::query()->updateOrCreate(
                ['slug' => $docData['slug']],
                $docData + [
                    'bio' => 'Sample placeholder doctor biography for development preview. Replace with verified doctor credentials, medical registration number, and clinical background via Admin Panel -> Doctors Management.',
                    'is_featured' => true,
                    'is_published' => true,
                ]
            );

            if (isset($specModels[$specSlug])) {
                $doctor->specialities()->sync([$specModels[$specSlug]->id => ['is_primary' => true]]);
            }

            if ($doctor->schedules()->count() === 0) {
                foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day) {
                    DoctorSchedule::create([
                        'doctor_id' => $doctor->id,
                        'day_of_week' => $day,
                        'start_time' => '10:00 AM',
                        'end_time' => '02:00 PM',
                        'session_label' => 'Morning OPD',
                        'is_available' => true,
                    ]);
                }
            }

            // 7. OPD Charges synchronized cleanly
            OpdCharge::query()->updateOrCreate(
                ['doctor_id' => $doctor->id],
                [
                    'speciality_id' => $specModels[$specSlug]->id ?? null,
                    'doctor_name' => $doctor->name,
                    'speciality_name' => $specModels[$specSlug]->name ?? 'General',
                    'consultation_type' => $doctor->consultation_type,
                    'opd_charges' => $doctor->opd_fee,
                    'available_days' => $doctor->available_days,
                    'consultation_timing' => $doctor->opd_timing,
                    'sort_order' => $doctor->sort_order,
                    'is_published' => true,
                ]
            );
        }

        // 8. Medical Services
        $servicesSeed = [
            ['name' => '24x7 Emergency & Trauma Services', 'slug' => '24x7-emergency-services', 'speciality' => 'emergency-medicine', 'icon' => 'siren', 'img' => $pickImg('seed/ambulance_1.jpg'), '24x7' => true, 'desc' => 'Immediate round-the-clock emergency stabilization, trauma care, and casualty medical support.'],
            ['name' => 'OPD Consultation', 'slug' => 'opd-consultation', 'speciality' => 'general-medicine', 'icon' => 'stethoscope', 'img' => $pickImg('seed/doctor_patient_1.jpg', 'seed/hospital_reception_1.jpg'), '24x7' => false, 'desc' => 'Scheduled outpatient specialist consultations across general medicine, surgery, paediatrics, and gynaecology.'],
            ['name' => 'ICU & Critical Care Services', 'slug' => 'icu-services', 'speciality' => 'emergency-medicine', 'icon' => 'activity', 'img' => $pickImg('seed/icu_ward_1.jpg'), '24x7' => true, 'desc' => 'Continuous patient monitoring, oxygen therapy, and critical care nursing support.'],
            ['name' => 'IPD & Inpatient Wards', 'slug' => 'ipd-services', 'speciality' => 'general-medicine', 'icon' => 'bed-double', 'img' => $pickImg('seed/patient_room_1.jpg', 'seed/icu_ward_2.jpg'), '24x7' => true, 'desc' => 'Clean general and semi-private inpatient rooms with round-the-clock nursing attention.'],
            ['name' => 'Pathology & Diagnostic Laboratory', 'slug' => 'pathology-laboratory', 'speciality' => 'general-medicine', 'icon' => 'flask-conical', 'img' => $pickImg('seed/diagnostic_lab_1.jpg', 'seed/icu_ward_2.jpg'), '24x7' => false, 'desc' => 'Reliable blood, urine, biochemistry, and routine diagnostic testing with timely reports.'],
            ['name' => 'Digital X-Ray & Radiology', 'slug' => 'digital-x-ray-radiology', 'speciality' => 'orthopaedics', 'icon' => 'scan', 'img' => $pickImg('seed/radiology_xray_1.jpg', 'seed/icu_ward_1.jpg'), '24x7' => false, 'desc' => 'Digital X-ray and diagnostic imaging to assist accurate orthopaedic and medical diagnosis.'],
            ['name' => 'Operation Theatre & General Surgery', 'slug' => 'operation-theatre-general-surgery', 'speciality' => 'general-surgery', 'icon' => 'scissors', 'img' => $pickImg('seed/operating_theatre_1.jpg', 'seed/icu_ward_1.jpg'), '24x7' => true, 'desc' => 'Equipped surgical theatre adhering to sterile infection-control protocols.'],
            ['name' => '24x7 Ambulance Services', 'slug' => 'ambulance-services', 'speciality' => 'emergency-medicine', 'icon' => 'ambulance', 'img' => $pickImg('seed/ambulance_1.jpg'), '24x7' => true, 'desc' => 'Prompt emergency patient transport and hospital transfer coordination.'],
            ['name' => 'Hospital Pharmacy', 'slug' => 'pharmacy', 'speciality' => null, 'icon' => 'pill', 'img' => $pickImg('seed/pharmacy_1.jpg'), '24x7' => true, 'desc' => 'In-house pharmacy stocking essential emergency and prescribed medicines.'],
            ['name' => 'Maternity & Antenatal Care', 'slug' => 'maternity-services', 'speciality' => 'gynaecology', 'icon' => 'baby', 'img' => $pickImg('seed/patient_room_1.jpg', 'seed/hospital_reception_1.jpg'), '24x7' => false, 'desc' => 'Supportive antenatal monitoring, delivery care, and postnatal guidance.'],
            ['name' => 'Ultrasound & ECG Diagnostics', 'slug' => 'ultrasound-and-ecg', 'speciality' => 'cardiology', 'icon' => 'heart-pulse', 'img' => $pickImg('seed/icu_ward_2.jpg'), '24x7' => false, 'desc' => 'Routine ECG screening and diagnostic ultrasound assessments.'],
            ['name' => 'Preventive Health Checkups', 'slug' => 'preventive-health-checkups', 'speciality' => 'general-medicine', 'icon' => 'clipboard-check', 'img' => $pickImg('seed/doctor_patient_2.jpg', 'seed/pharmacy_1.jpg'), '24x7' => false, 'desc' => 'Periodic health screening packages for early detection and wellness monitoring.'],
        ];

        foreach ($servicesSeed as $idx => $sv) {
            Service::query()->updateOrCreate(
                ['slug' => $sv['slug']],
                [
                    'speciality_id' => $sv['speciality'] ? ($specModels[$sv['speciality']]->id ?? null) : null,
                    'name' => $sv['name'],
                    'short_description' => $sv['desc'],
                    'full_description' => $sv['desc'] . "\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.",
                    'benefits' => [
                        'Trained medical & nursing supervision',
                        'Clean and hygienic clinical protocols',
                        'Transparent guidance from reception desk',
                        'Coordinated specialist follow-up',
                    ],
                    'icon_name' => $sv['icon'],
                    'image_path' => $sv['img'],
                    'is_emergency_24x7' => $sv['24x7'],
                    'sort_order' => $idx + 1,
                    'is_featured' => $idx < 8,
                    'is_published' => true,
                ]
            );
        }

        // 9. Hospital Facilities (All 10 from Master Prompt)
        $facilitiesSeed = [
            ['name' => 'Hospital Reception & Helpdesk', 'category' => 'Front Desk', 'icon' => 'concierge-bell', 'img' => $pickImg('seed/hospital_reception_1.jpg', 'seed/hospital_building_1.jpg'), '24x7' => true, 'desc' => 'Welcoming registration, OPD guidance, and enquiry counter.'],
            ['name' => 'Emergency & Casualty Ward', 'category' => 'Emergency Care', 'icon' => 'siren', 'img' => $pickImg('seed/icu_ward_1.jpg'), '24x7' => true, 'desc' => '24x7 equipped casualty bay for immediate trauma and medical emergencies.'],
            ['name' => 'Intensive Care Unit (ICU)', 'category' => 'Critical Care', 'icon' => 'activity', 'img' => $pickImg('seed/icu_ward_2.jpg'), '24x7' => true, 'desc' => 'Dedicated critical care unit with bedside patient monitors and oxygen supply.'],
            ['name' => 'Operation Theatre', 'category' => 'Surgical Care', 'icon' => 'scissors', 'img' => $pickImg('seed/operating_theatre_1.jpg', 'seed/icu_ward_1.jpg'), '24x7' => true, 'desc' => 'Sterile surgical suite supporting general and emergency surgical procedures.'],
            ['name' => 'Pathology & Diagnostic Lab', 'category' => 'Diagnostics', 'icon' => 'flask-conical', 'img' => $pickImg('seed/diagnostic_lab_1.jpg', 'seed/pharmacy_1.jpg'), '24x7' => false, 'desc' => 'Routine haematology, biochemistry, and clinical sample diagnostics.'],
            ['name' => 'In-House Pharmacy', 'category' => 'Support Services', 'icon' => 'pill', 'img' => $pickImg('seed/pharmacy_1.jpg'), '24x7' => true, 'desc' => 'Accessible pharmacy stocked with essential and emergency medications.'],
            ['name' => 'Ambulance Bay', 'category' => 'Emergency Transport', 'icon' => 'ambulance', 'img' => $pickImg('seed/ambulance_1.jpg'), '24x7' => true, 'desc' => 'Quick-response patient transport and emergency transfer ambulance.'],
            ['name' => 'Patient Wards & Rooms', 'category' => 'Inpatient Care', 'icon' => 'bed-double', 'img' => $pickImg('seed/patient_room_1.jpg', 'seed/icu_ward_2.jpg'), '24x7' => true, 'desc' => 'Clean, well-ventilated patient recovery beds and attentive nursing care.'],
            ['name' => 'Patient Waiting Area', 'category' => 'Visitor Comfort', 'icon' => 'armchair', 'img' => $pickImg('seed/hospital_reception_2.jpg', 'seed/hospital_reception_1.jpg'), '24x7' => true, 'desc' => 'Comfortable seating and drinking water access for visiting families.'],
            ['name' => 'Campus Parking', 'category' => 'Accessibility', 'icon' => 'car', 'img' => $pickImg('seed/hospital_building_1.jpg', 'seed/ambulance_1.jpg'), '24x7' => true, 'desc' => 'Convenient parking space for patients, visitors, and emergency vehicles.'],
        ];

        foreach ($facilitiesSeed as $idx => $fac) {
            Facility::query()->updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($fac['name'])],
                [
                    'name' => $fac['name'],
                    'category' => $fac['category'],
                    'short_description' => $fac['desc'],
                    'icon_name' => $fac['icon'],
                    'image_path' => $fac['img'],
                    'is_24x7' => $fac['24x7'],
                    'sort_order' => $idx + 1,
                    'is_published' => true,
                ]
            );
        }

        // 10. Photo Gallery
        $gallerySeed = [
            ['title' => 'Critical Care & ICU Monitoring Bay', 'category' => 'Medical Facilities', 'img' => $pickImg('seed/icu_ward_1.jpg')],
            ['title' => 'Modern Sterile Operation Theatre', 'category' => 'Medical Facilities', 'img' => $pickImg('seed/operating_theatre_1.jpg')],
            ['title' => 'Hospital Reception & Patient Lounge', 'category' => 'Hospital Building', 'img' => $pickImg('seed/hospital_reception_1.jpg')],
            ['title' => 'Inpatient Ward & Recovery Room', 'category' => 'Hospital Rooms', 'img' => $pickImg('seed/patient_room_1.jpg')],
            ['title' => 'Pathology & Diagnostic Laboratory', 'category' => 'Departments', 'img' => $pickImg('seed/diagnostic_lab_1.jpg')],
            ['title' => 'Digital X-Ray & Radiology Suite', 'category' => 'Medical Facilities', 'img' => $pickImg('seed/radiology_xray_1.jpg')],
            ['title' => 'Hospital In-House Pharmacy', 'category' => 'Medical Facilities', 'img' => $pickImg('seed/pharmacy_1.jpg')],
            ['title' => '24x7 Emergency Ambulance Service', 'category' => 'Medical Facilities', 'img' => $pickImg('seed/ambulance_1.jpg')],
            ['title' => 'Hospital Campus & Entrance', 'category' => 'Hospital Building', 'img' => $pickImg('seed/hospital_building_1.jpg')],
            ['title' => 'OPD Doctor Consultation', 'category' => 'Doctors', 'img' => $pickImg('seed/doctor_patient_1.jpg')],
        ];
        foreach ($gallerySeed as $idx => $gal) {
            if (! $gal['img']) {
                continue;
            }
            Gallery::query()->updateOrCreate(
                ['title' => $gal['title']],
                [
                    'category' => $gal['category'],
                    'image_path' => $gal['img'],
                    'alt_text' => $gal['title'] . ' - Jan Kalyan Charitable Emergency Hospital',
                    'caption' => $gal['title'],
                    'sort_order' => $idx + 1,
                    'is_featured' => true,
                    'is_published' => true,
                ]
            );
        }

        // 11. Sample Testimonials (Clearly Labelled as Sample Demo Content — no fake ratings)
        $testimonialsSeed = [
            [
                'patient_name' => 'Ramesh Verma (Sample)',
                'department_or_treatment' => 'Emergency Care',
                'review' => 'Sample demo testimonial: Timely emergency attention and clear guidance from the hospital nursing and reception staff. (Replace with verified patient feedback in Admin Panel.)',
                'is_verified' => false,
                'is_sample_demo' => true,
                'is_approved' => true,
                'review_date' => now()->subDays(12),
                'sort_order' => 1,
            ],
            [
                'patient_name' => 'Sunita Devi (Sample)',
                'department_or_treatment' => 'General Medicine OPD',
                'review' => 'Sample demo testimonial: Clean OPD waiting area, affordable consultation charges, and polite doctors who explained the prescription clearly.',
                'is_verified' => false,
                'is_sample_demo' => true,
                'is_approved' => true,
                'review_date' => now()->subDays(25),
                'sort_order' => 2,
            ],
            [
                'patient_name' => 'Arvind Kumar (Sample)',
                'department_or_treatment' => 'Diagnostic & Lab Services',
                'review' => 'Sample demo testimonial: Smooth blood test registration and timely diagnostic reports at the hospital lab counter.',
                'is_verified' => false,
                'is_sample_demo' => true,
                'is_approved' => true,
                'review_date' => now()->subDays(40),
                'sort_order' => 3,
            ],
        ];
        foreach ($testimonialsSeed as $tm) {
            Testimonial::query()->updateOrCreate(['patient_name' => $tm['patient_name']], $tm);
        }

        // 12. FAQs
        $faqsSeed = [
            ['question' => 'What are the OPD timings at Jan Kalyan Charitable Emergency Hospital?', 'answer' => 'OPD consultations generally operate Monday to Saturday during morning and evening sessions. Exact timings vary by specialist and are displayed on each doctor’s profile and the OPD Charges page.', 'category' => 'OPD', 'sort_order' => 1],
            ['question' => 'Is 24x7 emergency service available?', 'answer' => 'Yes. Our Emergency & Casualty Ward operates 24 hours a day, 7 days a week, including Sundays and public holidays.', 'category' => 'Emergency', 'sort_order' => 2],
            ['question' => 'How can I submit an OPD appointment enquiry?', 'answer' => 'You can submit an enquiry through our Appointment Enquiry page or call our primary OPD desk. Please note that submitted enquiries are verified and confirmed by hospital reception staff via phone.', 'category' => 'Appointments', 'sort_order' => 3],
            ['question' => 'Where can I check doctor consultation charges?', 'answer' => 'Indicative OPD consultation fees are published on our OPD Charges & Timings page and on individual doctor profiles. Fees are subject to change; please confirm at the reception desk.', 'category' => 'Charges', 'sort_order' => 4],
            ['question' => 'Which medical specialities are available at the hospital?', 'answer' => 'Departments include General Medicine, General Surgery, Orthopaedics, Gynaecology, Paediatrics, Cardiology, Neurology, Emergency Medicine, and allied diagnostic & support services.', 'category' => 'Specialities', 'sort_order' => 5],
            ['question' => 'How can I contact the hospital helpdesk?', 'answer' => 'You can call our 24x7 emergency or OPD phone numbers, visit our Contact Us page, or send a message directly via the online enquiry form.', 'category' => 'Contact', 'sort_order' => 6],
        ];
        foreach ($faqsSeed as $faq) {
            Faq::query()->updateOrCreate(['question' => $faq['question']], $faq + ['is_published' => true]);
        }

        // 13. SEO Settings for Public Pages
        $seoPages = [
            ['page_key' => 'home', 'page_label' => 'Homepage', 'meta_title' => 'Jan Kalyan Charitable Emergency Hospital | 24x7 Emergency & Multi-Speciality Care', 'meta_description' => 'Jan Kalyan Charitable Emergency Hospital, run by Jan Kalyan Charitable Trust. 24x7 emergency care, experienced doctors, OPD consultations, ICU, and diagnostic lab.', 'schema_type' => 'Hospital'],
            ['page_key' => 'about', 'page_label' => 'About Us', 'meta_title' => 'About Us | Jan Kalyan Charitable Emergency Hospital', 'meta_description' => 'Learn about Jan Kalyan Charitable Emergency Hospital, our mission, vision, charitable trust values, and medical infrastructure.', 'schema_type' => 'AboutPage'],
            ['page_key' => 'doctors', 'page_label' => 'Doctors Directory', 'meta_title' => 'Our Doctors & Specialists | Jan Kalyan Charitable Emergency Hospital', 'meta_description' => 'Browse specialist doctors, qualifications, OPD timings, and consultation fees at Jan Kalyan Charitable Emergency Hospital.', 'schema_type' => 'MedicalWebPage'],
            ['page_key' => 'specialities', 'page_label' => 'Specialities Directory', 'meta_title' => 'Medical Specialities | Jan Kalyan Charitable Emergency Hospital', 'meta_description' => 'Explore multi-speciality medical departments including General Medicine, Surgery, Orthopaedics, Gynaecology, Paediatrics, and Emergency Medicine.', 'schema_type' => 'MedicalWebPage'],
            ['page_key' => 'services', 'page_label' => 'Services Directory', 'meta_title' => 'Hospital Services & Diagnostics | Jan Kalyan Charitable Emergency Hospital', 'meta_description' => '24x7 Emergency, ICU, IPD, OPD, Pathology Lab, Digital X-Ray, Operation Theatre, Ambulance, and Pharmacy services.', 'schema_type' => 'MedicalWebPage'],
            ['page_key' => 'opd-charges', 'page_label' => 'OPD Charges & Fees', 'meta_title' => 'OPD Charges & Consultation Fees | Jan Kalyan Charitable Emergency Hospital', 'meta_description' => 'Check doctor-wise OPD consultation fees, timings, and available days.', 'schema_type' => 'MedicalWebPage'],
            ['page_key' => 'facilities', 'page_label' => 'Hospital Facilities', 'meta_title' => 'Hospital Facilities & Infrastructure | Jan Kalyan Charitable Emergency Hospital', 'meta_description' => 'Explore our hospital reception, ICU, emergency ward, operation theatre, laboratory, pharmacy, and inpatient rooms.', 'schema_type' => 'MedicalWebPage'],
            ['page_key' => 'gallery', 'page_label' => 'Photo Gallery', 'meta_title' => 'Photo Gallery | Jan Kalyan Charitable Emergency Hospital', 'meta_description' => 'View photographs of Jan Kalyan Charitable Emergency Hospital campus, departments, and medical facilities.', 'schema_type' => 'ImageGallery'],
            ['page_key' => 'contact', 'page_label' => 'Contact Us', 'meta_title' => 'Contact Us & Emergency Helpline | Jan Kalyan Charitable Emergency Hospital', 'meta_description' => 'Hospital address, 24x7 emergency phone number, OPD timings, WhatsApp, and online contact enquiry form.', 'schema_type' => 'ContactPage'],
            ['page_key' => 'appointment', 'page_label' => 'Appointment Enquiry', 'meta_title' => 'OPD Appointment Enquiry | Jan Kalyan Charitable Emergency Hospital', 'meta_description' => 'Submit an OPD appointment enquiry with preferred doctor, speciality, date, and time for staff verification.', 'schema_type' => 'MedicalWebPage'],
        ];
        foreach ($seoPages as $seo) {
            SeoSetting::query()->updateOrCreate(['page_key' => $seo['page_key']], $seo);
        }
    }
}
