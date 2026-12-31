<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Speciality;
use App\Services\ImageUploadService;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageService,
        private readonly SlugService $slugService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        $doctors = Doctor::query()
            ->with('specialities')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('qualification', 'like', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.doctors.index', compact('doctors', 'search'));
    }

    public function create(): View
    {
        return view('admin.doctors.form', [
            'doctor' => new Doctor(['is_published' => true, 'is_featured' => true, 'consultation_type' => 'OPD Consultation']),
            'specialities' => Speciality::query()->orderBy('name')->get(),
            'selectedSpecialities' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->slugService->uniqueSlug(Doctor::class, $data['name']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->imageService->upload($request->file('photo'), 'doctors');
        }

        $specialityIds = $data['speciality_ids'];
        $primaryId = $data['primary_speciality_id'] ?? ($specialityIds[0] ?? null);
        unset($data['photo'], $data['speciality_ids'], $data['primary_speciality_id']);

        $doctor = Doctor::create($data);
        $this->syncSpecialities($doctor, $specialityIds, $primaryId);

        return redirect()->route('admin.doctors.index')
            ->with('success', "Doctor '{$doctor->name}' added successfully.");
    }

    public function edit(Doctor $doctor): View
    {
        $doctor->load('specialities');

        return view('admin.doctors.form', [
            'doctor' => $doctor,
            'specialities' => Speciality::query()->orderBy('name')->get(),
            'selectedSpecialities' => $doctor->specialities->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->slugService->uniqueSlug(Doctor::class, $request->string('slug')->toString() ?: $data['name'], $doctor->id);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->imageService->upload($request->file('photo'), 'doctors', $doctor->photo_path);
        }

        $specialityIds = $data['speciality_ids'];
        $primaryId = $data['primary_speciality_id'] ?? ($specialityIds[0] ?? null);
        unset($data['photo'], $data['speciality_ids'], $data['primary_speciality_id']);

        $doctor->update($data);
        $this->syncSpecialities($doctor, $specialityIds, $primaryId);

        return redirect()->route('admin.doctors.index')
            ->with('success', "Doctor '{$doctor->name}' updated successfully.");
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        $this->imageService->delete($doctor->photo_path);
        $doctor->delete();

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor removed.');
    }

    public function togglePublish(Doctor $doctor): RedirectResponse
    {
        $doctor->update(['is_published' => ! $doctor->is_published]);

        return back()->with('success', 'Doctor visibility updated.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160'],
            'qualification' => ['required', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:150'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:70'],
            'experience_label' => ['nullable', 'string', 'max:60'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'bio' => ['nullable', 'string', 'max:4000'],
            'opd_fee' => ['nullable', 'string', 'max:60'],
            'consultation_type' => ['required', 'string', 'max:80'],
            'available_days' => ['nullable', 'string', 'max:120'],
            'opd_timing' => ['nullable', 'string', 'max:120'],
            'languages' => ['nullable', 'string', 'max:150'],
            'registration_number' => ['nullable', 'string', 'max:80'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'speciality_ids' => ['required', 'array', 'min:1'],
            'speciality_ids.*' => ['exists:specialities,id'],
            'primary_speciality_id' => ['nullable', 'exists:specialities,id'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    private function syncSpecialities(Doctor $doctor, array $specialityIds, ?int $primaryId): void
    {
        $syncPayload = [];
        foreach ($specialityIds as $id) {
            $syncPayload[$id] = ['is_primary' => ((int) $id === (int) $primaryId)];
        }
        $doctor->specialities()->sync($syncPayload);
    }
}
