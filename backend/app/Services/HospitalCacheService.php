<?php

namespace App\Services;

use App\Models\HospitalSetting;
use App\Models\SeoSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class HospitalCacheService
{
    public const SETTINGS_KEY = 'hospital_settings.current.v2';

    public function settings(): HospitalSetting
    {
        if (! Schema::hasTable('hospital_settings')) {
            return HospitalSetting::current();
        }

        $attributes = Cache::remember(self::SETTINGS_KEY, now()->addMinutes(30), function () {
            return HospitalSetting::current()->getAttributes();
        });

        if (! is_array($attributes)) {
            Cache::forget(self::SETTINGS_KEY);
            return HospitalSetting::current();
        }

        $setting = new HospitalSetting();
        $setting->setRawAttributes($attributes, true);
        $setting->exists = isset($attributes['id']);

        return $setting;
    }

    public function seo(string $pageKey): ?SeoSetting
    {
        if (! Schema::hasTable('seo_settings')) {
            return null;
        }

        $cacheKey = "seo_settings.v2.{$pageKey}";
        $attributes = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($pageKey) {
            return SeoSetting::query()->where('page_key', $pageKey)->first()?->getAttributes();
        });

        if (! is_array($attributes)) {
            return null;
        }

        $seo = new SeoSetting();
        $seo->setRawAttributes($attributes, true);
        $seo->exists = isset($attributes['id']);

        return $seo;
    }

    public function flushSettings(): void
    {
        Cache::forget(self::SETTINGS_KEY);
    }

    public function flushSeo(string $pageKey): void
    {
        Cache::forget("seo_settings.v2.{$pageKey}");
    }
}
