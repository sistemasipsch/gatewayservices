<?php

namespace App\Modulos\Terceros\Presentacion\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Terceros\Aplicacion\CasosUso\BuscarUsuarios;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Exception;

class UsuariosController extends Controller
{
    private BuscarUsuarios $buscarUsuarios;

    public function __construct(BuscarUsuarios $buscarUsuarios)
    {
        $this->buscarUsuarios = $buscarUsuarios;
    }

    #[OA\Get(
        path: "/usuarios/buscar",
        summary: "Buscar usuarios con acceso a la plataforma KubApp",
        description: "Obtiene una lista de usuarios de KubApp utilizando su nombre. Se implementa caché interno.",
        security: [["ApiKeyAuth" => []], ["ClientIdAuth" => []]],
        tags: ["Usuarios"],
        parameters: [
            new OA\Parameter(
                name: "nombre",
                in: "query",
                required: true,
                description: "Nombre o término de búsqueda del usuario.",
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
            $resultados = $this->buscarUsuarios->ejecutar($nombre);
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
