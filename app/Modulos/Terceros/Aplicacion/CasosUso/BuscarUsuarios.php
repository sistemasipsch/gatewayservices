<?php

namespace App\Modulos\Terceros\Aplicacion\CasosUso;

use App\Modulos\Terceros\Infraestructura\ClientesHttp\KubApp\ClienteKubApp;
use Illuminate\Support\Facades\Cache;

class BuscarUsuarios
{
    private ClienteKubApp $clienteKubApp;

    public function __construct(ClienteKubApp $clienteKubApp)
    {
        $this->clienteKubApp = $clienteKubApp;
    }

    /**
     * Busca usuarios (con acceso a plataforma) aplicando caché.
     *
     * @param string $nombre
     * @return array
     * @throws \Exception
     */
    public function ejecutar(string $nombre): array
    {
        $terminoNormalizado = strtolower(trim($nombre));
        $cacheKey = 'usuarios_buscar_' . md5($terminoNormalizado);

        return Cache::remember($cacheKey, 1800, function () use ($terminoNormalizado) {
            return $this->clienteKubApp->buscarUsuarios($terminoNormalizado);
        });
    }
}
