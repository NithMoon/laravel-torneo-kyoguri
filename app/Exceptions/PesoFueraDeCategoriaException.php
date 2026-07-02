<?php

namespace App\Exceptions;

use Exception;

class PesoFueraDeCategoriaException extends Exception
{
    public function __construct(string $message = 'El peso está fuera del rango de la categoría.')
    {
        parent::__construct($message);
    }
}
