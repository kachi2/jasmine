<?php

namespace App\Repositories\Contracts;

use App\Models\Slider;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends RepositoryInterface<Slider>
 */
interface SliderRepositoryInterface extends RepositoryInterface, TogglesStatus
{
    /** @return Collection<int, Slider> */
    public function active(): Collection;
}
