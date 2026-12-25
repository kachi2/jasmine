<?php

use App\Models\AppliedJob;
use App\Models\ClientJob;
use App\Models\Industry;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

beforeEach(function () {
    // CVs live in the public folder, so use a temporary one.
    File::makeDirectory(temporaryPublicFolder().'/doc', recursive: true);
    app()->usePublicPath(temporaryPublicFolder());

    // The real database has this column, but no migration creates it.
    if (! Schema::hasColumn('users', 'is_verified')) {
        Schema::table('users', fn (Blueprint $table) => $table->integer('is_verified')->nullable());
    }
});

afterEach(function () {
    File::deleteDirectory(temporaryPublicFolder());
});

function temporaryPublicFolder(): string
{
    return sys_get_temp_dir().'/jasmine-test-'.getmypid();
}

function verifiedAdmin(): User
{
    $admin = User::factory()->createOne();
    $admin->forceFill(['is_verified' => 1])->save();

    return $admin;
}

function jobWithApplicants(array $cvs, array $attributes = []): ClientJob
{
    $job = ClientJob::query()->forceCreate([
        'title' => 'Career Fair', 'industries_id' => Industry::query()->forceCreate(['name' => 'Care'])->id, 'status' => 1,
        'applicants' => count($cvs), ...$attributes,
    ]);

    foreach ($cvs as $i => $cv) {
        File::put(public_path('doc/'.$cv), 'cv');
        AppliedJob::create(['client_jobs_id' => $job->id, 'name' => "Person $i", 'email' => "p$i@example.com", 'phone' => '1', 'cv' => $cv]);
    }

    return $job;
}

test('an admin can delete an applicant and their cv', function () {
    /** @var TestCase $this */
    $job = jobWithApplicants(['a.pdf', 'b.pdf']);
    $applicant = $job->jobsApplied()->where('cv', 'a.pdf')->first();

    $this->actingAs(verifiedAdmin())->delete(route('admin.ApplicantDelete', $applicant->id))
        ->assertRedirect()->assertSessionHas('alert', 'success');

    expect($job->jobsApplied()->pluck('cv')->all())->toBe(['b.pdf'])
        ->and((int) $job->fresh()->applicants)->toBe(1)
        ->and(File::exists(public_path('doc/a.pdf')))->toBeFalse()
        ->and(File::exists(public_path('doc/b.pdf')))->toBeTrue();
});

test('a cv that another applicant also uses is kept', function () {
    /** @var TestCase $this */
    $job = jobWithApplicants(['cv.pdf', 'cv.pdf']);

    $this->actingAs(verifiedAdmin())->delete(route('admin.ApplicantDelete', $job->jobsApplied()->first()->id));

    expect(File::exists(public_path('doc/cv.pdf')))->toBeTrue();
});

test('a job without applicants can be deleted', function () {
    /** @var TestCase $this */
    // The saved counter can be wrong, so only real applications count.
    $job = jobWithApplicants([], ['applicants' => 3]);

    $this->actingAs(verifiedAdmin())->delete(route('admin.JobsDelete', $job->id))
        ->assertRedirect()->assertSessionHas('alert', 'success');

    expect($job->fresh())->toBeNull();
});

test('a job with applicants cannot be deleted', function () {
    /** @var TestCase $this */
    $job = jobWithApplicants(['a.pdf'], ['applicants' => 0]);

    $this->actingAs(verifiedAdmin())->delete(route('admin.JobsDelete', $job->id))
        ->assertRedirect()->assertSessionHas('alert', 'error');

    expect($job->fresh())->not->toBeNull()
        ->and(AppliedJob::count())->toBe(1)
        ->and(File::exists(public_path('doc/a.pdf')))->toBeTrue();
});

test('the join our team entry cannot be deleted', function () {
    /** @var TestCase $this */
    $job = jobWithApplicants([], ['id' => ClientJob::JOIN_TEAM_ID]);

    $this->actingAs(verifiedAdmin())->delete(route('admin.JobsDelete', $job->id))
        ->assertSessionHas('alert', 'error');

    expect($job->fresh())->not->toBeNull();
});

test('visitors cannot delete jobs or applicants', function () {
    /** @var TestCase $this */
    $job = jobWithApplicants(['a.pdf']);

    $this->delete(route('admin.JobsDelete', $job->id))->assertRedirect(route('login'));
    $this->delete(route('admin.ApplicantDelete', $job->jobsApplied()->first()->id))->assertRedirect(route('login'));

    expect(ClientJob::count())->toBe(1)->and(AppliedJob::count())->toBe(1);
});

test('the admin pages show delete only where it is allowed', function () {
    /** @var TestCase $this */
    $job = jobWithApplicants(['a.pdf']);
    $empty = jobWithApplicants([], ['title' => 'Nanny']);

    $this->actingAs(verifiedAdmin())->get(route('admin.Jobs.index'))->assertOk()
        ->assertSee(route('admin.JobsDelete', $empty->id))
        ->assertDontSee(route('admin.JobsDelete', $job->id));
    $this->actingAs(verifiedAdmin())->get(route('admin.JobsApplied', $job->id))->assertOk()
        ->assertSee(route('admin.ApplicantDelete', $job->jobsApplied()->first()->id));
});
