<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Repositories\FaqRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function __construct(
        private FaqRepository $faqs,
    ) {}

    public function index(): View
    {
        return view('admin.faq.index', [
            'faqs' => $this->faqs->latest(),
            'bheading' => 'Manage Faq',
            'breadcrumb' => 'Manage Faq',
        ]);
    }

    public function create(): View
    {
        return view('admin.faq.create', [
            'bheading' => 'Manage Faqs',
            'breadcrumb' => 'Manage Faq',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'contents' => 'required',
            'title' => 'required',
        ]);

        $this->faqs->create([
            'content' => $request->contents,
            'title' => $request->title,
        ]);
        $this->flash(AlertType::Success, 'Faq Added Successfully');

        return back();
    }

    public function edit(string $id): View
    {
        return view('admin.faq.edit', [
            'faq' => $this->faqs->findOrFail($id),
            'bheading' => 'Manage Faqs',
            'breadcrumb' => 'Manage Faqs',
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $this->faqs->update($id, [
            'content' => $request->contents,
            'title' => $request->title,
        ]);
        $this->flash(AlertType::Success, 'FAQ Updated Successfully');

        return back();
    }

    public function delete(string $id): RedirectResponse
    {
        $this->faqs->delete($id);
        $this->flash(AlertType::Error, 'FAQ Deleted Successfully');

        return back();
    }
}
