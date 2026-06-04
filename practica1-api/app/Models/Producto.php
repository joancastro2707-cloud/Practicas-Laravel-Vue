<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Categoria;

class Producto extends Model
{
    use HasFactory;

    // 💡 Campos permitidos para asignación masiva
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen',
        'categoria_id'
    ];

    // 🔗 Relación con categoría
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /* =========================================
       🔎 SCOPES DE CONSULTA (FILTROS AVANZADOS)
    ========================================= */

    // 🔍 Búsqueda por nombre o descripción
    public function scopeBuscar($query, $termino)
    {
        return $query->when($termino, function ($q) use ($termino) {
            $q->where(function ($sub) use ($termino) {
                $sub->where('nombre', 'LIKE', "%{$termino}%")
                    ->orWhere('descripcion', 'LIKE', "%{$termino}%");
            });
        });
    }

    // 📁 Filtro por categoría
    public function scopeDeCategoria($query, $categoriaId)
    {
        return $query->when($categoriaId, function ($q) use ($categoriaId) {
            $q->where('categoria_id', $categoriaId);
        });
    }

    // 💰 Filtro por rango de precio
    public function scopeRangoPrecio($query, $min, $max)
    {
        return $query
            ->when($min, fn($q) => $q->where('precio', '>=', $min))
            ->when($max, fn($q) => $q->where('precio', '<=', $max));
    }
}