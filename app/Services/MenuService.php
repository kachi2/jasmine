<?php

namespace App\Services;

use App\Models\SubMenu;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\Contracts\PageRepositoryInterface;
use App\Repositories\Contracts\SubMenuRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * Keeps a menu's has_child flag in step with its sub menus.
 */
class MenuService
{
    public function __construct(
        private MenuRepositoryInterface $menus,
        private SubMenuRepositoryInterface $subMenus,
        private PageRepositoryInterface $pages,
        private ImageService $images,
    ) {}

    public function addSubMenu(int|string $menuId, string $name, string $title, UploadedFile $image): SubMenu
    {
        $menu = $this->menus->findOrFail($menuId);

        return DB::transaction(function () use ($menu, $name, $title, $image) {
            $this->menus->markAsParent($menu->id);

            return $this->subMenus->create([
                'menu_id' => $menu->id,
                'name' => $name,
                'title' => $title,
                'image' => $this->images->store($image),
            ]);
        });
    }

    /**
     * Delete a sub menu together with its pages.
     */
    public function removeSubMenu(int|string $id): void
    {
        $subMenu = $this->subMenus->findOrFail($id);

        DB::transaction(function () use ($subMenu) {
            $this->pages->deleteForSubMenu($subMenu->id);
            $this->subMenus->delete($subMenu->id);

            if ($this->subMenus->forMenu($subMenu->menu_id)->isEmpty()) {
                $this->menus->clearParent($subMenu->menu_id);
            }
        });
    }
}
