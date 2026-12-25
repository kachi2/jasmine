<?php

namespace App\Repositories;

use App\Models\Industry;
use App\Repositories\Concerns\QueriesBySlug;
use App\Repositories\Contracts\IndustryRepositoryInterface;

/**
 * @extends EloquentRepository<Industry>
 */
class IndustryRepository extends EloquentRepository implements IndustryRepositoryInterface
{
    use QueriesBySlug;

    protected function model(): string
    {
        return Industry::class;
    }

    public function nameExists(string $name): bool
    {
        return $this->query()->where('name', $name)->exists();
    }

    public function findLikeOrCreate(?string $name): Industry
    {
        return $this->query()->where('name', 'LIKE', "%{$name}%")->first()
            ?? $this->create(['name' => $name]);
    }
}
