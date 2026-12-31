<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Speciality;
use App\Services\HospitalCacheService;
use Illuminate\View\View;

class SpecialityController extends Controller
{
    public function __construct(private readonly HospitalCacheService $cacheService) {}

    public function index(): View
    {
        $specialities = Speciality::published()
            ->withCount(['doctors' => fn ($q) => $q->where('is_published', true)])
            ->withCount(['services' => fn ($q) => $q->where('is_published', true)])
            ->get();

        return view('public.specialities.index', [
            'specialities' => $specialities,
            'seo' => $this->cacheService->seo('specialities'),
        ]);
    }

    public function show(string $slug): View
    {
        $speciality = Speciality::published()
            ->with([
                'doctors' => fn ($q) => $q->where('is_published', true)->with('specialities')->orderBy('sort_order'),
                'services' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order'),
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $otherSpecialities = Speciality::published()
            ->where('id', '!=', $speciality->id)
            ->take(6)
            ->get();

        return view('public.specialities.show', [
            'speciality' => $speciality,
            'otherSpecialities' => $otherSpecialities,
        ]);
    }
}
