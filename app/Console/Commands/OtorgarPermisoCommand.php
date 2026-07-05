<?php

namespace App\Console\Commands;

use App\Modulos\Clientes\Aplicacion\CasosUso\OtorgarPermiso;
use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use Illuminate\Console\Command;

class OtorgarPermisoCommand extends Command
{
    protected $signature = 'cliente:otorgar-permiso 
                            {identificador : El identificador único del cliente}
                            {endpoint : El endpoint permitido (ej. api/terceros/buscar o * para todos)}
                            {metodo=GET : El método HTTP (GET, POST, PUT, DELETE, *)}';

    protected $description = 'Otorga a un cliente permiso para acceder a un endpoint específico';

    public function handle(OtorgarPermiso $otorgarPermiso): int
    {
        $identificador = $this->argument('identificador');
        $endpoint = $this->argument('endpoint');
        $metodo = strtoupper($this->argument('metodo'));

        try {
            $otorgarPermiso->ejecutar($identificador, $endpoint, $metodo);
            $this->info("Permiso otorgado exitosamente.");
            $this->line("Cliente: {$identificador}");
            $this->line("Endpoint: {$endpoint}");
            $this->line("Método: {$metodo}");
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
