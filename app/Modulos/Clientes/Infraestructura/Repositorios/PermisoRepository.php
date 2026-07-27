<?php

namespace App\Modulos\Clientes\Infraestructura\Repositorios;

use App\Modulos\Clientes\Dominio\Interfaces\PermisoRepositoryInterface;
use App\Modulos\Clientes\Infraestructura\Modelos\PermisoClienteApi;

class PermisoRepository implements PermisoRepositoryInterface
{
    public function otorgarPermiso(int $clienteId, string $endpoint, string $metodo): PermisoClienteApi
    {
        return PermisoClienteApi::firstOrCreate([
            'cliente_api_id' => $clienteId,
            'endpoint' => $endpoint,
            'metodo' => strtoupper($metodo)
        ]);
    }

    public function revocarPermiso(int $clienteId, string $endpoint, string $metodo): bool
    {
        $permiso = PermisoClienteApi::where('cliente_api_id', $clienteId)
            ->where('endpoint', $endpoint)
            ->where('metodo', strtoupper($metodo))
            ->first();

        if ($permiso) {
            return $permiso->delete();
        }

        return false;
    }

    public function obtenerPermisos(int $clienteId): \Illuminate\Database\Eloquent\Collection
    {
        return PermisoClienteApi::where('cliente_api_id', $clienteId)->get();
    }

    public function tienePermiso(int $clienteId, string $endpoint, string $metodo): bool
    {
        // En una arquitectura real con comodines (ej. /*), la validación de endpoints puede ser más compleja,
        // pero aquí validaremos el string exacto o un asterisco '*' que represente permiso total para ese método.
        return PermisoClienteApi::where('cliente_api_id', $clienteId)
            ->where(function ($query) use ($metodo) {
                $query->where('metodo', strtoupper($metodo))
                      ->orWhere('metodo', '*');
            })
            ->where(function ($query) use ($endpoint) {
                $query->where('endpoint', $endpoint)
                      ->orWhere('endpoint', '*');
            })
            ->exists();
    }
}
