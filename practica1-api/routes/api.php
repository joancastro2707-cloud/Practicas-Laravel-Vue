<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

// 🌎 RUTAS PÚBLICAS (No piden token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/{id}', [ProductoController::class, 'show']);

// 📂 RUTAS DE CATEGORÍAS
Route::apiResource('categorias', CategoriaController::class);
Route::get('categorias/{categoria}/productos', [CategoriaController::class, 'productos']);

// 🔒 RUTAS PROTEGIDAS POR SANCTUM
Route::middleware('auth:sanctum')->group(function () {

    // Autenticación
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Productos
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::put('/productos/{id}', [ProductoController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

    // 📦 Pedidos
    Route::post('/pedidos', [PedidoController::class, 'store']);
    Route::get('/pedidos/{id}', [PedidoController::class, 'show']);
});




use App\Models\Pedido;
use App\Jobs\EnviarConfirmacionPedido;

Route::get('/test-queue', function () {
    // 1. Buscamos el primer pedido que exista o creamos uno de prueba rápido
    $pedido = Pedido::first() ?? Pedido::create([
        'user_id' => 1,
        'total' => 150.00,
        'estado' => 'procesando'
    ]);

    // 2. Despachamos el Job con los 5 segundos de retraso tal como pide la práctica
    EnviarConfirmacionPedido::dispatch($pedido)->delay(now()->addSeconds(5));

    return "¡Pedido mandado a la cola con éxito! Revisa la terminal en 5 segundos.";
});