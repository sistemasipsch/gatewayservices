<?php

namespace App\Modulos\Clientes\Infraestructura\Modelos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClienteApi extends Model
{
    protected $table = 'clientes_api';

    protected $fillable = [
        'nombre',
        'identificador',
        'api_key_hash',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function permisos(): HasMany
    {
        return $this->hasMany(PermisoClienteApi::class, 'cliente_api_id');
    }
}
