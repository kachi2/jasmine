<?php

namespace App\Repositories;

use App\Models\ClientJob;
use App\Repositories\Concerns\ManagesStatus;
use App\Repositories\Concerns\QueriesBySlug;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends EloquentRepository<ClientJob>
 */
class ClientJobRepository extends EloquentRepository implements ClientJobRepositoryInterface
{
    use ManagesStatus, QueriesBySlug;

    protected function model(): string
    {
        return ClientJob::class;
    }

    public function openings(): Collection
    {
        return $this->activeQuery()->whereKeyNot(ClientJob::JOIN_TEAM_ID)->latest()->get()
            ->sortBy(fn (ClientJob $job) => $job->isExpired())
            ->values();
    }

    public function exceptTitled(string $title): Collection
    {
        return $this->query()->where('title', '!=', $title)->get();
    }

    public function joinTeam(): ?ClientJob
    {
        return $this->find(ClientJob::JOIN_TEAM_ID);
    }

    public function inIndustry(int|string $industryId): Collection
    {
        return $this->query()->where('industries_id', $industryId)->get();
    }

    public function existsInIndustry(int|string $industryId, bool $activeOnly = false): bool
    {
        return ($activeOnly ? $this->activeQuery() : $this->query())
            ->where('industries_id', $industryId)
            ->exists();
    }

    public function setExpired(ClientJob $job, bool $expired): void
    {
        $job->update(['expired_at' => $expired ? now() : null]);
    }

    public function recordView(ClientJob $job): void
    {
        $job->update(['views' => $job->views + 1]);
    }

    public function recordApplicant(ClientJob $job): void
    {
        $job->update(['applicants' => $job->applicants + 1]);
    }

    public function recountApplicants(ClientJob $job): void
    {
        $job->update(['applicants' => $job->jobsApplied()->count()]);
    }
}
