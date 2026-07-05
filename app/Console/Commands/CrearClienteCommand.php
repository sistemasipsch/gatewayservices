<?php

namespace App\Console\Commands;

use App\Modulos\Clientes\Aplicacion\CasosUso\CrearCliente;
use Illuminate\Console\Command;

class CrearClienteCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cliente:crear {nombre : El nombre legible del cliente o sistema} {identificador : El identificador único del cliente}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea un nuevo cliente de API y genera su API Key segura';

    /**
     * Execute the console command.
     */
    public function handle(CrearCliente $crearCliente): int
    {
        $nombre = $this->argument('nombre');
        $identificador = $this->argument('identificador');

        try {
            $resultado = $crearCliente->ejecutar($nombre, $identificador);

            $this->info("Cliente creado exitosamente.");
            $this->line("--------------------------------------------------");
            $this->line("Nombre:        " . $resultado['cliente']->nombre);
            $this->line("Identificador: " . $resultado['cliente']->identificador);
            $this->line("API Key Plana: " . $resultado['apiKeyPlana']);
            $this->warn("Guarda esta API Key en un lugar seguro. No se volverá a mostrar.");
            $this->line("--------------------------------------------------");

            return 0;
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return 1;
        }
    }
}
