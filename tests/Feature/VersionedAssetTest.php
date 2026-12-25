<?php

use App\Support\VersionedAsset;
use Illuminate\Support\Facades\File;

test('the link changes when the file changes', function () {
    $folder = sys_get_temp_dir().'/jasmine-assets-'.getmypid();
    File::makeDirectory($folder);
    app()->usePublicPath($folder);
    File::put($folder.'/site.css', 'a');

    touch($folder.'/site.css', 1000);
    expect(VersionedAsset::url('site.css'))->toBe(asset('site.css').'?v=1000');

    touch($folder.'/site.css', 2000);
    clearstatcache();
    expect(VersionedAsset::url('site.css'))->toBe(asset('site.css').'?v=2000');

    File::deleteDirectory($folder);
});

test('a missing file still gives a plain link', function () {
    expect(VersionedAsset::url('nope.css'))->toBe(asset('nope.css'));
});
