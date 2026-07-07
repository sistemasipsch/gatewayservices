<?php

namespace App\Modulos\Ingresos\Aplicacion\CasosUso;

use App\Modulos\Ingresos\Infraestructura\ClientesHttp\KubApp\ClienteKubApp;

class ConsultarDetalleIngreso
{
    private ClienteKubApp $clienteKubApp;

    public function __construct(ClienteKubApp $clienteKubApp)
    {
        $this->clienteKubApp = $clienteKubApp;
    }

    /**
     * Consulta el detalle de un ingreso.
     *
     * @param int $ingresoId
     * @return array
     * @throws \Exception
     */
    public function ejecutar(int $ingresoId): array
    {
        return $this->clienteKubApp->consultarDetalle($ingresoId);
    }
}
