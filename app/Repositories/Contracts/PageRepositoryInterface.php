<?php

namespace App\Repositories\Contracts;

use App\Models\Page;

/**
 * @extends RepositoryInterface<Page>
 */
interface PageRepositoryInterface extends RepositoryInterface, TogglesStatus
{
    public function forMenu(int $menuId): ?Page;

    public function forSubMenu(int $subMenuId): ?Page;

    public function deleteForSubMenu(int $subMenuId): void;
}
