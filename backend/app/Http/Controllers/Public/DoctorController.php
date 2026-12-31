<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Speciality;
use App\Services\HospitalCacheService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function __construct(private readonly HospitalCacheService $cacheService) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $specialitySlug = trim($request->string('speciality')->toString());

        $doctors = Doctor::published()
            ->with('specialities')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('qualification', 'like', "%{$search}%")
                        ->orWhere('designation', 'like', "%{$search}%");
                });
            })
            ->when($specialitySlug !== '', function ($query) use ($specialitySlug) {
                $query->whereHas('specialities', fn ($q) => $q->where('slug', $specialitySlug));
            })
            ->paginate(9)
            ->withQueryString();

        $specialities = Speciality::published()->get(['id', 'name', 'slug']);

        return view('public.doctors.index', [
            'doctors' => $doctors,
            'specialities' => $specialities,
            'search' => $search,
            'selectedSpeciality' => $specialitySlug,
            'seo' => $this->cacheService->seo('doctors'),
        ]);
    }

    public function show(string $slug): View
    {
        $doctor = Doctor::published()
            ->with(['specialities', 'schedules' => fn ($q) => $q->where('is_available', true), 'opdCharges' => fn ($q) => $q->published()])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedDoctors = Doctor::published()
            ->with('specialities')
            ->where('id', '!=', $doctor->id)
            ->take(3)
            ->get();

        return view('public.doctors.show', [
            'doctor' => $doctor,
            'relatedDoctors' => $relatedDoctors,
        ]);
    }
}
