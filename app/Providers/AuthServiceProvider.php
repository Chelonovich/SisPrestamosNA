<?php
namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Gate para controlar visibilidad del menú 'Ajustes'
        Gate::define('view-ajustes', function ($user) {
            return $user && method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO']);
        });
        
        // Gates para controlar items dentro de 'Gestión de Préstamos'
        Gate::define('view-prestamos', function ($user) {
            return $user && method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO']);
        });

        Gate::define('view-devoluciones', function ($user) {
            return $user && method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO']);
        });

        Gate::define('view-notificaciones', function ($user) {
            return $user && method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO']);
        });

        Gate::define('view-reportes', function ($user) {
            return $user && method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO']);
        });
    }
}
