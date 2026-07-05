<?php

namespace App\Modulos\Auditoria\Aplicacion\CasosUso;

use App\Modulos\Auditoria\Dominio\Interfaces\AuditoriaRepositoryInterface;
use App\Modulos\Auditoria\Infraestructura\Modelos\AuditoriaPeticion;

class RegistrarAuditoria
{
    private AuditoriaRepositoryInterface $repositorio;

    public function __construct(AuditoriaRepositoryInterface $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function ejecutar(array $datos): AuditoriaPeticion
    {
        return $this->repositorio->registrar($datos);
    }
}
