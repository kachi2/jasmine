<?php

namespace App\Support;

/**
 * Links to CSS and JS files that change when the file does.
 */
class VersionedAsset
{
    /**
     * Add the file's last change time to its link, so browsers and Cloudflare fetch
     * the new file after a deploy instead of showing a cached copy.
     */
    public static function url(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}
