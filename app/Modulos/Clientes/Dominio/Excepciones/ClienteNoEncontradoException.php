<?php

namespace App\Modulos\Clientes\Dominio\Excepciones;

use Exception;

class ClienteNoEncontradoException extends Exception
{
    public function __construct(string $identificador)
    {
        parent::__construct("El cliente con el identificador '{$identificador}' no fue encontrado.", 404);
    }
}
