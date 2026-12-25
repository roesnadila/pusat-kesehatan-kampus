<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    public static function disk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    public static function upload(?UploadedFile $file, string $directory = 'uploads'): ?string
    {
        if (! $file) {
            return null;
        }

        $disk = self::disk();
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = Str::uuid()->toString().'.'.$extension;
        $path = trim($directory, '/').'/'.$filename;

        $stream = fopen($file->getRealPath(), 'r');
        Storage::disk($disk)->put($path, $stream, [
            'visibility' => 'public',
        ]);
        if (is_resource($stream)) {
            fclose($stream);
        }

        return $path;
    }

    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback ? asset($fallback) : null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        if (Str::startsWith($normalized, 'images/')) {
            return asset($normalized);
        }

        $disk = self::disk();

        if ($disk === 's3') {
            $baseUrl = config('filesystems.disks.s3.url');
            if ($baseUrl) {
                return rtrim($baseUrl, '/').'/'.$normalized;
            }
        }

        if ($disk === 'public') {
            return asset('storage/'.$normalized);
        }

        return Storage::disk($disk)->url($normalized);
    }

    public static function isManagedUpload(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        $normalized = ltrim($path, '/');

        return ! Str::startsWith($normalized, ['http://', 'https://', 'images/']);
    }

    public static function delete(?string $path): bool
    {
        if (! self::isManagedUpload($path)) {
            return false;
        }

        $disk = Storage::disk(self::disk());
        $normalized = ltrim($path, '/');

        if ($disk->exists($normalized)) {
            return $disk->delete($normalized);
        }

        return false;
    }

    public static function exists(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        $normalized = ltrim($path, '/');

        if (Str::startsWith($normalized, 'images/')) {
            return file_exists(public_path($normalized));
        }

        return Storage::disk(self::disk())->exists($normalized);
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    public static function uniqueSlug(string $modelClass, string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
