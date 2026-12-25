<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Enums\Status;
use App\Repositories\Contracts\AppliedJobRepositoryInterface;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use App\Repositories\Contracts\IndustryRepositoryInterface;
use App\Services\JobApplicationService;
use App\Services\JobService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobsController extends Controller
{
    public function __construct(
        private ClientJobRepositoryInterface $jobs,
        private IndustryRepositoryInterface $industries,
        private AppliedJobRepositoryInterface $applications,
        private JobService $jobService,
        private JobApplicationService $applicationService,
    ) {}

    public function index(): View
    {
        return view('admin.jobs.index', [
            'jobs' => $this->jobs->latest()->loadCount('jobsApplied'),
            'bheading' => 'Manage Jobs',
            'breadcrumb' => 'Post Jobs',
        ]);
    }

    public function jobsCreate(): View
    {
        return view('admin.jobs.create', [
            'industries' => $this->industries->all(),
            'bheading' => 'Manage Jobs',
            'breadcrumb' => 'Post Jobs',
        ]);
    }

    public function jobsStore(Request $request): RedirectResponse
    {
        $this->jobService->create($request->all());
        $this->flash(AlertType::Success, 'Job Posted successfully');

        return back();
    }

    public function jobsEdit(string $id): View
    {
        return view('admin.jobs.edit', [
            'job' => $this->jobs->findOrFail($id),
            'industries' => $this->industries->all(),
            'bheading' => 'Manage Jobs',
            'breadcrumb' => 'Edit Jobs',
        ]);
    }

    public function jobsUpdate(Request $request, string $id): RedirectResponse
    {
        $job = $this->jobs->findOrFail($id);

        try {
            $this->jobService->update($job->id, $request->all());
        } catch (Exception $e) {
            report($e);
            $this->flash(AlertType::Error, 'Request Failed, try again');

            return back()->withInput();
        }

        $this->flash(AlertType::Success, 'Job updated successfully');

        return back();
    }

    public function jobsDelete(string $id): RedirectResponse
    {
        $job = $this->jobs->findOrFail($id);

        if ($job->isJoinTeam()) {
            $this->flash(AlertType::Error, 'This entry is used by the "Join our Team" button and cannot be deleted');

            return back();
        }

        if ($job->jobsApplied()->exists()) {
            $this->flash(AlertType::Error, 'You cannot delete this job, Candidates already applied');

            return back();
        }

        $this->jobs->delete($job->id);
        $this->flash(AlertType::Success, 'Job deleted successfully');

        return back();
    }

    public function jobsActivate(string $id): RedirectResponse
    {
        $this->jobs->setStatus($id, Status::Active);
        $this->flash(AlertType::Error, 'Page Updated successfully');

        return back();
    }

    public function jobsDisable(string $id): RedirectResponse
    {
        $this->jobs->setStatus($id, Status::Inactive);
        $this->flash(AlertType::Error, 'Page Update successfully');

        return back();
    }

    public function jobsExpire(string $id): RedirectResponse
    {
        $job = $this->jobs->findOrFail($id);

        if ($job->isJoinTeam()) {
            $this->flash(AlertType::Error, 'This entry is used by the "Join our Team" button and cannot expire');

            return back();
        }

        $this->jobs->setExpired($job, true);
        $this->flash(AlertType::Success, 'Job marked as expired');

        return back();
    }

    public function jobsReopen(string $id): RedirectResponse
    {
        $this->jobs->setExpired($this->jobs->findOrFail($id), false);
        $this->flash(AlertType::Success, 'Job reopened for applications');

        return back();
    }

    public function jobsApplied(string $id): View
    {
        return view('admin.jobs.applicants', [
            'applicants' => $this->applications->forJob($id),
            'bheading' => 'Manage Jobs',
            'breadcrumb' => 'Applicants',
        ]);
    }

    public function applicantDelete(string $id): RedirectResponse
    {
        $this->applicationService->delete($this->applications->findOrFail($id));
        $this->flash(AlertType::Success, 'Applicant deleted successfully');

        return back();
    }
}
