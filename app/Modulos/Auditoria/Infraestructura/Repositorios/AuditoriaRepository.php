<?php

namespace App\Modulos\Auditoria\Infraestructura\Repositorios;

use App\Modulos\Auditoria\Dominio\Interfaces\AuditoriaRepositoryInterface;
use App\Modulos\Auditoria\Infraestructura\Modelos\AuditoriaPeticion;

class AuditoriaRepository implements AuditoriaRepositoryInterface
{
    public function registrar(array $datos): AuditoriaPeticion
    {
        return AuditoriaPeticion::create($datos);
    }
}
