<?php

namespace App\Repositories;

use App\Models\Testimonial;

/**
 * @extends EloquentRepository<Testimonial>
 */
class TestimonialRepository extends EloquentRepository
{
    protected function model(): string
    {
        return Testimonial::class;
    }
}
