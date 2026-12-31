<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\ImageUploadService;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageService,
        private readonly SlugService $slugService,
    ) {}

    public function index(): View
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', [
            'facility' => new Facility(['is_published' => true, 'icon_name' => 'building-2', 'category' => 'Clinical Care']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->slugService->uniqueSlug(Facility::class, $data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageService->upload($request->file('image'), 'facilities');
        }
        unset($data['image']);

        Facility::create($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility added successfully.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->slugService->uniqueSlug(Facility::class, $data['name'], $facility->id);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageService->upload($request->file('image'), 'facilities', $facility->image_path);
        }
        unset($data['image']);

        $facility->update($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility updated successfully.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->imageService->delete($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility deleted.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'short_description' => ['required', 'string', 'max:500'],
            'full_description' => ['nullable', 'string', 'max:3000'],
            'icon_name' => ['required', 'string', 'max:60'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $data['is_24x7'] = $request->boolean('is_24x7');
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
