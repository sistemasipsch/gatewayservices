<?php

namespace App\Console\Commands;

use App\Modulos\Clientes\Aplicacion\CasosUso\ListarClientes;
use Illuminate\Console\Command;

class ListarClientesCommand extends Command
{
    protected $signature = 'cliente:listar';

    protected $description = 'Lista todos los clientes de API registrados';

    public function handle(ListarClientes $listarClientes): int
    {
        $clientes = $listarClientes->ejecutar();

        if ($clientes->isEmpty()) {
            $this->info("No hay clientes registrados.");
            return 0;
        }

        $this->table(
            ['ID', 'Nombre', 'Identificador', 'Activo', 'Creado en'],
            $clientes->map(fn($c) => [
                $c->id,
                $c->nombre,
                $c->identificador,
                $c->activo ? 'Sí' : 'No',
                $c->created_at->format('Y-m-d H:i:s')
            ])->toArray()
        );

        return 0;
    }
}
