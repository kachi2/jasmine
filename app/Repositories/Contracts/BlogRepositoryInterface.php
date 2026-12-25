<?php

namespace App\Repositories\Contracts;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends FindsBySlug<Blog>
 * @extends RepositoryInterface<Blog>
 */
interface BlogRepositoryInterface extends FindsBySlug, RepositoryInterface, TogglesStatus
{
    /** @return Collection<int, Blog> */
    public function published(?int $limit = null): Collection;

    /** @return Collection<int, Blog> */
    public function popular(): Collection;
}
