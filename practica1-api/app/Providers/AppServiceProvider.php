<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

/**
 * @OA\Info(
 * version="1.0.0",
 * title="Mi Tienda Online API",
 * description="API REST para la gestión de la papelería - Vue.js + Laravel",
 * @OA\Contact(email="admin@tienda.com")
 * )
 * @OA\SecurityScheme(
 * securityScheme="bearerAuth",
 * type="http",
 * scheme="bearer",
 * bearerFormat="sanctum-token"
 * )
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 🔐 Gate: crear productos (admin y editor)
        Gate::define('crear-producto', function (User $user) {
            return in_array($user->rol, ['admin', 'editor']);
        });

        // ✏️ Gate: editar productos (admin y editor)
        Gate::define('editar-producto', function (User $user) {
            return in_array($user->rol, ['admin', 'editor']);
        });

        // 🗑️ Gate: eliminar productos (solo admin)
        Gate::define('eliminar-producto', function (User $user) {
            return $user->esAdmin();
        });
    }
}