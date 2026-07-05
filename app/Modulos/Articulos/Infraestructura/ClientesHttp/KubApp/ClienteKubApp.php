<?php

namespace App\Modulos\Articulos\Infraestructura\ClientesHttp\KubApp;

use Illuminate\Support\Facades\Http;
use Exception;

class ClienteKubApp
{
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('services.kubapp.url', env('KUBAPP_API_URL', 'http://190.145.135.122:8090/api/'));
        $this->timeout = (int) config('services.kubapp.timeout', env('KUBAPP_TIMEOUT', 10));
    }

    /**
     * @throws Exception
     */
    public function buscarArticulos(string $termino): array
    {
        $url = rtrim($this->baseUrl, '/') . '/articulos/buscar';

        $response = Http::timeout($this->timeout)->get($url, [
            'termino' => $termino
        ]);

        if ($response->failed()) {
            throw new Exception("Error al buscar artículos en KubApp (Código HTTP: {$response->status()})");
        }

        return $response->json() ?? [];
    }
}
