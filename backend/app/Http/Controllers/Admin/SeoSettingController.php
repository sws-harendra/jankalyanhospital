<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use App\Services\HospitalCacheService;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoSettingController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageService,
        private readonly HospitalCacheService $cacheService,
    ) {}

    public function index(): View
    {
        return view('admin.seo-settings.index', [
            'seoPages' => SeoSetting::query()->orderBy('id')->get(),
        ]);
    }

    public function edit(SeoSetting $seoSetting): View
    {
        return view('admin.seo-settings.edit', compact('seoSetting'));
    }

    public function update(Request $request, SeoSetting $seoSetting): RedirectResponse
    {
        $data = $request->validate([
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'robots_directive' => ['required', 'string', 'max:60'],
            'schema_type' => ['required', 'string', 'max:60'],
        ]);

        if ($request->hasFile('og_image_file')) {
            $data['og_image'] = $this->imageService->upload($request->file('og_image_file'), 'seo', $seoSetting->og_image);
        }
        unset($data['og_image_file']);

        $seoSetting->update($data);
        $this->cacheService->flushSeo($seoSetting->page_key);

        return redirect()->route('admin.seo-settings.index')
            ->with('success', "SEO settings updated for '{$seoSetting->page_label}'.");
    }
}
