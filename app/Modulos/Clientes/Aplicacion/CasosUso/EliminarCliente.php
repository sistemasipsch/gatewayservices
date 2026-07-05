<?php

namespace App\Modulos\Clientes\Aplicacion\CasosUso;

use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;

class EliminarCliente
{
    private ClienteApiRepositoryInterface $repositorio;

    public function __construct(ClienteApiRepositoryInterface $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws ClienteNoEncontradoException
     */
    public function ejecutar(string $identificador): bool
    {
        $cliente = $this->repositorio->buscarPorIdentificador($identificador);

        if (!$cliente) {
            throw new ClienteNoEncontradoException($identificador);
        }

        return $this->repositorio->eliminar($cliente);
    }
}
