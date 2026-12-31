<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\HospitalStatistic;
use App\Models\OpdCharge;
use App\Models\Speciality;
use App\Services\HospitalCacheService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly HospitalCacheService $cacheService) {}

    public function about(): View
    {
        return view('public.about', [
            'statistics' => HospitalStatistic::active()->get(),
            'doctors' => Doctor::published()->with('specialities')->take(4)->get(),
            'facilities' => Facility::published()->take(6)->get(),
            'galleries' => Gallery::published()->take(6)->get(),
            'seo' => $this->cacheService->seo('about'),
        ]);
    }

    public function opdCharges(Request $request): View
    {
        $specialityFilter = $request->string('speciality')->toString();

        $charges = OpdCharge::published()
            ->with(['doctor', 'speciality'])
            ->when($specialityFilter !== '', function ($query) use ($specialityFilter) {
                $query->where('speciality_name', $specialityFilter)
                    ->orWhereHas('speciality', fn ($q) => $q->where('slug', $specialityFilter));
            })
            ->get();

        $specialities = Speciality::published()->get(['id', 'name', 'slug']);

        return view('public.opd-charges', [
            'opdCharges' => $charges,
            'specialities' => $specialities,
            'selectedSpeciality' => $specialityFilter,
            'seo' => $this->cacheService->seo('opd-charges'),
        ]);
    }

    public function facilities(): View
    {
        $facilities = Facility::published()->get();

        return view('public.facilities', [
            'facilities' => $facilities,
            'seo' => $this->cacheService->seo('facilities'),
        ]);
    }

    public function gallery(Request $request): View
    {
        $category = $request->string('category')->toString();

        $categories = Gallery::query()
            ->where('is_published', true)
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $galleries = Gallery::published()
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->get();

        return view('public.gallery', [
            'galleries' => $galleries,
            'categories' => $categories,
            'selectedCategory' => $category,
            'seo' => $this->cacheService->seo('gallery'),
        ]);
    }
}
