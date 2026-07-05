<?php

namespace App\Modulos\Articulos\Aplicacion\CasosUso;

use App\Modulos\Articulos\Infraestructura\ClientesHttp\KubApp\ClienteKubApp;
use Illuminate\Support\Facades\Cache;

class BuscarArticulos
{
    private ClienteKubApp $clienteKubApp;

    public function __construct(ClienteKubApp $clienteKubApp)
    {
        $this->clienteKubApp = $clienteKubApp;
    }

    /**
     * Busca artículos aplicando caché para reducir peticiones al backend.
     *
     * @param string $termino
     * @return array
     * @throws \Exception
     */
    public function ejecutar(string $termino): array
    {
        $terminoNormalizado = strtolower(trim($termino));
        $cacheKey = 'articulos_buscar_' . md5($terminoNormalizado);

        return Cache::remember($cacheKey, 1800, function () use ($terminoNormalizado) {
            return $this->clienteKubApp->buscarArticulos($terminoNormalizado);
        });
    }
}
