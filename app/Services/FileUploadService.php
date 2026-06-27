<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Centralized, defensive file upload handling.
 * Always saves directly under public/uploads/{folder} using move(),
 * which is far more reliable across hosting environments than the
 * storage disk abstraction (avoids symlink / disk-driver edge cases).
 */
class FileUploadService
{
    /**
     * Store an uploaded file and return just the filename (not full path).
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        $folder = trim($folder, '/');
        $destination = public_path('uploads/' . $folder);

        if (!is_dir($destination)) {
            mkdir($destination, 0775, true);
        }

        $safeName = self::safeFilename($file->getClientOriginalName());
        $filename = time() . '_' . Str::random(6) . '_' . $safeName;

        $file->move($destination, $filename);

        return $filename;
    }

    /**
     * Delete a previously uploaded file by filename, if it exists.
     */
    public static function delete(?string $filename, string $folder): void
    {
        if (!$filename) return;
        $path = public_path('uploads/' . trim($folder, '/') . '/' . $filename);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /**
     * Sanitize a filename: keep extension, strip unsafe characters.
     */
    private static function safeFilename(string $original): string
    {
        $ext  = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $name = pathinfo($original, PATHINFO_FILENAME);
        $name = Str::slug($name);
        $name = substr($name, 0, 60); // keep it short
        return $ext ? "{$name}.{$ext}" : $name;
    }
}
