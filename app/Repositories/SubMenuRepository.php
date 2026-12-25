<?php

namespace App\Repositories;

use App\Models\Menu;
use App\Models\SubMenu;
use App\Repositories\Concerns\QueriesBySlug;
use App\Repositories\Contracts\SubMenuRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends EloquentRepository<SubMenu>
 */
class SubMenuRepository extends EloquentRepository implements SubMenuRepositoryInterface
{
    use QueriesBySlug;

    protected function model(): string
    {
        return SubMenu::class;
    }

    public function forMenu(int|string $menuId): Collection
    {
        return $this->query()->where('menu_id', $menuId)->get();
    }

    public function activeForMenu(int|string $menuId): Collection
    {
        return $this->query()->where(['menu_id' => $menuId, 'is_active' => 1])->get();
    }

    public function services(): Collection
    {
        return $this->forMenu(Menu::SERVICES_ID);
    }

    public function aboutPage(): ?SubMenu
    {
        return $this->query()->where(['slug' => 'about-us', 'is_active' => 1])->first();
    }
}
