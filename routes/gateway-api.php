<?php

use App\Modulos\Gateway\Presentacion\Controllers\SaludController;
use App\Modulos\Terceros\Presentacion\Controllers\TercerosController;
use App\Modulos\Terceros\Presentacion\Controllers\UsuariosController;
use App\Modulos\Terceros\Presentacion\Controllers\BeneficiariosController;
use App\Modulos\Articulos\Presentacion\Controllers\ArticulosController;
use App\Modulos\Ingresos\Presentacion\Controllers\IngresosController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auditoria'])->group(function () {
    Route::get('/salud', [SaludController::class, 'obtenerEstado']);

    Route::middleware(['auth.apikey', 'auth.permisos'])->group(function () {
        Route::get('/terceros/buscar', [TercerosController::class, 'buscar']);
        Route::get('/usuarios/buscar', [UsuariosController::class, 'buscar']);
        Route::get('/beneficiarios/buscar-nombre', [BeneficiariosController::class, 'buscar']);
        Route::get('/beneficiarios/buscar/{cedula}', [BeneficiariosController::class, 'buscarPorCedula']);
        Route::get('/articulos/buscar', [ArticulosController::class, 'buscar']);


        Route::get('/ingresos/{ingreso}/detalles', [IngresosController::class, 'consultarDetalle']);
    });
});
