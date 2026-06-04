<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ProductoResource;

class CategoriaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'nombre'      => $this->nombre,
            'slug'        => $this->slug,
            'descripcion' => $this->descripcion,

            // Relación anidada (evita bucles infinitos)
            'productos'   => ProductoResource::collection(
                $this->whenLoaded('productos')
            ),
        ];
    }
}