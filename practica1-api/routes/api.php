<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

// 🌎 RUTAS PÚBLICAS (No piden token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/productos', [ProductoController::class, 'index']); // 👈 Mover aquí
Route::get('/productos/{id}', [ProductoController::class, 'show']); // 👈 Mover aquí

// 🔒 RUTAS PROTEGIDAS POR SANCTUM (Piden login obligatorio)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Para el panel de administración, dejamos las acciones de escribir/borrar protegidas
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::put('/productos/{id}', [ProductoController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);
});