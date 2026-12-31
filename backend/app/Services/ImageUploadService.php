<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    /**
     * Store a validated uploaded image on the public disk and optionally remove the previous file.
     */
    public function upload(UploadedFile $file, string $directory, ?string $previousPath = null): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = Str::uuid()->toString() . '.' . $extension;
        $storedPath = $file->storeAs(trim($directory, '/'), $filename, 'public');

        if ($previousPath && $this->isManagedStoragePath($previousPath)) {
            Storage::disk('public')->delete($previousPath);
        }

        return $storedPath;
    }

    /**
     * Remove a previously uploaded image if it resides in managed storage.
     */
    public function delete(?string $path): void
    {
        if ($path && $this->isManagedStoragePath($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function isManagedStoragePath(string $path): bool
    {
        return ! Str::startsWith($path, ['http://', 'https://', '/', 'images/'])
            && ! Str::startsWith($path, 'seed/');
    }
}
