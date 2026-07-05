<?php

namespace App\Modulos\Clientes\Dominio\Interfaces;

use App\Modulos\Clientes\Infraestructura\Modelos\ClienteApi;

use Illuminate\Database\Eloquent\Collection;

interface ClienteApiRepositoryInterface
{
    public function crear(array $datos): ClienteApi;
    public function buscarPorIdentificador(string $identificador): ?ClienteApi;
    public function obtenerTodos(): Collection;
    public function actualizar(ClienteApi $cliente, array $datos): bool;
    public function eliminar(ClienteApi $cliente): bool;
}
