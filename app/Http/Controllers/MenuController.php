<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Enums\Status;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\Contracts\SubMenuRepositoryInterface;
use App\Services\ImageService;
use App\Services\MenuService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(
        private MenuRepositoryInterface $menus,
        private SubMenuRepositoryInterface $subMenus,
        private MenuService $menuService,
        private ImageService $images,
    ) {}

    public function index(): View
    {
        return view('admin.menu.index', [
            'Pagemenus' => $this->menus->all(),
            'bheading' => 'Website Menu',
            'breadcrumb' => 'Website Menu',
        ]);
    }

    public function create(): View
    {
        return view('admin.menu.create', [
            'bheading' => 'Website Menu',
            'breadcrumb' => 'Website Menu',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['name' => 'required']);

        if ($this->menus->nameExists($request->name)) {
            $this->flash(AlertType::Error, 'Menu already exist');

            return back()->withInput();
        }

        $this->menus->create([
            'name' => $request->name,
            'status' => Status::Active->value,
        ]);
        $this->flash(AlertType::Success, 'Menu added successfully');

        return back();
    }

    public function edit(string $id): View
    {
        return view('admin.menu.edit', [
            'menu' => $this->menus->findOrFail($id),
            'bheading' => 'Menu Edit',
            'breadcrumb' => 'Website Menu',
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $this->menus->update($id, ['name' => $request->name]);
        $this->flash(AlertType::Success, 'Menu updated successfully');

        return back();
    }

    public function disable(string $id): RedirectResponse
    {
        $this->menus->setStatus($id, Status::Inactive);
        $this->flash(AlertType::Error, 'Menu disabled successfully');

        return back();
    }

    public function enable(string $id): RedirectResponse
    {
        $this->menus->setStatus($id, Status::Active);
        $this->flash(AlertType::Success, 'Menu Enabled successfully');

        return back();
    }

    public function subMenuCreate(string $id): View
    {
        $menu = $this->menus->findOrFail($id);

        return view('admin.sub_menu.create', [
            'menu' => $menu,
            'bheading' => 'Create sub Menu for '.$menu->name,
            'breadcrumb' => 'SubMenu',
        ]);
    }

    public function subMenuStore(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'name' => 'required',
            'image' => 'file|required',
            'title' => 'max:245|required',
        ]);

        $this->menuService->addSubMenu(
            $id,
            $request->name,
            $request->title,
            $request->file('image'),
        );
        $this->flash(AlertType::Success, 'Sub Menu created successfully');

        return back();
    }

    public function subMenuDelete(string $id): RedirectResponse
    {
        $this->menuService->removeSubMenu($id);
        $this->flash(AlertType::Error, 'Sub Menu Deleted Successfully');

        return back();
    }

    public function subMenuEdit(string $id): View
    {
        $subMenu = $this->subMenus->findOrFail($id);

        return view('admin.sub_menu.edit', [
            'submenu' => $subMenu,
            'bheading' => 'Edit '.$subMenu->name,
            'breadcrumb' => 'SubMenu',
        ]);
    }

    public function subMenuUpdate(Request $request, string $id): RedirectResponse
    {
        $data = array_filter($request->only(['title', 'name']));

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->store($request->file('image'));
        }

        $this->subMenus->update($id, $data);
        $this->flash(AlertType::Success, 'Sub Menu Updated Successfully');

        return back();
    }
}
