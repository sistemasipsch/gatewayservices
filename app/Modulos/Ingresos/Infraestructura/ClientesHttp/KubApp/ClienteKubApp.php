<?php

namespace App\Modulos\Ingresos\Infraestructura\ClientesHttp\KubApp;

use Illuminate\Support\Facades\Http;
use Exception;

class ClienteKubApp
{
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('services.kubapp.url', env('KUBAPP_API_URL', 'http://localhost/api/'));
        $this->timeout = (int) config('services.kubapp.timeout', env('KUBAPP_TIMEOUT', 10));
    }

    /**
     * @throws Exception
     */
    public function consultarDetalle(int $ingresoId): array
    {
        $url = rtrim($this->baseUrl, '/') . "/ingresos/{$ingresoId}/detalles";

        $response = Http::timeout($this->timeout)->get($url);

        if ($response->failed()) {
            throw new Exception("Error al consultar detalles de ingreso en KubApp (Código HTTP: {$response->status()})");
        }

        return $response->json() ?? [];
    }
}
