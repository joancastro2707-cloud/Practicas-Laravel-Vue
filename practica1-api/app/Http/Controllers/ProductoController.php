<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\ProductoResource;

class ProductoController extends Controller
{
    /**
     * 🔍 LISTADO CON FILTROS, SCOPES Y PAGINACIÓN
     */
    public function index(Request $request)
    {
        $productos = Producto::with('categoria')
            ->buscar($request->busqueda)
            ->deCategoria($request->categoria_id)
            ->rangoPrecio($request->precio_min, $request->precio_max);

        // 📊 Orden dinámico
        $orden = $request->get('orden', 'nombre');
        $direccion = 'asc';

        if ($orden === 'precio_menor') {
            $orden = 'precio';
            $direccion = 'asc';
        } elseif ($orden === 'precio_mayor') {
            $orden = 'precio';
            $direccion = 'desc';
        }

        $resultado = $productos
            ->orderBy($orden, $direccion)
            ->paginate($request->get('por_pagina', 15));

        return ProductoResource::collection($resultado);
    }

    /**
     * 💾 STORE
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:255',
            'precio'      => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'stock'       => 'nullable|integer|min:0',
            'imagen'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'categoria_id'=> 'nullable|exists:categorias,id'
        ]);

        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto = Producto::create($data);

        return new ProductoResource($producto->load('categoria'));
    }

    /**
     * 👁 SHOW
     */
    public function show(string $id)
    {
        $producto = Producto::with('categoria')->find($id);

        if (!$producto) {
            return response()->json([
                'message' => 'Producto no encontrado'
            ], 404);
        }

        return new ProductoResource($producto);
    }

    /**
     * ✏️ UPDATE
     */
    public function update(Request $request, string $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json([
                'message' => 'Producto no encontrado'
            ], 404);
        }

        $request->validate([
            'nombre'      => 'required|string|max:255',
            'precio'      => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'stock'       => 'nullable|integer|min:0',
            'imagen'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'categoria_id'=> 'nullable|exists:categorias,id'
        ]);

        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {

            if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
                Storage::disk('public')->delete($producto->imagen);
            }

            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        return new ProductoResource($producto->load('categoria'));
    }

    /**
     * 🗑 DELETE
     */
    public function destroy(string $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json([
                'message' => 'Producto no encontrado'
            ], 404);
        }

        if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ], 200);
    }
}