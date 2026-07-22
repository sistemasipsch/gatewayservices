<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'estado' => true,
        'mensaje' => 'API Gateway activo',
        'documentacion' => '/api/documentation',
    ], 200);
});

Route::fallback(function () {
    return response()->json([
        'estado' => false,
        'mensaje' => 'Ruta no encontrada',
        'documentacion' => '/api/documentation',
    ], 404);
});

require __DIR__.'/gateway-api.php';
