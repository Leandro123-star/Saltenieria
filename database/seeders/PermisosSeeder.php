<?php

namespace Database\Seeders;

use App\Models\Permiso;
use Illuminate\Database\Seeder;

class PermisosSeeder extends Seeder
{
    public function run(): void
    {
        // Un permiso por cada entrada visible del menú lateral.
        // Si un rol tiene acceso a la vista, puede operar todo (crear/editar/eliminar) dentro de ella.
        $permisos = [
            'Dashboard'  => [
                ['nombre' => 'ver_dashboard',     'descripcion' => 'Acceder al panel de control'],
            ],
            'Seguridad'  => [
                ['nombre' => 'ver_usuarios',      'descripcion' => 'Gestionar usuarios'],
                ['nombre' => 'ver_roles',         'descripcion' => 'Gestionar roles'],
                ['nombre' => 'ver_permisos',      'descripcion' => 'Gestionar permisos'],
            ],
            'Personal'   => [
                ['nombre' => 'ver_personal',      'descripcion' => 'Gestionar personal'],
            ],
            'Clientes'   => [
                ['nombre' => 'ver_clientes',      'descripcion' => 'Gestionar clientes'],
            ],
            'Productos'  => [
                ['nombre' => 'ver_categorias',    'descripcion' => 'Gestionar categorías'],
                ['nombre' => 'ver_productos',     'descripcion' => 'Gestionar productos'],
            ],
            'Pagos'      => [
                ['nombre' => 'ver_metodos_pago',  'descripcion' => 'Gestionar métodos de pago'],
            ],
            'Ventas'     => [
                ['nombre' => 'crear_ventas',      'descripcion' => 'Registrar nuevas ventas (POS)'],
                ['nombre' => 'ver_ventas',        'descripcion' => 'Ver historial y anular ventas'],
            ],
            'Caja'       => [
                ['nombre' => 'ver_caja',          'descripcion' => 'Operar caja: abrir, cerrar y movimientos'],
            ],
            'Delivery'   => [
                ['nombre' => 'ver_delivery',      'descripcion' => 'Gestionar deliveries'],
            ],
            'Reportes'   => [
                ['nombre' => 'ver_reportes',      'descripcion' => 'Ver reportes'],
            ],
        ];

        foreach ($permisos as $modulo => $items) {
            foreach ($items as $p) {
                Permiso::updateOrCreate(
                    ['nombre' => $p['nombre']],
                    ['modulo' => $modulo, 'descripcion' => $p['descripcion'], 'activo' => 1, 'creado_el' => now()]
                );
            }
        }
    }
}
