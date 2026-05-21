<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Núcleo
            PermisosSeeder::class,
            RolesSeeder::class,
            UsuariosSeeder::class,         // crea admin + su personal
            MetodosPagoSeeder::class,
            CatalogoSeeder::class,

            // Datos demo
            PersonalDemoSeeder::class,
            UsuariosDemoSeeder::class,     // crea usuarios demo vinculados al personal demo
            ClientesDemoSeeder::class,
            CajasDemoSeeder::class,
            VentasDemoSeeder::class,
        ]);
    }
}
