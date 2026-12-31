<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Menyimpan berkas gambar ke Supabase Storage bila dikonfigurasi,
 * atau ke disk public Laravel sebagai fallback lokal.
 */
class ImageUploader
{
    public static function disk(): string
    {
        if (config('filesystems.supabase_ready') && class_exists('League\\Flysystem\\AwsS3V3\\AwsS3V3Adapter')) {
            return 'supabase';
        }

        return 'public';
    }

    public static function store(?UploadedFile $file, string $directory = 'media'): ?string
    {
        if (! $file) {
            return null;
        }

        $path = $file->store($directory, self::disk());

        return is_string($path) ? $path : null;
    }

    public static function delete(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'http')) {
            return;
        }

        Storage::disk(self::disk())->delete($path);
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk(self::disk())->url($path);
    }
}
