<?php

namespace App\Modulos\Clientes\Infraestructura\Repositorios;

use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;
use App\Modulos\Clientes\Infraestructura\Modelos\ClienteApi;
use Illuminate\Database\Eloquent\Collection;

class ClienteApiRepository implements ClienteApiRepositoryInterface
{
    public function crear(array $datos): ClienteApi
    {
        return ClienteApi::create($datos);
    }

    public function buscarPorIdentificador(string $identificador): ?ClienteApi
    {
        return ClienteApi::where('identificador', $identificador)->first();
    }

    public function obtenerTodos(): Collection
    {
        return ClienteApi::all();
    }

    public function actualizar(ClienteApi $cliente, array $datos): bool
    {
        return $cliente->update($datos);
    }

    public function eliminar(ClienteApi $cliente): bool
    {
        return $cliente->delete();
    }
}
