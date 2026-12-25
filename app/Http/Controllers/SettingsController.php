<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Repositories\Contracts\SettingRepositoryInterface;
use App\Repositories\TestimonialRepository;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const HEADINGS = [
        'bheading' => 'Website Settings',
        'breadcrumb' => 'Website Settings',
    ];

    public function __construct(
        private SettingRepositoryInterface $settings,
        private TestimonialRepository $testimonials,
        private ImageService $images,
    ) {}

    public function index(): View
    {
        return view('admin.settings.index', self::HEADINGS);
    }

    public function testimonials(): View
    {
        return view('admin.settings.testimonials', [
            'testimony' => $this->testimonials->latest(),
            ...self::HEADINGS,
        ]);
    }

    public function socials(): View
    {
        return view('admin.settings.socials', self::HEADINGS);
    }

    public function abouts(): View
    {
        return view('admin.settings.abouts');
    }

    public function createTestimonial(): View
    {
        return view('admin.settings.add_testimony', self::HEADINGS);
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $this->testimonials->create($request->validate([
            'name' => 'required',
            'content' => 'required',
        ]));
        $this->flash(AlertType::Success, 'Testimonial Added Successfully');

        return back();
    }

    public function editTestimonial(string $id): View
    {
        return view('admin.settings.edit_testimony', [
            'testimonial' => $this->testimonials->findOrFail($id),
            ...self::HEADINGS,
        ]);
    }

    public function updateTestimonial(Request $request, string $id): RedirectResponse
    {
        $this->testimonials->update($id, [
            'name' => $request->name,
            'content' => $request->input('content'),
        ]);
        $this->flash(AlertType::Success, 'Testimonial updated Successfully');

        return back();
    }

    public function deleteTestimonial(string $id): RedirectResponse
    {
        $this->testimonials->delete($id);
        $this->flash(AlertType::Error, 'Testimonial deleted Successfully');

        return back();
    }

    public function updateSocials(Request $request): RedirectResponse
    {
        $this->settings->save([
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'instagram' => $request->instagram,
            'linkedIn' => $request->linkedIn,
        ]);
        $this->flash(AlertType::Success, 'Settings updated Successfully');

        return back();
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = [
            'site_name' => $request->site_name,
            'site_phone' => $request->site_phone,
            'site_email' => $request->site_email,
            'address' => $request->address,
            'opening_hours' => $request->opening_hours,
            'about' => $request->about_us,
        ];

        if ($request->hasFile('image')) {
            $data['logo'] = $this->images->storeLogo($request->file('image'));
        }

        $this->settings->save($data);
        $this->flash(AlertType::Success, 'Settings updated Successfully');

        return back();
    }

    public function userAccount(Request $request): View
    {
        return view('admin.settings.account', [
            'user' => $request->user(),
            ...self::HEADINGS,
        ]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $data = array_filter($request->only(['name', 'email', 'phone']));

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $request->user()->update($data);
        $this->flash(AlertType::Success, 'Details Updated Successfully');

        return back();
    }
}
