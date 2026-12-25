<?php

namespace App\Repositories;

use App\Models\Slider;
use App\Repositories\Concerns\ManagesStatus;
use App\Repositories\Contracts\SliderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends EloquentRepository<Slider>
 */
class SliderRepository extends EloquentRepository implements SliderRepositoryInterface
{
    use ManagesStatus;

    protected function model(): string
    {
        return Slider::class;
    }

    public function active(): Collection
    {
        return $this->activeQuery()->latest()->get();
    }
}
