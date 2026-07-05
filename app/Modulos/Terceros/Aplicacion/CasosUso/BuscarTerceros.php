<?php

namespace App\Modulos\Terceros\Aplicacion\CasosUso;

use App\Modulos\Terceros\Infraestructura\ClientesHttp\KubApp\ClienteKubApp;
use Illuminate\Support\Facades\Cache;

class BuscarTerceros
{
    private ClienteKubApp $clienteKubApp;

    public function __construct(ClienteKubApp $clienteKubApp)
    {
        $this->clienteKubApp = $clienteKubApp;
    }

    /**
     * Busca terceros aplicando caché para reducir peticiones al backend.
     *
     * @param string $nombre
     * @return array
     * @throws \Exception
     */
    public function ejecutar(string $nombre): array
    {
        // Normalizamos el término de búsqueda para usarlo como clave de caché
        $terminoNormalizado = strtolower(trim($nombre));
        $cacheKey = 'terceros_buscar_' . md5($terminoNormalizado);

        // Cacheamos la respuesta por 30 minutos (1800 segundos) para no saturar producción
        return Cache::remember($cacheKey, 1800, function () use ($terminoNormalizado) {
            return $this->clienteKubApp->buscarTerceros($terminoNormalizado);
        });
    }
}