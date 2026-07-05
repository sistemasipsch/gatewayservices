<?php

namespace App\Modulos\Gateway\Presentacion\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class SaludController extends Controller
{
    #[OA\Get(
        path: "/salud",
        summary: "Obtener estado de salud del Gateway",
        description: "Retorna el estado operativo del API Gateway.",
        tags: ["Salud"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Gateway operativo",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "estado", type: "boolean", example: true),
                        new OA\Property(property: "mensaje", type: "string", example: "Gateway operativo")
                    ]
                )
            )
        ]
    )]
    public function obtenerEstado(): JsonResponse
    {
        return response()->json([
            'estado' => true,
            'mensaje' => 'Gateway operativo'
        ]);
    }
}
