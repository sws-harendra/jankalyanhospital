<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HospitalSetting;
use App\Services\HospitalCacheService;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HospitalSettingController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageService,
        private readonly HospitalCacheService $cacheService,
    ) {}

    public function edit(Request $request): View
    {
        $tab = $request->string('tab', 'profile')->toString();

        return view('admin.hospital-settings.edit', [
            'settings' => HospitalSetting::current(),
            'activeTab' => in_array($tab, ['profile', 'about', 'website'], true) ? $tab : 'profile',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = HospitalSetting::query()->firstOrNew([]);

        $validated = $request->validate([
            'hospital_name' => ['required', 'string', 'max:200'],
            'trust_name' => ['nullable', 'string', 'max:200'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hero_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'emergency_phone' => ['required', 'string', 'max:40'],
            'primary_phone' => ['required', 'string', 'max:40'],
            'secondary_phone' => ['nullable', 'string', 'max:40'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'google_maps_embed_url' => ['nullable', 'string', 'max:1000'],
            'google_maps_link' => ['nullable', 'url', 'max:500'],
            'opd_timings_summary' => ['nullable', 'string', 'max:255'],
            'working_hours' => ['nullable', 'string', 'max:255'],
            'hero_badge' => ['nullable', 'string', 'max:150'],
            'hero_heading' => ['nullable', 'string', 'max:255'],
            'hero_subheading' => ['nullable', 'string', 'max:600'],
            'about_summary' => ['nullable', 'string', 'max:1200'],
            'history' => ['nullable', 'string', 'max:4000'],
            'mission' => ['nullable', 'string', 'max:1200'],
            'vision' => ['nullable', 'string', 'max:1200'],
            'core_values_text' => ['nullable', 'string', 'max:2000'],
            'infrastructure_summary' => ['nullable', 'string', 'max:2000'],
            'why_choose_us_summary' => ['nullable', 'string', 'max:2000'],
            'certifications_text' => ['nullable', 'string', 'max:2000'],
            'opd_fee_note' => ['nullable', 'string', 'max:500'],
            'footer_description' => ['nullable', 'string', 'max:500'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = $this->imageService->upload($request->file('logo'), 'hospital', $settings->logo_path);
        }

        if ($request->hasFile('hero_image_file')) {
            $validated['hero_image'] = $this->imageService->upload($request->file('hero_image_file'), 'hospital', $settings->hero_image);
        }

        $validated['core_values'] = $this->linesToArray($validated['core_values_text'] ?? null);
        $validated['certifications'] = $this->linesToArray($validated['certifications_text'] ?? null);

        unset($validated['logo'], $validated['hero_image_file'], $validated['core_values_text'], $validated['certifications_text']);

        $settings->fill($validated)->save();
        $this->cacheService->flushSettings();

        $tab = $request->string('active_tab', 'profile')->toString();

        return redirect()->route('admin.settings.edit', ['tab' => $tab])
            ->with('success', 'Hospital settings updated successfully.');
    }

    private function linesToArray(?string $text): array
    {
        if (blank($text)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }
}
