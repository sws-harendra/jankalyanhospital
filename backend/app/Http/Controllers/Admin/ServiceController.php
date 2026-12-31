<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Speciality;
use App\Services\ImageUploadService;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageService,
        private readonly SlugService $slugService,
    ) {}

    public function index(): View
    {
        $services = Service::query()
            ->with('speciality')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['is_published' => true, 'is_featured' => true, 'icon_name' => 'heart-pulse']),
            'specialities' => Speciality::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->slugService->uniqueSlug(Service::class, $data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageService->upload($request->file('image'), 'services');
        }
        unset($data['image']);

        Service::create($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service added successfully.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'specialities' => Speciality::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->slugService->uniqueSlug(Service::class, $request->string('slug')->toString() ?: $data['name'], $service->id);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageService->upload($request->file('image'), 'services', $service->image_path);
        }
        unset($data['image']);

        $service->update($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->imageService->delete($service->image_path);
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service removed.');
    }

    public function togglePublish(Service $service): RedirectResponse
    {
        $service->update(['is_published' => ! $service->is_published]);

        return back()->with('success', 'Service visibility updated.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'speciality_id' => ['nullable', 'exists:specialities,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160'],
            'short_description' => ['required', 'string', 'max:500'],
            'full_description' => ['nullable', 'string', 'max:4000'],
            'benefits_text' => ['nullable', 'string', 'max:2000'],
            'icon_name' => ['required', 'string', 'max:60'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $data['benefits'] = blank($data['benefits_text'] ?? null)
            ? []
            : array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['benefits_text']))));
        $data['is_emergency_24x7'] = $request->boolean('is_emergency_24x7');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        unset($data['benefits_text']);

        return $data;
    }
}
