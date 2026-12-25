<?php

namespace App\Repositories\Contracts;

use App\Models\ClientJob;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends FindsBySlug<ClientJob>
 * @extends RepositoryInterface<ClientJob>
 */
interface ClientJobRepositoryInterface extends FindsBySlug, RepositoryInterface, TogglesStatus
{
    /**
     * Active jobs, without the general "Join our Team" entry. Expired jobs come last.
     *
     * @return Collection<int, ClientJob>
     */
    public function openings(): Collection;

    /** @return Collection<int, ClientJob> */
    public function exceptTitled(string $title): Collection;

    /**
     * The entry behind the "Join our Team" button.
     */
    public function joinTeam(): ?ClientJob;

    /** @return Collection<int, ClientJob> */
    public function inIndustry(int|string $industryId): Collection;

    public function existsInIndustry(int|string $industryId, bool $activeOnly = false): bool;

    public function setExpired(ClientJob $job, bool $expired): void;

    public function recordView(ClientJob $job): void;

    public function recordApplicant(ClientJob $job): void;

    /**
     * Set the applicant counter to the number of applications that exist.
     */
    public function recountApplicants(ClientJob $job): void;
}
