<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\BlogRepositoryInterface;
use App\Repositories\Contracts\SliderRepositoryInterface;
use App\Repositories\Contracts\SubMenuRepositoryInterface;
use App\Repositories\TestimonialRepository;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private SliderRepositoryInterface $sliders,
        private BlogRepositoryInterface $blogs,
        private SubMenuRepositoryInterface $subMenus,
        private TestimonialRepository $testimonials,
    ) {}

    public function index(): View
    {
        return view('frontend.dashboard', [
            'sliders' => $this->sliders->active(),
            'blogs' => $this->blogs->published(3),
            'services' => $this->subMenus->services(),
            'about' => $this->subMenus->aboutPage(),
            'testimonials' => $this->testimonials->latest(),
        ]);
    }
}
