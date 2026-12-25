<?php

namespace App\Exceptions;

use RuntimeException;

class MenuAlreadyAssignedException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('You cannot assign a page to this Menu, a page already exit, you can delete the page to reassign');
    }
}
