<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\Api\V2\ProductoController as V2ProductoController;
use App\Models\Pedido;
use App\Jobs\EnviarConfirmacionPedido;

// ─────────────────────────────────────────────────────────────
// API V1 (Versión estable)
// ─────────────────────────────────────────────────────────────
Route::prefix('v1')->name('v1.')->group(function () {

    //  Rutas públicas
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    //  Rutas protegidas
    Route::middleware('auth:sanctum')->group(function () {

        // Autenticación
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // Productos
        Route::apiResource('productos', ProductoController::class);

        // Categorías
        Route::apiResource('categorias', CategoriaController::class);
        Route::get('categorias/{categoria}/productos', [CategoriaController::class, 'productos']);

        // Pedidos
        Route::apiResource('pedidos', PedidoController::class);
    });
});

// ─────────────────────────────────────────────────────────────
// API V2 (Nueva versión)
// ─────────────────────────────────────────────────────────────
Route::prefix('v2')->name('v2.')->group(function () {

    Route::middleware('auth:sanctum')->group(function () {

        // Productos con nuevas funcionalidades
        Route::apiResource('productos', V2ProductoController::class);
    });
});

// ─────────────────────────────────────────────────────────────
// Ruta de prueba para colas (Práctica 11)
// ─────────────────────────────────────────────────────────────
Route::get('/test-queue', function () {

    $pedido = Pedido::first() ?? Pedido::create([
        'user_id' => 1,
        'total'   => 150.00,
        'estado'  => 'procesando'
    ]);

    EnviarConfirmacionPedido::dispatch($pedido)
        ->delay(now()->addSeconds(5));

    return "¡Pedido mandado a la cola con éxito! Revisa la terminal en 5 segundos.";
});