<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate; // 🌟 IMPORTANTE: Añadimos la fachada Gate para los permisos
use App\Http\Resources\ProductoResource;

// 🆕 Requests
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;

class ProductoController extends Controller
{
    /**
     * 🔍 LISTADO
     */
    public function index(Request $request)
    {
        $productos = Producto::with('categoria')
            ->buscar($request->busqueda)
            ->deCategoria($request->categoria_id)
            ->rangoPrecio($request->precio_min, $request->precio_max);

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
     * 💾 STORE (con FormRequest + Policy)
     */
    public function store(StoreProductoRequest $request)
    {
        // 🌟 CORRECCIÓN: Usamos Gate::authorize en vez de $this->authorize
        Gate::authorize('create', Producto::class);

        $data = $request->validated();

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
     * ✏️ UPDATE (con FormRequest)
     */
    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $data = $request->validated();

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
     * 🗑 DELETE (con Policy)
     */
    public function destroy(Producto $producto)
    {
        // 🌟 CORRECCIÓN: Usamos Gate::authorize en vez de $this->authorize
        Gate::authorize('delete', $producto);

        if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return response()->noContent();
    }
}