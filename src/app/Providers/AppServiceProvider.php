<?php

/**
 * Proveedor de servicios de la aplicacion.
 *
 * Laravel 11/12 ya no trae AuthServiceProvider por defecto; los Gates y el
 * mapeo explicito de Policies se registran aqui. Aunque Laravel descubre
 * BodaPolicy por convencion de nombres, se declara de forma explicita para
 * que la relacion modelo-policy quede visible y no dependa de magia.
 *
 * Tambien se define el Gate "manage-users", que restringe todo el panel de
 * cuentas al rol admin. Se usa en rutas, controlador y navegacion para que la
 * proteccion no dependa de ocultar un enlace.
 */

namespace App\Providers;

use App\Models\Boda;
use App\Models\User;
use App\Policies\BodaPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra servicios de la aplicacion.
     */
    public function register(): void
    {
        //
    }

    /**
     * Configura Policies y Gates al arrancar la aplicacion.
     */
    public function boot(): void
    {
        // Une el modelo Boda con su Policy. A partir de aqui $user->can()
        // funciona igual en rutas, controladores y vistas Blade.
        Gate::policy(Boda::class, BodaPolicy::class);

        // Habilita el panel /admin/usuarios solo para administradores.
        Gate::define('manage-users', fn (User $user) => $user->isAdmin());
    }
}
