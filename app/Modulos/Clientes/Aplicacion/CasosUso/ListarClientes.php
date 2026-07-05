<?php

namespace App\Modulos\Clientes\Aplicacion\CasosUso;

use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ListarClientes
{
    private ClienteApiRepositoryInterface $repositorio;

    public function __construct(ClienteApiRepositoryInterface $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function ejecutar(): Collection
    {
        return $this->repositorio->obtenerTodos();
    }
}
