<?php

namespace App\Services;

use App\Enums\Status;
use App\Exceptions\MenuAlreadyAssignedException;
use App\Models\Page;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\Contracts\PageRepositoryInterface;
use App\Repositories\Contracts\SubMenuRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class PageService
{
    public function __construct(
        private PageRepositoryInterface $pages,
        private MenuRepositoryInterface $menus,
        private SubMenuRepositoryInterface $subMenus,
        private ImageService $images,
    ) {}

    /**
     * Publish a page on a sub menu when one was chosen, otherwise on the menu itself.
     *
     * @throws MenuAlreadyAssignedException
     */
    public function publish(string $title, string $contents, UploadedFile $image, ?string $menuId, ?string $subMenuId): Page
    {
        $onSubMenu = is_numeric($subMenuId);

        $menu = $onSubMenu
            ? $this->subMenus->findOrFail($subMenuId)
            : $this->menus->findOrFail((int) $menuId);

        if ($menu->is_active == 1) {
            throw new MenuAlreadyAssignedException;
        }

        return DB::transaction(function () use ($menu, $onSubMenu, $title, $contents, $image) {
            $menu->update(['is_active' => 1]);

            return $this->pages->create([
                $onSubMenu ? 'sub_menu_id' : 'menu_id' => $menu->id,
                'title' => $title,
                'contents' => $contents,
                'metas' => $this->images->store($image),
                'status' => Status::Active->value,
            ]);
        });
    }
}
