<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ImagePath
{
    /**
     * Resolve a stored image path to a public URL.
     *
     * Paths under `images/` are served from the public directory, anything
     * else is treated as a path on the public storage disk.
     */
    public static function url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return '/'.$path;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Resolve a list of stored image paths to public URLs.
     *
     * @param  array<int, string>|null  $paths
     * @return list<string>
     */
    public static function urls(?array $paths): array
    {
        return array_values(array_filter(array_map(
            fn (string $path) => static::url($path),
            $paths ?? [],
        )));
    }
}
