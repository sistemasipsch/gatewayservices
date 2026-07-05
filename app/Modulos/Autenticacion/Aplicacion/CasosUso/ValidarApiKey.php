<?php

namespace App\Modulos\Autenticacion\Aplicacion\CasosUso;

use App\Modulos\Autenticacion\Dominio\Excepciones\ApiKeyInvalidaException;
use App\Modulos\Autenticacion\Dominio\Excepciones\ClienteInactivoException;
use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;
use App\Modulos\Clientes\Infraestructura\Modelos\ClienteApi;

class ValidarApiKey
{
    private ClienteApiRepositoryInterface $repositorio;

    public function __construct(ClienteApiRepositoryInterface $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * Valida las credenciales del cliente.
     *
     * @param string $identificador
     * @param string $apiKeyPlana
     * @return ClienteApi
     * @throws ApiKeyInvalidaException
     * @throws ClienteInactivoException
     */
    public function ejecutar(string $identificador, string $apiKeyPlana): ClienteApi
    {
        $cliente = $this->repositorio->buscarPorIdentificador($identificador);

        if (!$cliente) {
            throw new ApiKeyInvalidaException();
        }

        $hashIngresado = hash('sha256', $apiKeyPlana);

        if (!hash_equals($cliente->api_key_hash, $hashIngresado)) {
            throw new ApiKeyInvalidaException();
        }

        if (!$cliente->activo) {
            throw new ClienteInactivoException();
        }

        return $cliente;
    }
}
