<?php

namespace App\Modulos\Auditoria\Presentacion\Middleware;

use App\Modulos\Auditoria\Aplicacion\CasosUso\RegistrarAuditoria;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditoriaMiddleware
{
    private RegistrarAuditoria $registrarAuditoria;

    public function __construct(RegistrarAuditoria $registrarAuditoria)
    {
        $this->registrarAuditoria = $registrarAuditoria;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /**
     * Handle tasks after the response has been sent to the browser.
     */
    public function terminate(Request $request, Response $response): void
    {
        $cliente = $request->attributes->get('cliente_api');

        // Solo registramos auditoría de las peticiones que hayan superado o intentado superar la autenticación.
        // Si no hay cliente, podría ser una petición fallida, pero aún así la podemos auditar si queremos.
        // En nuestro diseño, cliente_api_id es nullable, así que podemos guardarlo.

        $tiempoRespuestaMs = 0;
        if (defined('LARAVEL_START')) {
            $tiempoRespuestaMs = (int) round((microtime(true) - LARAVEL_START) * 1000);
        }

        try {
            $this->registrarAuditoria->ejecutar([
                'cliente_api_id' => $cliente ? $cliente->id : null,
                'metodo' => $request->method(),
                'endpoint' => $request->path(),
                'codigo_respuesta' => $response->getStatusCode(),
                'tiempo_respuesta_ms' => $tiempoRespuestaMs,
                'direccion_ip' => $request->ip() ?? '127.0.0.1',
            ]);
        } catch (\Exception $e) {
            // En caso de que falle la base de datos de auditoría, 
            // no afectamos la experiencia del usuario (ya que la respuesta ya se envió),
            // pero podríamos registrarlo en el logger del sistema (storage/logs).
            \Illuminate\Support\Facades\Log::error('Fallo al guardar registro de auditoría: ' . $e->getMessage());
        }
    }
}
