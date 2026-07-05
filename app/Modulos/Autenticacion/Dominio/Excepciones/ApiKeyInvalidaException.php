<?php

namespace App\Modulos\Autenticacion\Dominio\Excepciones;

use Exception;

class ApiKeyInvalidaException extends Exception
{
    public function __construct()
    {
        parent::__construct("La API Key o el Client ID son inválidos.", 401);
    }
}
