<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait StoresUploads
{
    /**
     * Saves an uploaded image to storage/app/public/{folder} and returns its
     * public-relative path (served through the public/storage symlink).
     */
    protected function storeUpload(UploadedFile $file, string $folder): string
    {
        $name = now()->format('Ymd-His') . '-' . Str::lower(Str::random(6)) . '.' . $file->guessExtension();
        $file->storeAs($folder, $name, 'public');

        return "storage/{$folder}/{$name}";
    }

    /** Deletes a previously uploaded file; bundled images in public/images are never touched. */
    protected function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
