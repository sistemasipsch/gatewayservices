<?php

namespace App\Console\Commands;

use App\Modulos\Clientes\Aplicacion\CasosUso\RegenerarApiKey;
use App\Modulos\Clientes\Dominio\Excepciones\ClienteNoEncontradoException;
use Illuminate\Console\Command;

class RegenerarApiKeyCommand extends Command
{
    protected $signature = 'cliente:regenerar-key {identificador : El identificador único del cliente}';

    protected $description = 'Invalida la API Key actual y genera una nueva para el cliente';

    public function handle(RegenerarApiKey $regenerarApiKey): int
    {
        $identificador = $this->argument('identificador');

        if (!$this->confirm("¿Estás seguro de regenerar la API Key para '{$identificador}'? La clave anterior dejará de funcionar inmediatamente.")) {
            $this->info('Operación cancelada.');
            return 0;
        }

        try {
            $resultado = $regenerarApiKey->ejecutar($identificador);

            $this->info("API Key regenerada exitosamente.");
            $this->line("--------------------------------------------------");
            $this->line("Identificador: " . $resultado['cliente']->identificador);
            $this->line("Nueva API Key: " . $resultado['apiKeyPlana']);
            $this->warn("Guarda esta nueva API Key en un lugar seguro. No se volverá a mostrar.");
            $this->line("--------------------------------------------------");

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
