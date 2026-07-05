<?php

namespace App\Modulos\Terceros\Presentacion\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Terceros\Aplicacion\CasosUso\BuscarTerceros;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Exception;

class TercerosController extends Controller
{
    private BuscarTerceros $buscarTerceros;

    public function __construct(BuscarTerceros $buscarTerceros)
    {
        $this->buscarTerceros = $buscarTerceros;
    }

    #[OA\Get(
        path: "/terceros/buscar",
        summary: "Buscar terceros (usuarios/personas) en KubApp",
        description: "Obtiene una lista de terceros desde KubApp utilizando su nombre. Esta ruta implementa caché interno para optimizar el rendimiento y reducir la carga en el servidor de producción.",
        security: [["ApiKeyAuth" => []], ["ClientIdAuth" => []]],
        tags: ["Terceros"],
        parameters: [
            new OA\Parameter(
                name: "nombre",
                in: "query",
                required: true,
                description: "Nombre o término de búsqueda de la persona o tercero.",
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Búsqueda exitosa. Retorna la lista de terceros (puede ser un arreglo vacío si no hay coincidencias).",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(
                        type: "object",
                        additionalProperties: true
                    )
                )
            ),
            new OA\Response(
                response: 400,
                description: "Parámetros inválidos (ej. falta el parámetro 'nombre')."
            ),
            new OA\Response(
                response: 401,
                description: "Autenticación fallida o credenciales inválidas."
            ),
            new OA\Response(
                response: 500,
                description: "Error interno o error de comunicación con KubApp."
            )
        ]
    )]
    public function buscar(Request $request): JsonResponse
    {
        $nombre = $request->query('nombre');

        if (empty($nombre)) {
            return response()->json([
                'error' => [
                    'codigo' => 'BAD_REQUEST',
                    'mensaje' => 'El parámetro de búsqueda "nombre" es obligatorio.'
                ]
            ], 400);
        }

        try {
            $resultados = $this->buscarTerceros->ejecutar($nombre);
            return response()->json($resultados, 200);
        } catch (Exception $e) {
            // El loggear el error interno es ideal, pero por ahora retornamos error estandar
            return response()->json([
                'error' => [
                    'codigo' => 'INTEGRATION_ERROR',
                    'mensaje' => 'No fue posible completar la búsqueda en el sistema externo en este momento.'
                ]
            ], 500);
        }
    }
}
