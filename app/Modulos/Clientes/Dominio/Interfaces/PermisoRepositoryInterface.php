<?php

namespace App\Modulos\Clientes\Dominio\Interfaces;

use App\Modulos\Clientes\Infraestructura\Modelos\PermisoClienteApi;

interface PermisoRepositoryInterface
{
    public function otorgarPermiso(int $clienteId, string $endpoint, string $metodo): PermisoClienteApi;
    public function revocarPermiso(int $clienteId, string $endpoint, string $metodo): bool;
    public function obtenerPermisos(int $clienteId): \Illuminate\Database\Eloquent\Collection;
    public function tienePermiso(int $clienteId, string $endpoint, string $metodo): bool;
}
