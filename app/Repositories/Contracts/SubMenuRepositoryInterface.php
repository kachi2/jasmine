<?php

namespace App\Repositories\Contracts;

use App\Models\SubMenu;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends FindsBySlug<SubMenu>
 * @extends RepositoryInterface<SubMenu>
 */
interface SubMenuRepositoryInterface extends FindsBySlug, RepositoryInterface
{
    /** @return Collection<int, SubMenu> */
    public function forMenu(int|string $menuId): Collection;

    /** @return Collection<int, SubMenu> */
    public function activeForMenu(int|string $menuId): Collection;

    /**
     * The services the company offers, which are the sub menus of the Services menu.
     *
     * @return Collection<int, SubMenu>
     */
    public function services(): Collection;

    public function aboutPage(): ?SubMenu;
}
