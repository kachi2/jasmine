<?php

namespace App\Http\Controllers;

use App\Models\AdminActivity;
use App\Repositories\Contracts\AppliedJobRepositoryInterface;
use App\Repositories\Contracts\BlogRepositoryInterface;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private AppliedJobRepositoryInterface $applications,
        private BlogRepositoryInterface $blogs,
        private ClientJobRepositoryInterface $jobs,
    ) {}

    public function index(): View
    {
        return view('admin.index', [
            'applicants' => $this->applications->latest(6),
            'applicant' => $this->applications->latest(),
            'blogs' => $this->blogs->all(),
            'jobs' => $this->jobs->all(),
            'logins' => AdminActivity::latest()->take(5)->get(),
            'bheading' => 'Index',
            'breadcrumb' => 'Index',
        ]);
    }
}
