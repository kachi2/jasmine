<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Enums\Status;
use App\Exceptions\MenuAlreadyAssignedException;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\Contracts\PageRepositoryInterface;
use App\Repositories\Contracts\SubMenuRepositoryInterface;
use App\Services\ImageService;
use App\Services\PageService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagePagesController extends Controller
{
    public function __construct(
        private PageRepositoryInterface $pages,
        private MenuRepositoryInterface $menus,
        private SubMenuRepositoryInterface $subMenus,
        private PageService $pageService,
        private ImageService $images,
    ) {}

    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => $this->pages->all(),
            'bheading' => 'Manage pages',
            'breadcrumb' => 'Pages Index',
        ]);
    }

    public function pagesCreate(): View
    {
        return view('admin.pages.create', [
            'Pagesmenu' => $this->menus->all(),
            'bheading' => 'Manage pages',
            'breadcrumb' => 'Create Page',
        ]);
    }

    public function getSubMenus(string $id): JsonResponse
    {
        return response()->json($this->subMenus->forMenu($id));
    }

    public function pagesStore(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required',
            'contents' => 'required',
            'image' => 'required',
        ]);

        try {
            $this->pageService->publish(
                $request->title,
                $request->contents,
                $request->file('image'),
                $request->menu_id,
                $request->subMenu_id,
            );
        } catch (MenuAlreadyAssignedException $e) {
            $this->flash(AlertType::Error, $e->getMessage());

            return back()->withInput();
        } catch (Exception $e) {
            report($e);
            $this->flash(AlertType::Error, 'Request Failed, try again');

            return back()->withInput();
        }

        $this->flash(AlertType::Success, 'Page added successfully');

        return back();
    }

    public function pagesEdit(string $id): View
    {
        return view('admin.pages.edit', [
            'page' => $this->pages->findOrFail($id),
            'bheading' => 'Manage pages',
            'breadcrumb' => 'Edit Page',
        ]);
    }

    public function pagesUpdate(Request $request, string $id): RedirectResponse
    {
        $data = array_filter($request->only(['title', 'contents']));

        if ($request->hasFile('image')) {
            $data['metas'] = $this->images->store($request->file('image'));
        }

        $this->pages->update($id, $data);
        $this->flash(AlertType::Success, 'Page updated successfully');

        return back();
    }

    public function pagesDelete(string $id): RedirectResponse
    {
        $this->pages->delete($id);
        $this->flash(AlertType::Error, 'Page Deleted successfully');

        return back();
    }

    public function pagesActivate(string $id): RedirectResponse
    {
        $this->pages->setStatus($id, Status::Active);
        $this->flash(AlertType::Error, 'Page Updated successfully');

        return back();
    }

    public function pagesDisable(string $id): RedirectResponse
    {
        $this->pages->setStatus($id, Status::Inactive);
        $this->flash(AlertType::Error, 'Page Update successfully');

        return back();
    }
}
