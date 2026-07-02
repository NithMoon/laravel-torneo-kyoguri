<?php

namespace App\Exceptions;

use Exception;

class CombateSinCompetidoresException extends Exception
{
    public function __construct(string $message = 'No se puede cerrar un combate sin dos competidores.')
    {
        parent::__construct($message);
    }
}
