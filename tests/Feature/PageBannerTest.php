<?php

use App\Support\PageBanner;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

test('the banner is the page photo, unless it is missing or too small', function () {
    $folder = sys_get_temp_dir().'/jasmine-banner-'.getmypid();
    File::makeDirectory($folder.'/images', recursive: true);
    app()->usePublicPath($folder);
    File::put($folder.'/images/wide.png', UploadedFile::fake()->image('a.png', 400, 50)->getContent());
    File::put($folder.'/images/small.png', UploadedFile::fake()->image('b.png', 399, 50)->getContent());

    $default = asset('assets/Banner.jpg');

    expect(PageBanner::url('wide.png'))->toBe(asset('images/wide.png'))
        ->and(PageBanner::url('small.png'))->toBe($default)
        ->and(PageBanner::url('missing.png'))->toBe($default)
        ->and(PageBanner::url(null))->toBe($default);

    File::deleteDirectory($folder);
});
