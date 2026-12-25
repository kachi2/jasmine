<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Enums\Status;
use App\Repositories\Contracts\SliderRepositoryInterface;
use App\Repositories\Contracts\SubMenuRepositoryInterface;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function __construct(
        private SliderRepositoryInterface $sliders,
        private SubMenuRepositoryInterface $subMenus,
        private ImageService $images,
    ) {}

    public function index(): View
    {
        return view('admin.settings.sliders', [
            'sliders' => $this->sliders->latest(),
            'bheading' => 'Website Settings',
            'breadcrumb' => 'Website Settings',
        ]);
    }

    public function createSlider(): View
    {
        return view('admin.settings.create_sliders', [
            'services' => $this->subMenus->services(),
            'bheading' => 'Website Settings',
            'breadcrumb' => 'Website Settings',
        ]);
    }

    public function storeSlider(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => 'required|file',
            'content' => 'required',
            'title' => 'required',
            'link' => 'integer|required',
        ]);

        $this->sliders->create([
            'image' => $this->images->store($request->file('image')),
            'content' => $request->input('content'),
            'title' => $request->title,
            'status' => Status::Active->value,
            'links' => $this->serviceLink($request->link),
        ]);
        $this->flash(AlertType::Success, 'Slider Added Successfully');

        return back();
    }

    public function editSlider(string $id): View
    {
        return view('admin.settings.edit_sliders', [
            'slider' => $this->sliders->findOrFail($id),
            'services' => $this->subMenus->all(),
            'bheading' => 'Website Settings',
            'breadcrumb' => 'Website Settings',
        ]);
    }

    public function updateSlider(Request $request, string $id): RedirectResponse
    {
        $slider = $this->sliders->findOrFail($id);

        $this->sliders->update($slider->id, [
            'image' => $request->hasFile('image')
                ? $this->images->store($request->file('image'))
                : $slider->image,
            'content' => $request->input('content'),
            'title' => $request->title,
            'links' => $request->filled('link') ? $this->serviceLink($request->link) : $slider->links,
        ]);
        $this->flash(AlertType::Success, 'Slider Updated Successfully');

        return back();
    }

    public function deleteSlider(string $id): RedirectResponse
    {
        $this->sliders->delete($id);
        $this->flash(AlertType::Error, 'Slider Deleted Successfully');

        return back();
    }

    public function activateSlider(string $id): RedirectResponse
    {
        $this->sliders->setStatus($id, Status::Active);
        $this->flash(AlertType::Success, 'Slider Activated Successfully');

        return back();
    }

    public function deactivateSlider(string $id): RedirectResponse
    {
        $this->sliders->setStatus($id, Status::Inactive);
        $this->flash(AlertType::Error, 'Slider Deactivated Successfully');

        return back();
    }

    /**
     * The path of a service's page. It has no domain, so it works on any environment.
     */
    private function serviceLink(int|string $subMenuId): string
    {
        return 'pages/'.$this->subMenus->findOrFail($subMenuId)->slug;
    }
}
