<?php

namespace App\Modulos\Terceros\Presentacion\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Terceros\Aplicacion\CasosUso\BuscarBeneficiarios;
use App\Modulos\Terceros\Aplicacion\CasosUso\BuscarBeneficiarioPorCedula;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Exception;

class BeneficiariosController extends Controller
{
    private BuscarBeneficiarios $buscarBeneficiarios;
    private BuscarBeneficiarioPorCedula $buscarBeneficiarioPorCedula;

    public function __construct(
        BuscarBeneficiarios $buscarBeneficiarios,
        BuscarBeneficiarioPorCedula $buscarBeneficiarioPorCedula
    ) {
        $this->buscarBeneficiarios = $buscarBeneficiarios;
        $this->buscarBeneficiarioPorCedula = $buscarBeneficiarioPorCedula;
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

    #[OA\Get(
        path: "/beneficiarios/buscar/{cedula}",
        summary: "Buscar beneficiario/paciente por cédula en KubApp",
        description: "Obtiene la información de un beneficiario (paciente) de KubApp utilizando su número de cédula/documento. Se implementa caché interno.",
        security: [["ApiKeyAuth" => []], ["ClientIdAuth" => []]],
        tags: ["Beneficiarios"],
        parameters: [
            new OA\Parameter(
                name: "cedula",
                in: "path",
                required: true,
                description: "Número de cédula/documento del beneficiario/paciente.",
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Búsqueda exitosa.",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "nombreBen", type: "string", example: "BULDING QUINTERO DILAN STICK"),
                        new OA\Property(property: "nombreEntidad", type: "string", example: "IPS CLINICAL HOUSE S.A.S"),
                        new OA\Property(property: "numeroNit", type: "string", example: "1005027048")
                    ]
                )
            ),
            new OA\Response(response: 400, description: "Parámetros inválidos."),
            new OA\Response(response: 401, description: "Autenticación fallida."),
            new OA\Response(response: 500, description: "Error interno.")
        ]
    )]
    public function buscarPorCedula(string $cedula): JsonResponse
    {
        if (empty(trim($cedula))) {
            return response()->json([
                'error' => [
                    'codigo' => 'BAD_REQUEST',
                    'mensaje' => 'El parámetro de búsqueda "cedula" es obligatorio.'
                ]
            ], 400);
        }

        try {
            $resultado = $this->buscarBeneficiarioPorCedula->ejecutar($cedula);
            return response()->json($resultado, 200);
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

