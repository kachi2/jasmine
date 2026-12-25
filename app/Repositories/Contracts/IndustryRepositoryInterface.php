<?php

namespace App\Repositories\Contracts;

use App\Models\Industry;

/**
 * @extends FindsBySlug<Industry>
 * @extends RepositoryInterface<Industry>
 */
interface IndustryRepositoryInterface extends FindsBySlug, RepositoryInterface
{
    public function nameExists(string $name): bool;

    /**
     * Find an industry by a partial name, creating it when there is no match.
     */
    public function findLikeOrCreate(?string $name): Industry;
}
