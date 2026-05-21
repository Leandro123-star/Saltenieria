<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use Auditable;

    protected $table = 'productos';
    public $timestamps = false;

    protected $fillable = [
        'categoria_id', 'nombre', 'descripcion', 'precio_venta',
        'stock_diario', 'disponible', 'activo',
        'creado_por', 'creado_el', 'modificado_por', 'modificado_el',
        'eliminado_por', 'eliminado_el',
    ];

    protected $casts = [
        'precio_venta' => 'decimal:2',
        'stock_diario' => 'integer',
        'disponible' => 'boolean',
        'activo' => 'boolean',
        'creado_el' => 'datetime',
        'modificado_el' => 'datetime',
        'eliminado_el' => 'datetime',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'producto_id');
    }
}
