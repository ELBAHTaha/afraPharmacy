<?php

namespace App\Filament\Support;

use App\Support\ImageOptimizer;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Image upload used across the admin: JPEG / PNG / WebP only, size-limited, and re-encoded
 * server-side (ImageOptimizer) before being stored in storage/app/public/{directory}.
 */
class ImageUploadField
{
    public static function make(string $name, string $directory): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->acceptedFileTypes(config('pharmacy.uploads.accepted_mime_types'))
            ->maxSize(config('pharmacy.uploads.max_kilobytes'))
            ->imageEditor()
            ->imagePreviewHeight('220')
            ->helperText('Formats acceptés : JPG, PNG ou WebP — 4 Mo maximum. L’image est automatiquement optimisée.')
            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageOptimizer::store($file, $directory));
    }
}
