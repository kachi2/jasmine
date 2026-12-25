<?php

namespace App\Repositories;

use App\Models\Blog;
use App\Repositories\Concerns\ManagesStatus;
use App\Repositories\Concerns\QueriesBySlug;
use App\Repositories\Contracts\BlogRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends EloquentRepository<Blog>
 */
class BlogRepository extends EloquentRepository implements BlogRepositoryInterface
{
    use ManagesStatus, QueriesBySlug;

    protected function model(): string
    {
        return Blog::class;
    }

    public function published(?int $limit = null): Collection
    {
        return $this->activeQuery()->latest()->when($limit, fn (Builder $query) => $query->limit($limit))->get();
    }

    public function popular(): Collection
    {
        return $this->activeQuery()->where('views', '>', 0)->get();
    }
}
