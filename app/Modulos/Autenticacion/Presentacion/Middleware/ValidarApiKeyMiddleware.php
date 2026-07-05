<?php

namespace App\Modulos\Autenticacion\Presentacion\Middleware;

use App\Modulos\Autenticacion\Aplicacion\CasosUso\ValidarApiKey;
use App\Modulos\Autenticacion\Dominio\Excepciones\ApiKeyInvalidaException;
use App\Modulos\Autenticacion\Dominio\Excepciones\ClienteInactivoException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidarApiKeyMiddleware
{
    private ValidarApiKey $validarApiKey;

    public function __construct(ValidarApiKey $validarApiKey)
    {
        $this->validarApiKey = $validarApiKey;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $clientId = $request->header('X-Client-ID');
        $apiKey = $request->header('X-API-Key');

        if (!$clientId || !$apiKey) {
            return response()->json([
                'error' => [
                    'codigo' => 'AUTH_HEADERS_MISSING',
                    'mensaje' => 'Las cabeceras X-Client-ID y X-API-Key son obligatorias.',
                ]
            ], 401);
        }

        try {
            $cliente = $this->validarApiKey->ejecutar($clientId, $apiKey);
            
            // Adjuntar el cliente autenticado al request para su uso posterior
            $request->attributes->set('cliente_api', $cliente);
            
        } catch (ApiKeyInvalidaException $e) {
            return response()->json([
                'error' => [
                    'codigo' => 'UNAUTHORIZED',
                    'mensaje' => $e->getMessage(),
                ]
            ], 401);
        } catch (ClienteInactivoException $e) {
            return response()->json([
                'error' => [
                    'codigo' => 'FORBIDDEN',
                    'mensaje' => $e->getMessage(),
                ]
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'error' => [
                    'codigo' => 'INTERNAL_SERVER_ERROR',
                    'mensaje' => 'Ocurrió un error inesperado al validar la autenticación.',
                ]
            ], 500);
        }

        return $next($request);
    }
}
