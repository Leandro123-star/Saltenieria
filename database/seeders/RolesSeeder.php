<?php

namespace Database\Seeders;

use App\Models\Permiso;
use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Rol::updateOrCreate(
            ['nombre' => 'Administrador'],
            [
                'descripcion'  => 'Acceso total al sistema',
                'vista_inicio' => 'dashboard',
                'activo'       => 1,
                'creado_el'    => now(),
            ]
        );
        $admin->permisos()->sync(Permiso::pluck('id'));

        $cajero = Rol::updateOrCreate(
            ['nombre' => 'Cajero'],
            [
                'descripcion'  => 'Atiende ventas, caja y delivery',
                'vista_inicio' => 'ventas.nueva',
                'activo'       => 1,
                'creado_el'    => now(),
            ]
        );
        $cajero->permisos()->sync(
            Permiso::whereIn('nombre', [
                'ver_dashboard',
                'ver_clientes',
                'ver_productos',
                'crear_ventas',
                'ver_ventas',
                'ver_caja',
                'ver_delivery',
            ])->pluck('id')
        );

        $repartidor = Rol::updateOrCreate(
            ['nombre' => 'Repartidor'],
            [
                'descripcion'  => 'Gestiona entregas a domicilio',
                'vista_inicio' => 'delivery.listar',
                'activo'       => 1,
                'creado_el'    => now(),
            ]
        );
        $repartidor->permisos()->sync(
            Permiso::whereIn('nombre', [
                'ver_dashboard',
                'ver_delivery',
            ])->pluck('id')
        );
    }
}
