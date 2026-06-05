<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Jobs\EnviarConfirmacionPedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio_unitario' => 'required|numeric'
        ]);

        $pedido = DB::transaction(function () use ($request) {

            // Calcular el total dinámicamente desde el payload enviado por Vue
            $total = collect($request->items)->sum(function ($item) {
                return $item['precio_unitario'] * $item['cantidad'];
            });

            // Crear pedido
            $p = Pedido::create([
                'user_id' => auth()->id() ?? 1,
                'total'   => $total,
                'estado'  => 'procesando'
            ]);

            foreach ($request->items as $item) {

                $p->items()->create([
                    'producto_id'     => $item['producto_id'],
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                ]);

                // Descontar stock del producto original
                Producto::where('id', $item['producto_id'])
                    ->decrement('stock', $item['cantidad']);

                // ⚠️ Verificar stock bajo y emitir alerta en tiempo real
                if ($item['producto_id']) {
                    $productoModificado = Producto::find($item['producto_id']);

                    if ($productoModificado && $productoModificado->stock <= 5) {
                        broadcast(
                            new \App\Events\StockBajoAlerta(
                                $productoModificado,
                                $productoModificado->stock
                            )
                        );
                    }
                }
            }

            return $p;
        });

        // 🔥 Notificación de nuevo pedido en tiempo real
        broadcast(
            new \App\Events\NuevoPedidoRecibido($pedido)
        )->toOthers();

        // ⏳ Enviar correo de confirmación mediante cola
        EnviarConfirmacionPedido::dispatch($pedido)
            ->delay(now()->addSeconds(5));

        return response()->json([
            'message' => 'Pedido registrado',
            'pedido_id' => $pedido->id
        ], 201);
    }

    // Endpoint para polling desde Vue
    public function show($id)
    {
        $pedido = Pedido::findOrFail($id);

        return response()->json($pedido);
    }
}