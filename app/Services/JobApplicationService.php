<?php

namespace App\Services;

use App\Enums\CvFileType;
use App\Enums\MailRecipient;
use App\Exceptions\ApplicationRejectedException;
use App\Mail\SendJobEmail;
use App\Models\AppliedJob;
use App\Models\ClientJob;
use App\Repositories\Contracts\AppliedJobRepositoryInterface;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class JobApplicationService
{
    public function __construct(
        private AppliedJobRepositoryInterface $applications,
        private ClientJobRepositoryInterface $jobs,
    ) {}

    /**
     * Save an application with its CV and notify the company.
     *
     * @param  array{name: string, email: string, phone: string}  $applicant
     *
     * @throws ApplicationRejectedException
     */
    public function submit(ClientJob $job, array $applicant, UploadedFile $cv, string $subject, string $jobInfo): void
    {
        if ($job->isExpired()) {
            throw ApplicationRejectedException::jobExpired();
        }

        if ($this->applications->hasApplied($applicant['email'], $job->id)) {
            throw ApplicationRejectedException::alreadyApplied();
        }

        if (! CvFileType::tryFrom(strtolower($cv->getClientOriginalExtension()))) {
            throw ApplicationRejectedException::unsupportedFile();
        }

        $fileName = $cv->getClientOriginalName();
        $cv->move('doc', $fileName);

        $data = [
            ...$applicant,
            'cv' => $fileName,
            'client_jobs_id' => $job->id,
            'job_info' => $jobInfo,
        ];

        $this->applications->create($data);
        $this->jobs->recordApplicant($job);

        Mail::to(MailRecipient::Applications->value)->send(new SendJobEmail([
            ...$data,
            'subject' => $subject,
            'message' => 'Dear Admin, You have received a new job application for '.$job->title.' Please check the admin dashboard for more details',
        ]));
    }

    /**
     * Delete one application and its CV.
     */
    public function delete(AppliedJob $application): void
    {
        DB::transaction(function () use ($application) {
            $this->applications->delete($application->id);

            if ($application->clientJob) {
                $this->jobs->recountApplicants($application->clientJob);
            }
        });

        $this->deleteUnusedCv($application->cv);
    }

    /**
     * Delete a CV, unless another application still uses it.
     */
    private function deleteUnusedCv(?string $fileName): void
    {
        if ($fileName && ! $this->applications->usesCv($fileName)) {
            File::delete(public_path('doc/'.basename($fileName)));
        }
    }
}
