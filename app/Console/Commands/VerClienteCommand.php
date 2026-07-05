<?php

namespace App\Console\Commands;

use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;
use Illuminate\Console\Command;

class VerClienteCommand extends Command
{
    protected $signature = 'cliente:ver {identificador : El identificador único del cliente}';

    protected $description = 'Muestra los detalles de un cliente específico';

    public function handle(ClienteApiRepositoryInterface $repositorio): int
    {
        $identificador = $this->argument('identificador');
        $cliente = $repositorio->buscarPorIdentificador($identificador);

        if (!$cliente) {
            $this->error("No se encontró ningún cliente con el identificador: {$identificador}");
            return 1;
        }

        $this->info("Detalles del Cliente:");
        $this->line("ID:            " . $cliente->id);
        $this->line("Nombre:        " . $cliente->nombre);
        $this->line("Identificador: " . $cliente->identificador);
        $this->line("Estado:        " . ($cliente->activo ? 'Activo' : 'Inactivo'));
        $this->line("Creado:        " . $cliente->created_at);
        $this->line("Actualizado:   " . $cliente->updated_at);
        
        return 0;
    }
}
