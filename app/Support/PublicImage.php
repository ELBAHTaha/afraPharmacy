<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Resolves image paths stored in the database.
 *
 * - `demo/...`  → illustrations bundled in public/images/demo (demonstration content only)
 * - anything else → files uploaded through the admin, on the "public" disk (storage/app/public)
 */
class PublicImage
{
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (static::isBundled($path)) {
            return asset('images/'.$path);
        }

        return Storage::disk('public')->url($path);
    }

    public static function delete(?string $path): void
    {
        if (blank($path) || static::isBundled($path)) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public static function isBundled(string $path): bool
    {
        return str_starts_with($path, 'demo/');
    }
}
