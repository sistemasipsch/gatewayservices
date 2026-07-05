<?php

namespace App\Console\Commands;

use App\Modulos\Clientes\Aplicacion\CasosUso\RevocarPermiso;
use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use Illuminate\Console\Command;

class RevocarPermisoCommand extends Command
{
    protected $signature = 'cliente:revocar-permiso 
                            {identificador : El identificador único del cliente}
                            {endpoint : El endpoint permitido (ej. api/terceros/buscar o *)}
                            {metodo=GET : El método HTTP (GET, POST, PUT, DELETE, *)}';

    protected $description = 'Revoca a un cliente el permiso para acceder a un endpoint específico';

    public function handle(RevocarPermiso $revocarPermiso): int
    {
        $identificador = $this->argument('identificador');
        $endpoint = $this->argument('endpoint');
        $metodo = strtoupper($this->argument('metodo'));

        try {
            $revocado = $revocarPermiso->ejecutar($identificador, $endpoint, $metodo);
            
            if ($revocado) {
                $this->info("Permiso revocado exitosamente.");
            } else {
                $this->warn("El cliente no tenía ese permiso asignado.");
            }
            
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
