<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageService) {}

    public function index(): View
    {
        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::query()->orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['is_approved' => true, 'rating' => 5]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('patient_photo_file')) {
            $data['patient_photo'] = $this->imageService->upload($request->file('patient_photo_file'), 'testimonials');
        }
        unset($data['patient_photo_file']);

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial added.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('patient_photo_file')) {
            $data['patient_photo'] = $this->imageService->upload($request->file('patient_photo_file'), 'testimonials', $testimonial->patient_photo);
        }
        unset($data['patient_photo_file']);

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->imageService->delete($testimonial->patient_photo);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial deleted.');
    }

    public function toggleApprove(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_approved' => ! $testimonial->is_approved]);

        return back()->with('success', 'Testimonial approval status updated.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'patient_name' => ['required', 'string', 'max:120'],
            'patient_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'department_or_treatment' => ['nullable', 'string', 'max:120'],
            'review' => ['required', 'string', 'max:1500'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'review_date' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $data['is_verified'] = $request->boolean('is_verified');
        $data['is_sample_demo'] = $request->boolean('is_sample_demo');
        $data['is_approved'] = $request->boolean('is_approved');

        return $data;
    }
}
