<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Helper abstraksi unggah, hapus, dan resolusi URL media melalui Laravel Filesystem.
 *
 * Disk dapat diganti lewat config `filesystems.uploads_disk` (env `FILESYSTEM_UPLOADS_DISK`):
 * `public` saat pengembangan lokal dan `supabase` (S3) saat produksi.
 */
class MediaStorage
{
    public static function diskName(): string
    {
        return (string) config('filesystems.uploads_disk', 'public');
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store(trim($directory, '/'), self::diskName());
    }

    public static function replace(UploadedFile $file, string $directory, ?string $oldPath): string
    {
        $newPath = self::store($file, $directory);
        self::delete($oldPath);

        return $newPath;
    }

    public static function delete(?string $path): void
    {
        if (! $path || self::isExternalOrBundled($path)) {
            return;
        }

        $disk = Storage::disk(self::diskName());

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/') && is_file(public_path($path))) {
            return asset($path);
        }

        return Storage::disk(self::diskName())->url($path);
    }

    private static function isExternalOrBundled(string $path): bool
    {
        return Str::startsWith($path, ['http://', 'https://', '/', 'images/']);
    }
}
