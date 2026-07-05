<?php

namespace App\Modulos\Clientes\Aplicacion\CasosUso;

use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;
use App\Modulos\Clientes\Infraestructura\Modelos\ClienteApi;

class ActualizarCliente
{
    private ClienteApiRepositoryInterface $repositorio;

    public function __construct(ClienteApiRepositoryInterface $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @throws ClienteNoEncontradoException
     */
    public function ejecutar(string $identificador, ?string $nombre = null, ?bool $activo = null): ClienteApi
    {
        $cliente = $this->repositorio->buscarPorIdentificador($identificador);

        if (!$cliente) {
            throw new ClienteNoEncontradoException($identificador);
        }

        $datos = [];
        if ($nombre !== null) {
            $datos['nombre'] = $nombre;
        }
        if ($activo !== null) {
            $datos['activo'] = $activo;
        }

        if (!empty($datos)) {
            $this->repositorio->actualizar($cliente, $datos);
        }

        return $cliente->fresh();
    }
}
