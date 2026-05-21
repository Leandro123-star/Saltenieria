<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    use Auditable;

    protected $table = 'delivery';
    public $timestamps = false;

    protected $fillable = [
        'venta_id', 'cliente_id', 'personal_id', 'direccion_entrega',
        'referencia', 'costo_envio', 'estado',
        'fecha_salida', 'fecha_entrega', 'activo',
        'creado_por', 'creado_el', 'modificado_por', 'modificado_el',
        'eliminado_por', 'eliminado_el',
    ];

    protected $casts = [
        'costo_envio' => 'decimal:2',
        'fecha_salida' => 'datetime',
        'fecha_entrega' => 'datetime',
        'activo' => 'boolean',
        'creado_el' => 'datetime',
        'modificado_el' => 'datetime',
        'eliminado_el' => 'datetime',
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function repartidor(): BelongsTo
    {
        return $this->belongsTo(Personal::class, 'personal_id');
    }
}
