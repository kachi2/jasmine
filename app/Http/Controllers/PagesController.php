<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Enums\MailRecipient;
use App\Enums\MenuSlug;
use App\Mail\ContactUs;
use App\Models\Menu;
use App\Repositories\Contracts\BlogRepositoryInterface;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use App\Repositories\Contracts\IndustryRepositoryInterface;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\Contracts\PageRepositoryInterface;
use App\Repositories\Contracts\SubMenuRepositoryInterface;
use App\Repositories\FaqRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PagesController extends Controller
{
    public function __construct(
        private MenuRepositoryInterface $menus,
        private SubMenuRepositoryInterface $subMenus,
        private PageRepositoryInterface $managedPages,
        private BlogRepositoryInterface $blogs,
        private ClientJobRepositoryInterface $jobs,
        private IndustryRepositoryInterface $industries,
        private FaqRepository $faqs,
    ) {}

    public function pages(string $slug): View|RedirectResponse
    {
        $menu = $this->menus->findBySlugOrFail($slug);

        return match (MenuSlug::tryFrom((string) $menu->slug)) {
            MenuSlug::Blog => view('frontend.blogs', [
                'blogs' => $this->blogs->published(),
                'breadcrums' => $menu,
            ]),
            MenuSlug::Jobs => view('frontend.jobs', [
                'jobs' => $this->jobs->openings(),
                'team' => $this->jobs->joinTeam(),
                'breadcrums' => $menu,
                'industries' => $this->industries->all(),
            ]),
            MenuSlug::Faq => view('frontend.faq', [
                'faqs' => $this->faqs->latest(),
                'breadcrums' => $menu,
            ]),
            MenuSlug::Contact => view('frontend.contact', [
                'key' => Str::random(14),
                'breadcrums' => $menu,
            ]),
            MenuSlug::Quote => view('frontend.quotation', [
                'services' => $this->subMenus->services(),
                'breadcrums' => $menu,
                'key' => Str::random(14),
            ]),
            default => $this->menuPage($menu),
        };
    }

    public function subPages(string $slug): View|RedirectResponse
    {
        $subMenu = $this->subMenus->findBySlugOrFail($slug);
        $page = $this->managedPages->forSubMenu($subMenu->id);

        if (! $page) {
            return back();
        }

        return view('frontend.subpages', [
            'pages' => $page,
            'breadcrums' => $subMenu,
            'services' => $this->subMenus->services()->except($subMenu->id),
        ]);
    }

    public function blogDetails(string $slug): View
    {
        $blog = $this->blogs->findBySlugOrFail($slug);

        return view('frontend.blog_details', [
            'breadcrums' => $this->menus->findBySlug(MenuSlug::Blog),
            'blog' => $blog,
            'recent' => $this->blogs->published(6)->except($blog->id),
        ]);
    }

    public function jobCategory(string $slug): View|RedirectResponse
    {
        $industryId = $this->industries->findBySlugOrFail($slug)->id;

        if (! $this->jobs->existsInIndustry($industryId, activeOnly: true)) {
            return back();
        }

        return view('frontend.jobs', [
            'jobs' => $this->jobs->inIndustry($industryId),
            'team' => $this->jobs->joinTeam(),
            'industries' => $this->industries->all(),
        ]);
    }

    public function contactEmails(Request $request): RedirectResponse
    {
        if (! $request->key) {
            return back();
        }

        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'message' => 'required',
            'captcha' => 'required',
        ]);

        if (! captcha_check($request->captcha)) {
            $this->flash(AlertType::Danger, 'Captcha does not match, try again');

            return back()->withInput();
        }

        Mail::to(MailRecipient::Enquiries->value)->send(new ContactUs($request->only(['name', 'phone', 'email', 'message'])));
        $this->flash(AlertType::Success, 'Request sent Successfully');

        return back();
    }

    /**
     * Show the sub menus of a menu, or its own page when it has none.
     */
    private function menuPage(Menu $menu): View|RedirectResponse
    {
        if ($menu->has_child) {
            return view('frontend.pages', [
                'pages' => $this->subMenus->activeForMenu($menu->id),
                'breadcrums' => $menu,
            ]);
        }

        $page = $this->managedPages->forMenu($menu->id);

        if (! $page) {
            return back();
        }

        return view('frontend.subpages', [
            'pages' => $page,
            'breadcrums' => $menu,
            'services' => $this->subMenus->services(),
        ]);
    }
}
