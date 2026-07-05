<?php

namespace App\Modulos\Autenticacion\Dominio\Excepciones;

use Exception;

class ClienteInactivoException extends Exception
{
    public function __construct()
    {
        parent::__construct("El cliente no se encuentra activo o autorizado para realizar peticiones.", 403);
    }
}
