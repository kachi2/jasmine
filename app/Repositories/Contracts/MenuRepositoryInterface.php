<?php

namespace App\Repositories\Contracts;

use App\Enums\MenuSlug;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends FindsBySlug<Menu>
 * @extends RepositoryInterface<Menu>
 */
interface MenuRepositoryInterface extends FindsBySlug, RepositoryInterface, TogglesStatus
{
    /** @return Collection<int, Menu> */
    public function active(): Collection;

    public function nameExists(string $name): bool;

    public function findBySlug(MenuSlug $slug): ?Menu;

    public function markAsParent(int $id): void;

    public function clearParent(int $id): void;
}
