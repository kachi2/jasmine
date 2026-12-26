<?php

namespace App\Support;

class PageBanner
{
    private const DEFAULT = 'assets/Banner.jpg';

    /** Narrower photos look badly blurred when stretched across the page. */
    private const MIN_WIDTH = 400;

    /**
     * Link to the photo behind a page title: the page's own photo, or the default banner.
     */
    public static function url(?string $image): string
    {
        $file = public_path('images/'.$image);

        if (! $image || ! is_file($file)) {
            return asset(self::DEFAULT);
        }

        $size = @getimagesize($file);

        return asset($size && $size[0] >= self::MIN_WIDTH ? 'images/'.$image : self::DEFAULT);
    }
}
