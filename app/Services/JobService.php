<?php

namespace App\Services;

use App\Enums\Status;
use App\Models\ClientJob;
use App\Repositories\Contracts\ClientJobRepositoryInterface;
use App\Repositories\Contracts\IndustryRepositoryInterface;

class JobService
{
    /**
     * Job form fields and the columns they are saved to.
     */
    private const FIELDS = [
        'title' => 'title',
        'contents' => 'job_details',
        'company' => 'company',
        'location' => 'location',
        'daterangepicker' => 'deadline',
        'salary_range' => 'salary_range',
        'job_type' => 'job_type',
    ];

    public function __construct(
        private ClientJobRepositoryInterface $jobs,
        private IndustryRepositoryInterface $industries,
    ) {}

    public function create(array $input): ClientJob
    {
        return $this->jobs->create($this->attributes($input));
    }

    public function update(int|string $id, array $input): ClientJob
    {
        return $this->jobs->update($id, $this->attributes($input));
    }

    /**
     * Map the job form onto ClientJob attributes, leaving out empty fields.
     */
    private function attributes(array $input): array
    {
        $attributes = [
            'status' => Status::Active->value,
            'industries_id' => $this->industries->findLikeOrCreate($input['industry_id'] ?? null)->id,
        ];

        foreach (self::FIELDS as $field => $column) {
            if (! empty($input[$field])) {
                $attributes[$column] = $input[$field];
            }
        }

        return $attributes;
    }
}
