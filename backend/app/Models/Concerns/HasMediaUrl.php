<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasMediaUrl
{
    /**
     * Resolve a stored relative path or external/public path into a usable URL.
     */
    protected function resolveMediaUrl(?string $path, ?string $fallback = null): ?string
    {
        if (blank($path)) {
            return $fallback;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}
