<?php

namespace App\Console\Commands;

use App\Modulos\Clientes\Aplicacion\CasosUso\ActualizarCliente;
use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use Illuminate\Console\Command;

class ActualizarClienteCommand extends Command
{
    protected $signature = 'cliente:actualizar 
                            {identificador : El identificador del cliente a actualizar} 
                            {--nombre= : El nuevo nombre del cliente} 
                            {--estado= : El nuevo estado (activo/inactivo)}';

    protected $description = 'Actualiza el nombre o estado de un cliente existente';

    public function handle(ActualizarCliente $actualizarCliente): int
    {
        $identificador = $this->argument('identificador');
        $nombre = $this->option('nombre');
        $estado = $this->option('estado');

        $activo = null;
        if ($estado !== null) {
            $activo = in_array(strtolower($estado), ['activo', '1', 'true', 'si', 'yes']);
        }

        if ($nombre === null && $activo === null) {
            $this->warn("No se proporcionaron datos para actualizar. Usa --nombre o --estado.");
            return 1;
        }

        try {
            $cliente = $actualizarCliente->ejecutar($identificador, $nombre, $activo);
            
            $this->info("Cliente actualizado exitosamente.");
            $this->line("Nombre: " . $cliente->nombre);
            $this->line("Estado: " . ($cliente->activo ? 'Activo' : 'Inactivo'));
            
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
