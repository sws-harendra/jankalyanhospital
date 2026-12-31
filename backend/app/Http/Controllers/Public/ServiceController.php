<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Speciality;
use App\Services\HospitalCacheService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(private readonly HospitalCacheService $cacheService) {}

    public function index(Request $request): View
    {
        $specialitySlug = trim($request->string('speciality')->toString());
        $emergencyOnly = $request->boolean('emergency');

        $services = Service::published()
            ->with('speciality')
            ->when($specialitySlug !== '', function ($query) use ($specialitySlug) {
                $query->whereHas('speciality', fn ($q) => $q->where('slug', $specialitySlug));
            })
            ->when($emergencyOnly, fn ($q) => $q->where('is_emergency_24x7', true))
            ->get();

        $specialities = Speciality::published()->get(['id', 'name', 'slug']);

        return view('public.services.index', [
            'services' => $services,
            'specialities' => $specialities,
            'selectedSpeciality' => $specialitySlug,
            'emergencyOnly' => $emergencyOnly,
            'seo' => $this->cacheService->seo('services'),
        ]);
    }

    public function show(string $slug): View
    {
        $service = Service::published()
            ->with('speciality.doctors')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedDoctors = $service->speciality
            ? $service->speciality->doctors()->where('is_published', true)->with('specialities')->take(4)->get()
            : Doctor::published()->with('specialities')->take(4)->get();

        $otherServices = Service::published()
            ->where('id', '!=', $service->id)
            ->take(5)
            ->get();

        return view('public.services.show', [
            'service' => $service,
            'relatedDoctors' => $relatedDoctors,
            'otherServices' => $otherServices,
        ]);
    }
}
