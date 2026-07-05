<?php

namespace App\Modulos\Articulos\Presentacion\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Articulos\Aplicacion\CasosUso\BuscarArticulos;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Exception;

class ArticulosController extends Controller
{
    private BuscarArticulos $buscarArticulos;

    public function __construct(BuscarArticulos $buscarArticulos)
    {
        $this->buscarArticulos = $buscarArticulos;
    }

    #[OA\Get(
        path: "/articulos/buscar",
        summary: "Buscar artículos de inventario en KubApp",
        description: "Obtiene una lista de artículos (ej. computador, mesa, silla) utilizando su nombre, código de activo o IMC. Se implementa caché interno.",
        security: [["ApiKeyAuth" => []], ["ClientIdAuth" => []]],
        tags: ["Articulos"],
        parameters: [
            new OA\Parameter(
                name: "termino",
                in: "query",
                required: true,
                description: "Término de búsqueda (puede ser código del activo, IMC o nombre del artículo).",
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Búsqueda exitosa.",
                content: new OA\JsonContent(type: "array", items: new OA\Items(type: "object", additionalProperties: true))
            ),
            new OA\Response(response: 400, description: "Parámetros inválidos."),
            new OA\Response(response: 401, description: "Autenticación fallida."),
            new OA\Response(response: 500, description: "Error interno.")
        ]
    )]
    public function buscar(Request $request): JsonResponse
    {
        $termino = $request->query('termino');

        if (empty($termino)) {
            return response()->json([
                'error' => [
                    'codigo' => 'BAD_REQUEST',
                    'mensaje' => 'El parámetro de búsqueda "termino" es obligatorio.'
                ]
            ], 400);
        }

        try {
            $resultados = $this->buscarArticulos->ejecutar($termino);
            return response()->json($resultados, 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => [
                    'codigo' => 'INTEGRATION_ERROR',
                    'mensaje' => 'No fue posible completar la búsqueda en el sistema externo en este momento.'
                ]
            ], 500);
        }
    }
}
