<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use App\Repositories\Contracts\IndustryRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private IndustryRepositoryInterface $industries,
        private ClientJobRepositoryInterface $jobs,
    ) {}

    public function index(): View
    {
        return view('admin.category.index', [
            'category' => $this->industries->latest(),
            'bheading' => 'Manage Jobs Industry',
            'breadcrumb' => 'Jobs Industry',
        ]);
    }

    public function create(): View
    {
        return view('admin.category.create', [
            'bheading' => 'Create Jobs Industry',
            'breadcrumb' => 'Create Jobs Industry',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['name' => 'required']);

        if ($this->industries->nameExists($request->name)) {
            $this->flash(AlertType::Error, 'Industry already exist');

            return back()->withInput();
        }

        $this->industries->create(['name' => $request->name]);
        $this->flash(AlertType::Success, 'Industry added successfully');

        return back();
    }

    public function edit(string $id): View
    {
        return view('admin.category.edit', [
            'category' => $this->industries->findOrFail($id),
            'bheading' => 'Industry Edit',
            'breadcrumb' => 'Job Industry',
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $this->industries->update($id, ['name' => $request->name]);
        $this->flash(AlertType::Success, 'Industry Updated successfully');

        return back();
    }

    public function delete(string $id): RedirectResponse
    {
        $industry = $this->industries->findOrFail($id);

        if ($this->jobs->existsInIndustry($industry->id)) {
            $this->flash(AlertType::Error, 'You cannot delete this Industry, Jobs are already assigned to it');

            return back();
        }

        $this->industries->delete($industry->id);
        $this->flash(AlertType::Success, 'Industry Deleted successfully');

        return back();
    }
}
