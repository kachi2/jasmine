<?php

namespace App\Repositories;

use App\Models\Faq;

/**
 * @extends EloquentRepository<Faq>
 */
class FaqRepository extends EloquentRepository
{
    protected function model(): string
    {
        return Faq::class;
    }
}
