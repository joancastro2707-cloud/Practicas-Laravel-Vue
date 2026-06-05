<?php

namespace App\Events;

use App\Models\Pedido;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NuevoPedidoRecibido implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Pedido $pedido) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('admin-panel')];
    }

    public function broadcastWith(): array
    {
        return [
            'id'         => $this->pedido->id,
            'total'      => $this->pedido->total,
            'cliente'    => $this->pedido->user->name ?? 'Invitado (ID: 1)',
            'items'      => $this->pedido->items ? $this->pedido->items->count() : 0,
            'created_at' => now()->format('H:i:s'),
        ];
    }
}