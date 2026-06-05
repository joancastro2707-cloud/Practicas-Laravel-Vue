<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\ProductoController as V1ProductoController;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends V1ProductoController
{
    public function index(Request $request)
    {
        // v2: Agrega soporte de búsqueda avanzada
        $query = Producto::with('categoria');

        if ($request->q) {
            // Buscaremos coincidencias parciales usando LIKE (o MATCH AGAINST si configuraste índices FULLTEXT)
            $query->where('nombre', 'LIKE', '%' . $request->q . '%')
                  ->orWhere('descripcion', 'LIKE', '%' . $request->q . '%');
        }

        // Retorna la colección paginada (puedes retornar el resource que ya usas)
        return response()->json($query->paginate(20), 200);
    }
}