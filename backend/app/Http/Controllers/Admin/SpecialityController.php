<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Speciality;
use App\Services\ImageUploadService;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpecialityController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageService,
        private readonly SlugService $slugService,
    ) {}

    public function index(): View
    {
        $specialities = Speciality::query()
            ->withCount('doctors')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.specialities.index', compact('specialities'));
    }

    public function create(): View
    {
        return view('admin.specialities.form', [
            'speciality' => new Speciality(['is_published' => true, 'is_featured' => true, 'icon_name' => 'stethoscope']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->slugService->uniqueSlug(Speciality::class, $data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageService->upload($request->file('image'), 'specialities');
        }
        unset($data['image']);

        Speciality::create($data);

        return redirect()->route('admin.specialities.index')
            ->with('success', 'Speciality created successfully.');
    }

    public function edit(Speciality $speciality): View
    {
        return view('admin.specialities.form', compact('speciality'));
    }

    public function update(Request $request, Speciality $speciality): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->slugService->uniqueSlug(Speciality::class, $request->string('slug')->toString() ?: $data['name'], $speciality->id);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageService->upload($request->file('image'), 'specialities', $speciality->image_path);
        }
        unset($data['image']);

        $speciality->update($data);

        return redirect()->route('admin.specialities.index')
            ->with('success', 'Speciality updated successfully.');
    }

    public function destroy(Speciality $speciality): RedirectResponse
    {
        $this->imageService->delete($speciality->image_path);
        $speciality->delete();

        return redirect()->route('admin.specialities.index')
            ->with('success', 'Speciality removed.');
    }

    public function togglePublish(Speciality $speciality): RedirectResponse
    {
        $speciality->update(['is_published' => ! $speciality->is_published]);

        return back()->with('success', 'Speciality visibility updated.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160'],
            'short_description' => ['required', 'string', 'max:500'],
            'full_description' => ['nullable', 'string', 'max:4000'],
            'icon_name' => ['required', 'string', 'max:60'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'conditions_text' => ['nullable', 'string', 'max:2000'],
            'procedures_text' => ['nullable', 'string', 'max:2000'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $data['conditions_treated'] = $this->linesToArray($data['conditions_text'] ?? null);
        $data['procedures_offered'] = $this->linesToArray($data['procedures_text'] ?? null);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        unset($data['conditions_text'], $data['procedures_text']);

        return $data;
    }

    private function linesToArray(?string $text): array
    {
        if (blank($text)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }
}
