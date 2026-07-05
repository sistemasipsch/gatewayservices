<?php

namespace App\Console\Commands;

use App\Modulos\Clientes\Aplicacion\CasosUso\EliminarCliente;
use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use Illuminate\Console\Command;

class EliminarClienteCommand extends Command
{
    protected $signature = 'cliente:eliminar {identificador : El identificador único del cliente}';

    protected $description = 'Elimina un cliente de forma permanente del Gateway';

    public function handle(EliminarCliente $eliminarCliente): int
    {
        $identificador = $this->argument('identificador');

        if (!$this->confirm("¿Estás seguro de ELIMINAR el cliente '{$identificador}'? Esta acción es irreversible.")) {
            $this->info('Operación cancelada.');
            return 0;
        }

        try {
            $eliminarCliente->ejecutar($identificador);
            
            $this->info("Cliente '{$identificador}' eliminado exitosamente.");
            
            return 0;
        } catch (ClienteNoEncontradoException $e) {
            $this->error($e->getMessage());
            return 1;
        } catch (\Exception $e) {
            $this->error("Ocurrió un error: " . $e->getMessage());
            return 1;
        }
    }
}
