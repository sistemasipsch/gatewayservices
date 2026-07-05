<?php

namespace App\Modulos\Auditoria\Infraestructura\Modelos;

use App\Modulos\Clientes\Infraestructura\Modelos\ClienteApi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditoriaPeticion extends Model
{
    protected $table = 'auditoria_peticiones';

    // Desactivamos updated_at ya que es un log de auditoría histórico
    const UPDATED_AT = null;

    protected $fillable = [
        'cliente_api_id',
        'metodo',
        'endpoint',
        'codigo_respuesta',
        'tiempo_respuesta_ms',
        'direccion_ip',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(ClienteApi::class, 'cliente_api_id');
    }
}
