<?php

namespace App\Modulos\Auditoria\Dominio\Interfaces;

use App\Modulos\Auditoria\Infraestructura\Modelos\AuditoriaPeticion;

interface AuditoriaRepositoryInterface
{
    public function registrar(array $datos): AuditoriaPeticion;
}
