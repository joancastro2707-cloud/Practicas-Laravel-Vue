<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('admin-panel', function ($user) {
    // Si tienes el método esAdmin() descomenta la línea de abajo:
    // return $user->esAdmin();
    return true; // Retorna true temporalmente para que valide cualquier usuario logueado en la prueba
});