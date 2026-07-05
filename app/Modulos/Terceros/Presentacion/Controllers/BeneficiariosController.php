<?php

namespace App\Modulos\Terceros\Presentacion\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Terceros\Aplicacion\CasosUso\BuscarBeneficiarios;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Exception;

class BeneficiariosController extends Controller
{
    private BuscarBeneficiarios $buscarBeneficiarios;

    public function __construct(BuscarBeneficiarios $buscarBeneficiarios)
    {
        $this->buscarBeneficiarios = $buscarBeneficiarios;
    }

    #[OA\Get(
        path: "/beneficiarios/buscar-nombre",
        summary: "Buscar beneficiarios/pacientes en KubApp",
        description: "Obtiene una lista de beneficiarios (pacientes) de KubApp utilizando su nombre. Se implementa caché interno.",
        security: [["ApiKeyAuth" => []], ["ClientIdAuth" => []]],
        tags: ["Beneficiarios"],
        parameters: [
            new OA\Parameter(
                name: "nombre",
                in: "query",
                required: true,
                description: "Nombre o término de búsqueda del beneficiario/paciente.",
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
            $resultados = $this->buscarBeneficiarios->ejecutar($nombre);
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
