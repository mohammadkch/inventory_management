<?php

namespace App\Exceptions;

use DomainException;

class InsufficientStockException extends DomainException
{
    public function __construct()
    {
        parent::__construct('Insufficient stock.');
    }
}
