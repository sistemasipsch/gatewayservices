<?php

namespace App\Console\Commands;

use App\Modulos\Clientes\Aplicacion\CasosUso\ListarPermisos;
use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use Illuminate\Console\Command;

class ListarPermisosCommand extends Command
{
    protected $signature = 'cliente:listar-permisos {identificador : El identificador único del cliente}';

    protected $description = 'Lista todos los permisos asignados a un cliente específico';

    public function handle(ListarPermisos $listarPermisos): int
    {
        $identificador = $this->argument('identificador');

        try {
            $permisos = $listarPermisos->ejecutar($identificador);

            if ($permisos->isEmpty()) {
                $this->info("El cliente '{$identificador}' no tiene permisos configurados (acceso denegado por defecto).");
                return 0;
            }

            $this->info("Permisos del cliente '{$identificador}':");
            $this->table(
                ['ID Permiso', 'Método', 'Endpoint', 'Fecha de Otorgamiento'],
                $permisos->map(fn($p) => [
                    $p->id,
                    $p->metodo,
                    $p->endpoint,
                    $p->created_at->format('Y-m-d H:i:s')
                ])->toArray()
            );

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
