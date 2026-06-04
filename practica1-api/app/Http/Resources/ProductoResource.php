<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CategoriaResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'nombre'      => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio'      => (float) $this->precio,
            'stock'       => (int) $this->stock,

            'imagen_url'  => $this->imagen
                ? asset('storage/' . $this->imagen)
                : null,

            'categoria_id' => $this->categoria_id,

            // Relación anidada (evita bucles infinitos)
            'categoria'   => new CategoriaResource(
                $this->whenLoaded('categoria')
            ),

            'created_at'  => $this->created_at,
        ];
    }
}