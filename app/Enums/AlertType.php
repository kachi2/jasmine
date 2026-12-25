<?php

namespace App\Enums;

/**
 * Alert styles understood by the views: the admin area uses Success and Error,
 * the public site uses Success and Danger.
 */
enum AlertType: string
{
    case Success = 'success';
    case Error = 'error';
    case Danger = 'danger';
}
