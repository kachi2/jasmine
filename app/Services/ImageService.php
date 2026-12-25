<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{
    private const DIRECTORY = 'images';

    /**
     * Store an uploaded image in public/images and return its new file name.
     */
    public function store(UploadedFile $image): string
    {
        $fileName = $this->uniqueName($image);
        $image->move(self::DIRECTORY, $fileName);

        return $fileName;
    }

    public function storeResized(UploadedFile $image, int $width, int $height): string
    {
        $fileName = $this->uniqueName($image);
        Image::read($image)->resize($width, $height)->save(self::DIRECTORY.'/'.$fileName);

        return $fileName;
    }

    /**
     * Replace the site logo in public/assets and return its file name.
     */
    public function storeLogo(UploadedFile $image): string
    {
        $fileName = 'logo.'.$image->getClientOriginalExtension();
        $image->move('assets', $fileName);

        return $fileName;
    }

    private function uniqueName(UploadedFile $image): string
    {
        return time().'.'.$image->getClientOriginalExtension();
    }
}
