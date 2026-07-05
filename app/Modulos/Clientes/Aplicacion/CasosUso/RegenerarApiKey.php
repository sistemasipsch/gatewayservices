<?php

namespace App\Modulos\Clientes\Aplicacion\CasosUso;

use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;
use App\Modulos\Clientes\Infraestructura\Modelos\ClienteApi;

class RegenerarApiKey
{
    private ClienteApiRepositoryInterface $repositorio;

    public function __construct(ClienteApiRepositoryInterface $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * @return array{cliente: ClienteApi, apiKeyPlana: string}
     * @throws ClienteNoEncontradoException
     */
    public function ejecutar(string $identificador): array
    {
        $cliente = $this->repositorio->buscarPorIdentificador($identificador);

        if (!$cliente) {
            throw new ClienteNoEncontradoException($identificador);
        }

        $apiKeyPlana = 'ak_' . bin2hex(random_bytes(24));
        $apiKeyHash = hash('sha256', $apiKeyPlana);

        $this->repositorio->actualizar($cliente, [
            'api_key_hash' => $apiKeyHash
        ]);

        return [
            'cliente' => $cliente->fresh(),
            'apiKeyPlana' => $apiKeyPlana,
        ];
    }
}
