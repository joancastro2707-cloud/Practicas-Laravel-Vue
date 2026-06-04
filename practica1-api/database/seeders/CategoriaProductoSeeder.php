<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Support\Str;

class CategoriaProductoSeeder extends Seeder {
    public function run(): void {
        $categorias = ['Escritura', 'Cuadernos', 'Pegamentos y Cintas', 'Organizadores'];

        foreach ($categorias as $nombre) {
            $cat = Categoria::create([
                'nombre' => $nombre,
                'slug'   => Str::slug($nombre),
                'descripcion' => "Artículos del rubro $nombre"
            ]);

            // Creamos 3 productos automáticos por categoría
            for ($i = 1; $i <= 3; $i++) {
                Producto::create([
                    'categoria_id' => $cat->id,
                    'nombre'       => "$nombre - Producto Probeta $i",
                    'descripcion'  => "Descripción de prueba para el artículo número $i",
                    'precio'       => rand(15, 120) + 0.50,
                    'stock'        => rand(10, 50),
                ]);
            }
        }
    }
}