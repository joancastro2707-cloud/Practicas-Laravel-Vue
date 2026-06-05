<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\CategoriaResource;
use App\Http\Resources\ProductoResource;

class CategoriaController extends Controller
{
    /**
     * Listado de categorías con caché
     */
    public function index()
    {
        $categorias = Cache::remember('categorias.todas', 3600, function () {
            return Categoria::with('productos')->get();
        });

        return CategoriaResource::collection($categorias);
    }

    /**
     * Crear categoría
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categorias,slug',
            'descripcion' => 'nullable|string'
        ]);

        $categoria = Categoria::create($validated);

        // 🔥 Limpiar caché
        Cache::forget('categorias.todas');

        return new CategoriaResource($categoria);
    }

    /**
     * Mostrar categoría
     */
    public function show(Categoria $categoria)
    {
        return new CategoriaResource(
            $categoria->load('productos')
        );
    }

    /**
     * Actualizar categoría
     */
    public function update(Request $request, Categoria $categoria)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categorias,slug,' . $categoria->id,
            'descripcion' => 'nullable|string'
        ]);

        $categoria->update($validated);

        // 🔥 Limpiar caché
        Cache::forget('categorias.todas');

        return new CategoriaResource($categoria);
    }

    /**
     * Eliminar categoría
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        // 🔥 Limpiar caché
        Cache::forget('categorias.todas');

        return response()->json([
            'message' => 'Categoría eliminada correctamente'
        ], 200);
    }

    /**
     * Endpoint anidado: productos de una categoría
     */
    public function productos(Categoria $categoria)
    {
        return ProductoResource::collection(
            $categoria->productos()->with('categoria')->get()
        );
    }
}