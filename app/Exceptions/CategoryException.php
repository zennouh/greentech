<?php

namespace App\Exceptions;

use Exception;

class CategoryException extends Exception
{
    protected $message = 'You Cannot delete This Category';
}
