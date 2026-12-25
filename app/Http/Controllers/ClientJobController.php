<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use App\Enums\MailRecipient;
use App\Enums\MenuSlug;
use App\Exceptions\ApplicationRejectedException;
use App\Mail\RequestServiceMail;
use App\Models\ClientJob;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Services\JobApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ClientJobController extends Controller
{
    public function __construct(
        private ClientJobRepositoryInterface $jobs,
        private MenuRepositoryInterface $menus,
        private JobApplicationService $applications,
    ) {}

    public function details(string $slug): View
    {
        $job = $this->jobs->findBySlugOrFail($slug);
        $this->jobs->recordView($job);

        return view('frontend.jobs_details', [
            'job' => $job,
            'jobs' => $this->jobs->openings()->except($job->id)->reject->isExpired(),
            'breadcrums' => $this->menus->findBySlug(MenuSlug::Jobs),
        ]);
    }

    public function joinOurTeam(string $slug): View
    {
        $job = $this->jobs->findBySlugOrFail($slug);
        $this->jobs->recordView($job);

        return view('frontend.join', [
            'job' => $job,
            'breadcrums' => $this->menus->findBySlug(MenuSlug::Jobs),
        ]);
    }

    public function applyJob(Request $request, string $slug): RedirectResponse
    {
        $job = $this->jobs->findBySlugOrFail($slug);

        return $this->submitApplication(
            $request,
            $job,
            subject: 'Job Application For '.$job->title,
            jobInfo: 'Candidate applied for '.$job->title,
        );
    }

    public function joinTeam(Request $request, string $slug): RedirectResponse
    {
        $job = $this->jobs->findBySlugOrFail($slug);

        return $this->submitApplication(
            $request,
            $job,
            subject: $job->title.' Application',
            jobInfo: 'Applied for '.$request->job_type,
        );
    }

    public function requestService(Request $request): RedirectResponse
    {
        if (! $request->key || empty($request->services)) {
            return $this->reject('Please Select Services');
        }

        if (! captcha_check((string) $request->captcha)) {
            return $this->reject('Captcha does not match, try again');
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'services' => $request->services,
            'message' => $request->message,
        ];

        Mail::to(MailRecipient::Enquiries->value)->send(new RequestServiceMail($data));
        $this->flash(AlertType::Success, 'Request Sent successfully');

        return back();
    }

    private function submitApplication(Request $request, ClientJob $job, string $subject, string $jobInfo): RedirectResponse
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'image' => 'required|file',
        ]);

        if (! captcha_check((string) $request->captcha)) {
            return $this->reject('Captcha does not match, try again');
        }

        try {
            $this->applications->submit(
                $job,
                $request->only(['name', 'email', 'phone']),
                $request->file('image'),
                $subject,
                $jobInfo,
            );
        } catch (ApplicationRejectedException $e) {
            return $this->reject($e->getMessage());
        }

        $this->flash(AlertType::Success, 'Application completed successfully');

        return back();
    }

    private function reject(string $message): RedirectResponse
    {
        $this->flash(AlertType::Danger, $message);

        return back()->withInput();
    }
}
