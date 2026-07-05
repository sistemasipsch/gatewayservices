<?php

namespace App\Modulos\Autenticacion\Presentacion\Middleware;

use App\Modulos\Clientes\Dominio\Interfaces\PermisoRepositoryInterface;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidarPermisosMiddleware
{
    private PermisoRepositoryInterface $permisoRepositorio;

    public function __construct(PermisoRepositoryInterface $permisoRepositorio)
    {
        $this->permisoRepositorio = $permisoRepositorio;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cliente = $request->attributes->get('cliente_api');

        if (!$cliente) {
            return response()->json([
                'error' => [
                    'codigo' => 'UNAUTHORIZED',
                    'mensaje' => 'No se ha identificado el cliente.',
                ]
            ], 401);
        }

        // Se elimina la barra inicial del path si existe, para que coincida con el formato "api/..." guardado
        $endpoint = ltrim($request->path(), '/');
        $metodo = $request->method();

        if (!$this->permisoRepositorio->tienePermiso($cliente->id, $endpoint, $metodo)) {
            return response()->json([
                'error' => [
                    'codigo' => 'FORBIDDEN',
                    'mensaje' => "El cliente '{$cliente->identificador}' no tiene permisos para acceder a este recurso.",
                ]
            ], 403);
        }

        return $next($request);
    }
}
