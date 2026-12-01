<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menentukan URL gambar/video:
 * - path yang diawali "images/" atau "videos/" berada di folder public (aset bawaan/seed)
 * - selain itu berasal dari upload admin dan disimpan di disk "public" (storage/app/public)
 */
trait ResolvesMedia
{
    protected function mediaUrl(?string $path, ?string $fallback = 'images/placeholder.svg'): ?string
    {
        if (! $path) {
            return $fallback ? asset($fallback) : null;
        }

        if (Str::startsWith($path, ['images/', 'videos/'])) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }

    /** Hapus file upload lama (aset bawaan di folder public tidak pernah dihapus). */
    public static function deleteUploaded(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['images/', 'videos/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
