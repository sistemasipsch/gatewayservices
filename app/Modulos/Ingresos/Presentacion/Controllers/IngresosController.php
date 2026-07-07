<?php

namespace App\Modulos\Ingresos\Presentacion\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Ingresos\Aplicacion\CasosUso\ConsultarDetalleIngreso;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Exception;
use Illuminate\Support\Facades\Log;

class IngresosController extends Controller
{
    private ConsultarDetalleIngreso $consultarDetalleIngreso;

    public function __construct(ConsultarDetalleIngreso $consultarDetalleIngreso)
    {
        $this->consultarDetalleIngreso = $consultarDetalleIngreso;
    }

    #[OA\Get(
        path: "/ingresos/{ingreso}/detalles",
        summary: "Consultar detalle de un ingreso en KubApp",
        description: "Obtiene los detalles de un ingreso desde el servicio externo utilizando su ID.",
        security: [["ApiKeyAuth" => []], ["ClientIdAuth" => []]],
        tags: ["Ingresos"],
        parameters: [
            new OA\Parameter(
                name: "ingreso",
                in: "path",
                required: true,
                description: "ID entero del ingreso.",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Consulta exitosa.",
                content: new OA\JsonContent(type: "object", additionalProperties: true)
            ),
            new OA\Response(response: 400, description: "Parámetros inválidos."),
            new OA\Response(response: 401, description: "Autenticación fallida."),
            new OA\Response(response: 500, description: "Error interno o del servicio externo.")
        ]
    )]
    public function consultarDetalle(int $ingreso): JsonResponse
    {
        if ($ingreso <= 0) {
            return response()->json([
                'estado' => false,
                'mensaje' => 'El identificador del ingreso proporcionado es inválido.',
                'codigo' => 400
            ], 400);
        }

        try {
            $resultados = $this->consultarDetalleIngreso->ejecutar($ingreso);
            return response()->json($resultados, 200);
        } catch (Exception $e) {
            Log::error('Error al consultar detalle del ingreso', [
                'ingreso' => $ingreso,
                'mensaje' => $e->getMessage(),
                'linea' => $e->getLine(),
                'archivo' => $e->getFile()
            ]);

            return response()->json([
                'estado' => false,
                'mensaje' => 'No fue posible comunicarse con el servicio externo para consultar el ingreso.',
                'codigo' => 500
            ], 500);
        }
    }
}
