<?php

namespace App\Exceptions;

use Exception;

class PagoInstitcionPendienteException extends Exception
{
    public function __construct(string $message = 'La institución aún no tiene el pago verificado.')
    {
        parent::__construct($message);
    }
}
