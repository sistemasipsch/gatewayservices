<?php

namespace App\Modulos\Terceros\Aplicacion\CasosUso;

use App\Modulos\Terceros\Infraestructura\ClientesHttp\KubApp\ClienteKubApp;
use Illuminate\Support\Facades\Cache;

class BuscarBeneficiarioPorCedula
{
    private ClienteKubApp $clienteKubApp;

    public function __construct(ClienteKubApp $clienteKubApp)
    {
        $this->clienteKubApp = $clienteKubApp;
    }

    /**
     * Busca un beneficiario/paciente por cédula aplicando caché.
     *
     * @param string $cedula
     * @return array
     * @throws \Exception
     */
    public function ejecutar(string $cedula): array
    {
        $cedulaNormalizada = trim($cedula);
        $cacheKey = 'beneficiario_cedula_' . md5($cedulaNormalizada);

        return Cache::remember($cacheKey, 1800, function () use ($cedulaNormalizada) {
            return $this->clienteKubApp->buscarBeneficiarioPorCedula($cedulaNormalizada);
        });
    }
}
