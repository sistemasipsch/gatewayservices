<?php

namespace App\Modulos\Clientes\Aplicacion\CasosUso;

use App\Modulos\Clientes\Dominio\Excepciones\ClienteYaExisteException;
use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;
use App\Modulos\Clientes\Infraestructura\Modelos\ClienteApi;
use Illuminate\Support\Str;

class CrearCliente
{
    private ClienteApiRepositoryInterface $repositorio;

    public function __construct(ClienteApiRepositoryInterface $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * Ejecuta el caso de uso para crear un cliente y generar su API Key.
     *
     * @param string $nombre
     * @param string $identificador
     * @return array{cliente: ClienteApi, apiKeyPlana: string}
     * @throws ClienteYaExisteException
     */
    public function ejecutar(string $nombre, string $identificador): array
    {
        // Verificar si ya existe un cliente con ese identificador
        $clienteExistente = $this->repositorio->buscarPorIdentificador($identificador);
        if ($clienteExistente !== null) {
            throw new ClienteYaExisteException($identificador);
        }

        // Generar una API Key segura (ej: ak_ followed by 48 random hex characters)
        $apiKeyPlana = 'ak_' . bin2hex(random_bytes(24));

        // Hashear la API Key usando SHA-256
        $apiKeyHash = hash('sha256', $apiKeyPlana);

        // Crear el cliente en la base de datos
        $cliente = $this->repositorio->crear([
            'nombre' => $nombre,
            'identificador' => $identificador,
            'api_key_hash' => $apiKeyHash,
            'activo' => true,
        ]);

        return [
            'cliente' => $cliente,
            'apiKeyPlana' => $apiKeyPlana,
        ];
    }
}
