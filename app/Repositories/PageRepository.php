<?php

namespace App\Repositories;

use App\Models\Page;
use App\Repositories\Concerns\ManagesStatus;
use App\Repositories\Contracts\PageRepositoryInterface;

/**
 * @extends EloquentRepository<Page>
 */
class PageRepository extends EloquentRepository implements PageRepositoryInterface
{
    use ManagesStatus;

    protected function model(): string
    {
        return Page::class;
    }

    public function forMenu(int $menuId): ?Page
    {
        return $this->query()->where('menu_id', $menuId)->first();
    }

    public function forSubMenu(int $subMenuId): ?Page
    {
        return $this->query()->where('sub_menu_id', $subMenuId)->first();
    }

    public function deleteForSubMenu(int $subMenuId): void
    {
        $this->query()->where('sub_menu_id', $subMenuId)->delete();
    }
}
