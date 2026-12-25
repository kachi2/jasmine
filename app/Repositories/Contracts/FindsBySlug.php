<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Model;

/**
 * Repositories whose records have a public page addressed by slug.
 *
 * @template TModel of Model
 */
interface FindsBySlug
{
    /** @return TModel */
    public function findBySlugOrFail(string $slug): Model;
}
