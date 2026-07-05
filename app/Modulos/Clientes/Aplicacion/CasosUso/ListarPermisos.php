<?php

namespace App\Modulos\Clientes\Aplicacion\CasosUso;

use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;
use App\Modulos\Clientes\Dominio\Interfaces\PermisoRepositoryInterface;

class ListarPermisos
{
    private ClienteApiRepositoryInterface $clienteRepositorio;
    private PermisoRepositoryInterface $permisoRepositorio;

    public function __construct(ClienteApiRepositoryInterface $clienteRepositorio, PermisoRepositoryInterface $permisoRepositorio)
    {
        $this->clienteRepositorio = $clienteRepositorio;
        $this->permisoRepositorio = $permisoRepositorio;
    }

    /**
     * @throws ClienteNoEncontradoException
     */
    public function ejecutar(string $identificador): \Illuminate\Database\Eloquent\Collection
    {
        $cliente = $this->clienteRepositorio->buscarPorIdentificador($identificador);

        if (!$cliente) {
            throw new ClienteNoEncontradoException($identificador);
        }

        return $this->permisoRepositorio->obtenerPermisos($cliente->id);
    }
}
