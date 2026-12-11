<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use InvalidArgumentException;

class FileUploadHelper
{
    private const ALLOWED_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    public static function uploadImage(UploadedFile $file, string $prefix = 'file', string $folder = 'uploads/custom-images'): string
    {
        $extension = strtolower((string) $file->extension());
        if (!in_array($extension, self::ALLOWED_IMAGE_EXTENSIONS, true)) {
            throw new InvalidArgumentException('Unsupported image file type.');
        }

        $safePrefix = preg_replace('/[^a-zA-Z0-9_-]/', '', $prefix) ?: 'file';
        $safeFolder = trim(str_replace('..', '', $folder), '/');
        $filename = $safePrefix . '-' . date('Y-m-d') . '-' . Str::uuid() . '.' . $extension;
        $path = $safeFolder . '/' . $filename;

        $file->move(public_path($safeFolder), $filename);

        return $path;
    }

    public static function deleteImage(string $path): bool
    {
        if (str_contains($path, '..')) {
            return false;
        }

        $fullPath = public_path(ltrim($path, '/'));

        if (File::exists($fullPath) && File::isFile($fullPath)) {
            return File::delete($fullPath);
        }

        return false;
    }
}
