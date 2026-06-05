<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\ProductoResource;

class ProductoController extends Controller
{
    /**
     * LISTADO
     * @OA\Get(
     *     path="/api/v1/productos",
     *     tags={"Productos"},
     *     summary="Listar productos (v1)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Lista de productos obtenida exitosamente"),
     *     @OA\Response(response=401, description="No autenticado")
     * )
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
     * 👁 SHOW
     * @OA\Get(
     *     path="/api/v1/productos/{id}",
     *     tags={"Productos"},
     *     summary="Obtener detalle de un producto",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID del producto",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Producto encontrado"),
     *     @OA\Response(response=404, description="Producto no encontrado")
     * )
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

    //  STORE
    public function store(Request $request)
    {
        $this->authorize('create', Producto::class);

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

    //  UPDATE
    public function update(Request $request, string $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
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

    //  DELETE
    public function destroy(Producto $producto)
    {
        $this->authorize('delete', $producto);

        if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return response()->noContent();
    }
}