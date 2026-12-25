<?php

use App\Exceptions\ApplicationRejectedException;
use App\Models\AppliedJob;
use App\Models\ClientJob;
use App\Models\Industry;
use App\Models\User;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use App\Services\JobApplicationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

beforeEach(function () {
    // The real database has this column, but no migration creates it.
    if (! Schema::hasColumn('users', 'is_verified')) {
        Schema::table('users', fn (Blueprint $table) => $table->integer('is_verified')->nullable());
    }
});

function jobsAdmin(): User
{
    $admin = User::factory()->createOne();
    $admin->forceFill(['is_verified' => 1])->save();

    return $admin;
}

function postedJob(array $attributes = []): ClientJob
{
    return ClientJob::query()->forceCreate([
        'title' => 'Nanny', 'status' => 1, 'job_details' => 'Details',
        'industries_id' => Industry::query()->forceCreate(['name' => 'Care'])->id, ...$attributes,
    ]);
}

test('an admin can expire and reopen a job', function () {
    /** @var TestCase $this */
    $job = postedJob();
    $this->actingAs(jobsAdmin());

    $this->patch(route('admin.JobsExpire', $job->id))->assertSessionHas('alert', 'success');
    expect($job->fresh()->isExpired())->toBeTrue();
    $this->get(route('admin.Jobs.index'))->assertOk()->assertSee(route('admin.JobsReopen', $job->id));

    $this->patch(route('admin.JobsReopen', $job->id))->assertSessionHas('alert', 'success');
    expect($job->fresh()->isExpired())->toBeFalse();
});

test('an expired job says so and has no application form', function () {
    /** @var TestCase $this */
    $open = postedJob();
    $expired = postedJob(['title' => 'Chef', 'expired_at' => now()]);
    $message = 'Employer no longer accepting applicants';

    $this->get(route('job-details', $expired->slug))->assertOk()->assertSee($message)->assertDontSee('Send application');
    $this->get(route('job-details', $open->slug))->assertOk()->assertDontSee($message)->assertSee('Send application')
        ->assertDontSee('Chef');
});

test('expired jobs are listed after open ones', function () {
    postedJob(['title' => 'Chef', 'expired_at' => now(), 'created_at' => now()->addDay()]);
    postedJob();

    expect(app(ClientJobRepositoryInterface::class)->openings()->pluck('title')->all())->toBe(['Nanny', 'Chef']);
});

test('applications for an expired job are refused', function () {
    $job = postedJob(['expired_at' => now()]);
    $applicant = ['name' => 'A', 'email' => 'a@example.com', 'phone' => '1'];

    expect(fn () => app(JobApplicationService::class)->submit($job, $applicant, UploadedFile::fake()->create('cv.pdf'), 's', 'i'))
        ->toThrow(ApplicationRejectedException::class, 'Employer no longer accepting applicants');
    expect(AppliedJob::query()->count())->toBe(0);
});

test('join our team cannot expire and visitors cannot expire jobs', function () {
    /** @var TestCase $this */
    $team = postedJob(['id' => ClientJob::JOIN_TEAM_ID]);

    $this->patch(route('admin.JobsExpire', $team->id))->assertRedirect(route('login'));
    $this->actingAs(jobsAdmin())->patch(route('admin.JobsExpire', $team->id))->assertSessionHas('alert', 'error');

    expect($team->fresh()->isExpired())->toBeFalse();
});
