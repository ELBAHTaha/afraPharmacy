<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Re-encodes uploaded images with GD before they are stored on the public disk.
 *
 * Re-encoding (rather than storing the raw upload) guarantees that the stored file is a
 * plain bitmap image: EXIF metadata (e.g. GPS position) and any non-image payload are dropped.
 * Large photos are resized so product pages stay light on mobile networks.
 */
class ImageOptimizer
{
    /**
     * Store an uploaded image and return its path on the "public" disk.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $contents = (string) file_get_contents($file->getRealPath());
        $info = @getimagesizefromstring($contents);

        if ($info === false || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            throw new InvalidArgumentException('Le fichier envoyé n’est pas une image JPEG, PNG ou WebP valide.');
        }

        $image = @imagecreatefromstring($contents);

        if (! $image instanceof GdImage) {
            throw new InvalidArgumentException('Image illisible.');
        }

        if ($info[2] === IMAGETYPE_JPEG) {
            $image = static::applyExifOrientation($image, $file->getRealPath());
        }

        $image = static::resize($image, (int) config('pharmacy.uploads.max_dimension'));

        [$extension, $encoded] = static::encode($image);

        $path = trim($directory, '/').'/'.Str::uuid().'.'.$extension;
        Storage::disk('public')->put($path, $encoded, ['visibility' => 'public']);

        return $path;
    }

    protected static function resize(GdImage $image, int $maxDimension): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $largest = max($width, $height);

        if ($largest <= $maxDimension) {
            return $image;
        }

        $ratio = $maxDimension / $largest;
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $resized;
    }

    /**
     * @return array{0: string, 1: string} [extension, binary contents]
     */
    protected static function encode(GdImage $image): array
    {
        $quality = (int) config('pharmacy.uploads.quality');

        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();

        if (function_exists('imagewebp')) {
            imagewebp($image, null, $quality);
            $extension = 'webp';
        } else {
            imagepng($image, null, 8);
            $extension = 'png';
        }

        return [$extension, (string) ob_get_clean()];
    }

    /**
     * Phone photos are often stored sideways with an EXIF orientation flag; apply it before the metadata is dropped.
     */
    protected static function applyExifOrientation(GdImage $image, string $path): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $orientation = (int) (@exif_read_data($path)['Orientation'] ?? 1);

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        return $rotated instanceof GdImage ? $rotated : $image;
    }
}
