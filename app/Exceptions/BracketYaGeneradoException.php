<?php

namespace App\Exceptions;

use Exception;

class BracketYaGeneradoException extends Exception
{
    public function __construct(string $message = 'El bracket ya fue generado.')
    {
        parent::__construct($message);
    }
}
