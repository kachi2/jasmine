<?php

namespace App\Repositories\Concerns;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;

trait ManagesStatus
{
    public function setStatus(int|string $id, Status $status): void
    {
        $this->update($id, ['status' => $status->value]);
    }

    protected function activeQuery(): Builder
    {
        return $this->query()->where('status', Status::Active->value);
    }
}
