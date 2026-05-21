<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Rol extends Model
{
    use Auditable;

    protected $table = 'roles';
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'descripcion', 'vista_inicio', 'activo',
        'creado_por', 'creado_el', 'modificado_por', 'modificado_el',
        'eliminado_por', 'eliminado_el',
    ];

    /**
     * Mapa de vistas disponibles para "vista de inicio".
     * Clave = nombre de ruta Laravel, valor = [etiqueta, permiso requerido].
     */
    public static function vistasDisponibles(): array
    {
        return [
            'dashboard'           => ['Dashboard',         'ver_dashboard'],
            'usuarios.listar'     => ['Usuarios',          'ver_usuarios'],
            'roles.listar'        => ['Roles',             'ver_roles'],
            'permisos.listar'     => ['Permisos',          'ver_permisos'],
            'personal.listar'     => ['Personal',          'ver_personal'],
            'clientes.listar'     => ['Clientes',          'ver_clientes'],
            'categorias.listar'   => ['Categorías',        'ver_categorias'],
            'productos.listar'    => ['Productos',         'ver_productos'],
            'metodos-pago.listar' => ['Métodos de pago',   'ver_metodos_pago'],
            'ventas.nueva'        => ['Nueva venta (POS)', 'crear_ventas'],
            'ventas.listar'       => ['Historial ventas',  'ver_ventas'],
            'caja.index'          => ['Caja',              'ver_caja'],
            'delivery.listar'     => ['Delivery',          'ver_delivery'],
            'reportes.index'      => ['Reportes',          'ver_reportes'],
            'perfil.index'        => ['Mi perfil',         null], // siempre disponible
        ];
    }

    protected $casts = [
        'creado_el' => 'datetime',
        'modificado_el' => 'datetime',
        'eliminado_el' => 'datetime',
        'activo' => 'boolean',
    ];

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'usuario_rol', 'rol_id', 'usuario_id');
    }

    public function permisos(): BelongsToMany
    {
        return $this->belongsToMany(Permiso::class, 'rol_permiso', 'rol_id', 'permiso_id');
    }
}
