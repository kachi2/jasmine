<?php

namespace App\Repositories\Concerns;

use Illuminate\Database\Eloquent\Model;

trait QueriesBySlug
{
    public function findBySlugOrFail(string $slug): Model
    {
        return $this->query()->where('slug', $slug)->firstOrFail();
    }
}
