<?php

namespace App\Modulos\Clientes\Dominio\Excepciones;

use Exception;

class ClienteYaExisteException extends Exception
{
    public function __construct(string $identificador)
    {
        parent::__construct("El cliente con el identificador '{$identificador}' ya está registrado.", 400);
    }
}
