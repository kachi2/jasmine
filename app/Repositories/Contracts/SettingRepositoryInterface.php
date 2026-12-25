<?php

namespace App\Repositories\Contracts;

use App\Models\Setting;

/**
 * The site has a single settings record, so this is not a regular repository.
 */
interface SettingRepositoryInterface
{
    /**
     * The saved settings, or unsaved defaults so pages still render without them.
     */
    public function current(): Setting;

    public function save(array $attributes): Setting;
}
