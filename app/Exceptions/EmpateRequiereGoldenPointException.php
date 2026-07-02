<?php

namespace App\Exceptions;

use Exception;

class EmpateRequiereGoldenPointException extends Exception
{
    public function __construct(string $message = 'El empate requiere un motivo de punto de oro o superioridad.')
    {
        parent::__construct($message);
    }
}
