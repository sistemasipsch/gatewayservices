<?php

namespace App\Modulos\Clientes\Infraestructura\Modelos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermisoClienteApi extends Model
{
    protected $table = 'permisos_clientes_api';

    // Este modelo solo registra la fecha de creación, desactivamos updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'cliente_api_id',
        'endpoint',
        'metodo',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(ClienteApi::class, 'cliente_api_id');
    }
}
