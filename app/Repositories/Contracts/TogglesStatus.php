<?php

namespace App\Repositories\Contracts;

use App\Enums\Status;

/**
 * Repositories whose records can be switched on and off in the admin area.
 */
interface TogglesStatus
{
    public function setStatus(int|string $id, Status $status): void;
}
