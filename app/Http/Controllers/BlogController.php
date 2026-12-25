<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Enums\Status;
use App\Repositories\Contracts\BlogRepositoryInterface;
use App\Services\ImageService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(
        private BlogRepositoryInterface $blogs,
        private ImageService $images,
    ) {}

    public function index(): View
    {
        return view('admin.blogs.index', [
            'blogs' => $this->blogs->latest(),
            'bheading' => 'Manage Blogs',
            'breadcrumb' => 'Blog Post',
        ]);
    }

    public function blogsCreate(): View
    {
        return view('admin.blogs.create', [
            'bheading' => 'Manage Blogs',
            'breadcrumb' => 'Post Blogs',
        ]);
    }

    public function blogsStore(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required',
            'contents' => 'required',
            'image' => 'required',
        ]);

        try {
            $this->blogs->create([
                'title' => $request->title,
                'contents' => $request->contents,
                'image' => $this->images->store($request->file('image')),
                'status' => Status::Active->value,
            ]);
        } catch (Exception $e) {
            report($e);
            $this->flash(AlertType::Error, 'Request Failed, try again');

            return back()->withInput();
        }

        $this->flash(AlertType::Success, 'Page added successfully');

        return back();
    }

    public function blogsEdit(string $id): View
    {
        return view('admin.blogs.edit', [
            'blog' => $this->blogs->findOrFail($id),
            'latest' => $this->blogs->latest(5),
            'bheading' => 'Manage Blogs',
            'breadcrumb' => 'Edit Blog Post',
        ]);
    }

    public function blogsUpdate(Request $request, string $id): RedirectResponse
    {
        $blog = $this->blogs->findOrFail($id);

        try {
            $data = array_filter($request->only(['title', 'contents']));

            if ($request->hasFile('image')) {
                $data['image'] = $this->images->storeResized($request->file('image'), 400, 250);
            }

            $this->blogs->update($blog->id, $data);
        } catch (Exception $e) {
            report($e);
            $this->flash(AlertType::Error, 'Request Failed, try again');

            return back()->withInput();
        }

        $this->flash(AlertType::Success, 'Blog added successfully');

        return back();
    }

    public function blogsDelete(string $id): RedirectResponse
    {
        $this->blogs->delete($id);
        $this->flash(AlertType::Error, 'Page Deleted successfully');

        return back();
    }

    public function blogsActivate(string $id): RedirectResponse
    {
        $this->blogs->setStatus($id, Status::Active);
        $this->flash(AlertType::Error, 'Page Updated successfully');

        return back();
    }

    public function blogsDisable(string $id): RedirectResponse
    {
        $this->blogs->setStatus($id, Status::Inactive);
        $this->flash(AlertType::Error, 'Page Update successfully');

        return back();
    }
}
