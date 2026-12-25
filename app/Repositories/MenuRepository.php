<?php

namespace App\Repositories;

use App\Enums\MenuSlug;
use App\Models\Menu;
use App\Repositories\Concerns\ManagesStatus;
use App\Repositories\Concerns\QueriesBySlug;
use App\Repositories\Contracts\MenuRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends EloquentRepository<Menu>
 */
class MenuRepository extends EloquentRepository implements MenuRepositoryInterface
{
    use ManagesStatus, QueriesBySlug;

    protected function model(): string
    {
        return Menu::class;
    }

    public function active(): Collection
    {
        return $this->activeQuery()->get();
    }

    public function nameExists(string $name): bool
    {
        return $this->query()->where('name', $name)->exists();
    }

    public function findBySlug(MenuSlug $slug): ?Menu
    {
        return $this->query()->where('slug', $slug->value)->first();
    }

    public function markAsParent(int $id): void
    {
        // is_active is not mass assignable on Menu, so update through the query builder.
        $this->query()->whereKey($id)->update(['has_child' => 1, 'is_active' => 1]);
    }

    public function clearParent(int $id): void
    {
        $this->query()->whereKey($id)->update(['has_child' => null]);
    }
}
