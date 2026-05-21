<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    use Auditable;

    protected $table = 'categorias';
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'descripcion', 'activo',
        'creado_por', 'creado_el', 'modificado_por', 'modificado_el',
        'eliminado_por', 'eliminado_el',
    ];

    protected $casts = [
        'creado_el' => 'datetime',
        'modificado_el' => 'datetime',
        'eliminado_el' => 'datetime',
        'activo' => 'boolean',
    ];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }
}
