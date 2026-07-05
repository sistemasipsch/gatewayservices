<?php

namespace App\Modulos\Configuracion\Infraestructura\Modelos;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = [
        'clave',
        'valor',
    ];
}
