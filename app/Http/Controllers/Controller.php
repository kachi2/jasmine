<?php

namespace App\Http\Controllers;

use App\Enums\AlertType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Session;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Flash the alert type and message that the views display.
     */
    protected function flash(AlertType $alert, string $message): void
    {
        Session::flash('alert', $alert->value);
        Session::flash('message', $message);
    }
}
