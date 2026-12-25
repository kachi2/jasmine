<?php

namespace App\Repositories\Contracts;

use App\Models\AppliedJob;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends RepositoryInterface<AppliedJob>
 */
interface AppliedJobRepositoryInterface extends RepositoryInterface
{
    /** @return Collection<int, AppliedJob> */
    public function forJob(int|string $jobId): Collection;

    public function hasApplied(string $email, int $jobId): bool;
}
