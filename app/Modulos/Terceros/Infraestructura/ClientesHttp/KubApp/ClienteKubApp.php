<?php

namespace App\Modulos\Terceros\Infraestructura\ClientesHttp\KubApp;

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
    public function buscarTerceros(string $nombre): array
    {
        // Limpiamos la URL base para asegurar formato correcto
        $url = rtrim($this->baseUrl, '/') . '/terceros/buscar';

        $response = Http::timeout($this->timeout)->get($url, [
            'nombre' => $nombre
        ]);

        if ($response->failed()) {
            throw new Exception("Error al comunicar con KubApp (Código HTTP: {$response->status()})");
        }

        return $response->json() ?? [];
    }

    /**
     * @throws Exception
     */
    public function buscarUsuarios(string $nombre): array
    {
        $url = rtrim($this->baseUrl, '/') . '/usuarios/buscar';

        $response = Http::timeout($this->timeout)->get($url, [
            'nombre' => $nombre
        ]);

        if ($response->failed()) {
            throw new Exception("Error al buscar usuarios en KubApp (Código HTTP: {$response->status()})");
        }

        return $response->json() ?? [];
    }

    /**
     * @throws Exception
     */
    public function buscarBeneficiarios(string $nombre): array
    {
        $url = rtrim($this->baseUrl, '/') . '/beneficiarios/buscar-nombre';

        $response = Http::timeout($this->timeout)->get($url, [
            'nombre' => $nombre
        ]);

        if ($response->failed()) {
            throw new Exception("Error al buscar beneficiarios en KubApp (Código HTTP: {$response->status()})");
        }

        return $response->json() ?? [];
    }

    /**
     * @throws Exception
     */
    public function buscarBeneficiarioPorCedula(string $cedula): array
    {
        $url = rtrim($this->baseUrl, '/') . '/beneficiarios/buscar/' . urlencode($cedula);

        $response = Http::timeout($this->timeout)->get($url);

        if ($response->failed()) {
            throw new Exception("Error al buscar beneficiario por cédula en KubApp (Código HTTP: {$response->status()})");
        }

        return $response->json() ?? [];
    }
}

