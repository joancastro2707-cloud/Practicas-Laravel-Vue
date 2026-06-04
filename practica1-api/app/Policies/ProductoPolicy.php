<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\User;

class ProductoPolicy
{
    /**
     * 🟢 Crear productos (admin y editor)
     */
    public function create(User $user): bool
    {
        return in_array($user->rol, ['admin', 'editor']);
    }

    /**
     * ✏️ Editar productos (admin y editor)
     */
    public function update(User $user, Producto $producto): bool
    {
        return in_array($user->rol, ['admin', 'editor']);
    }

    /**
     * 🗑️ Eliminar productos (solo admin)
     */
    public function delete(User $user, Producto $producto): bool
    {
        return $user->esAdmin();
    }
}