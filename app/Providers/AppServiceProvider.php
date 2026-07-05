<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Modulos\Clientes\Dominio\Interfaces\ClienteApiRepositoryInterface;
use App\Modulos\Clientes\Infraestructura\Repositorios\ClienteApiRepository;

use App\Modulos\Clientes\Dominio\Interfaces\PermisoRepositoryInterface;
use App\Modulos\Clientes\Infraestructura\Repositorios\PermisoRepository;
use App\Modulos\Auditoria\Dominio\Interfaces\AuditoriaRepositoryInterface;
use App\Modulos\Auditoria\Infraestructura\Repositorios\AuditoriaRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ClienteApiRepositoryInterface::class, ClienteApiRepository::class);
        $this->app->bind(AuditoriaRepositoryInterface::class, AuditoriaRepository::class);
        $this->app->bind(PermisoRepositoryInterface::class, PermisoRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
