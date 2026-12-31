<?php

use App\Http\Controllers\Admin\AppointmentEnquiryController as AdminAppointmentEnquiryController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactEnquiryController as AdminContactEnquiryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\DoctorScheduleController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\HomepageSectionController;
use App\Http\Controllers\Admin\HospitalSettingController;
use App\Http\Controllers\Admin\OpdChargeController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SeoSettingController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SpecialityController as AdminSpecialityController;
use App\Http\Controllers\Admin\StatisticController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Public\AppointmentEnquiryController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\DoctorController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\SeoController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\SpecialityController;
use Illuminate\Support\Facades\Route;

// Public Hospital Website Routes
Route::get('/', HomeController::class)->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/{slug}', [DoctorController::class, 'show'])->name('doctors.show');
Route::get('/specialities', [SpecialityController::class, 'index'])->name('specialities.index');
Route::get('/specialities/{slug}', [SpecialityController::class, 'show'])->name('specialities.show');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/opd-charges', [PageController::class, 'opdCharges'])->name('opd-charges');
Route::get('/facilities', [PageController::class, 'facilities'])->name('facilities');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');

Route::get('/contact-us', [ContactController::class, 'index'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::get('/appointment-enquiry', [AppointmentEnquiryController::class, 'create'])->name('appointment.create');
Route::post('/appointment-enquiry', [AppointmentEnquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('appointment.store');

// SEO Routes
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Admin Authentication & Password Reset
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.submit');

        Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
        Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
            ->middleware('throttle:5,1')
            ->name('password.email');
        Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
    });

    // Protected Admin Panel Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('/settings', [HospitalSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [HospitalSettingController::class, 'update'])->name('settings.update');

        Route::get('/homepage-sections', [HomepageSectionController::class, 'index'])->name('homepage-sections.index');
        Route::get('/homepage-sections/{homepageSection}/edit', [HomepageSectionController::class, 'edit'])->name('homepage-sections.edit');
        Route::put('/homepage-sections/{homepageSection}', [HomepageSectionController::class, 'update'])->name('homepage-sections.update');

        Route::resource('statistics', StatisticController::class)->except(['show']);

        Route::resource('doctors', AdminDoctorController::class)->except(['show']);
        Route::patch('doctors/{doctor}/toggle-publish', [AdminDoctorController::class, 'togglePublish'])->name('doctors.toggle-publish');

        Route::resource('specialities', AdminSpecialityController::class)->except(['show']);
        Route::patch('specialities/{speciality}/toggle-publish', [AdminSpecialityController::class, 'togglePublish'])->name('specialities.toggle-publish');

        Route::resource('services', AdminServiceController::class)->except(['show']);
        Route::patch('services/{service}/toggle-publish', [AdminServiceController::class, 'togglePublish'])->name('services.toggle-publish');

        Route::resource('opd-charges', OpdChargeController::class)->except(['show']);
        Route::resource('doctor-schedules', DoctorScheduleController::class)->except(['show']);
        Route::resource('facilities', AdminFacilityController::class)->except(['show']);
        Route::resource('galleries', AdminGalleryController::class)->except(['show']);

        Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
        Route::patch('testimonials/{testimonial}/toggle-approve', [AdminTestimonialController::class, 'toggleApprove'])->name('testimonials.toggle-approve');

        Route::resource('faqs', AdminFaqController::class)->except(['show']);

        Route::resource('appointment-enquiries', AdminAppointmentEnquiryController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('contact-enquiries', AdminContactEnquiryController::class)->only(['index', 'show', 'update', 'destroy']);

        Route::get('/seo-settings', [SeoSettingController::class, 'index'])->name('seo-settings.index');
        Route::get('/seo-settings/{seoSetting}/edit', [SeoSettingController::class, 'edit'])->name('seo-settings.edit');
        Route::put('/seo-settings/{seoSetting}', [SeoSettingController::class, 'update'])->name('seo-settings.update');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
