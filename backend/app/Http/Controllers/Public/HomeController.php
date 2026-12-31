<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\HomepageSection;
use App\Models\HospitalStatistic;
use App\Models\OpdCharge;
use App\Models\Service;
use App\Models\Speciality;
use App\Models\Testimonial;
use App\Services\HospitalCacheService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(HospitalCacheService $cacheService): View
    {
        $sections = HomepageSection::query()->get()->keyBy('section_key');
        $statistics = HospitalStatistic::active()->get();
        $specialities = Speciality::published()->where('is_featured', true)->take(8)->get();
        $doctors = Doctor::published()->with('specialities')->where('is_featured', true)->take(6)->get();
        $services = Service::published()->with('speciality')->where('is_featured', true)->take(8)->get();
        $opdCharges = OpdCharge::published()->with(['doctor', 'speciality'])->take(8)->get();
        $facilities = Facility::published()->take(8)->get();
        $testimonials = Testimonial::approved()->take(6)->get();
        $galleries = Gallery::published()->where('is_featured', true)->take(8)->get();
        $faqs = Faq::published()->take(8)->get();

        return view('public.home', [
            'sections' => $sections,
            'statistics' => $statistics,
            'specialities' => $specialities,
            'doctors' => $doctors,
            'services' => $services,
            'opdCharges' => $opdCharges,
            'facilities' => $facilities,
            'testimonials' => $testimonials,
            'galleries' => $galleries,
            'faqs' => $faqs,
            'seo' => $cacheService->seo('home'),
        ]);
    }
}
