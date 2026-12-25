<?php

namespace App\Repositories;

use App\Models\AppliedJob;
use App\Repositories\Contracts\AppliedJobRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends EloquentRepository<AppliedJob>
 */
class AppliedJobRepository extends EloquentRepository implements AppliedJobRepositoryInterface
{
    protected function model(): string
    {
        return AppliedJob::class;
    }

    public function forJob(int|string $jobId): Collection
    {
        return $this->query()->where('client_jobs_id', $jobId)->get();
    }

    public function hasApplied(string $email, int $jobId): bool
    {
        return $this->query()->where(['email' => $email, 'client_jobs_id' => $jobId])->exists();
    }

    public function usesCv(string $fileName): bool
    {
        return $this->query()->where('cv', $fileName)->exists();
    }
}
