<?php

namespace App\Repositories;

use App\Models\Setting;
use App\Repositories\Contracts\SettingRepositoryInterface;

class SettingRepository implements SettingRepositoryInterface
{
    public function current(): Setting
    {
        return Setting::latest()->first() ?? new Setting(['site_name' => config('app.name')]);
    }

    public function save(array $attributes): Setting
    {
        $setting = Setting::firstOrNew();
        $setting->fill($attributes)->save();

        return $setting;
    }
}
