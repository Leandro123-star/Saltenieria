<?php

namespace Database\Seeders;

use App\Models\Personal;
use Illuminate\Database\Seeder;

class PersonalDemoSeeder extends Seeder
{
    public function run(): void
    {
        $personal = [
            ['nombres' => 'Carlos',  'apellidos' => 'Mamani Vargas',  'ci' => '7891234', 'celular' => '71234567', 'correo' => 'carlos.mamani@saltenieria.com',  'direccion' => 'Av. Heroínas 234',  'cargo' => 'Cajero'],
            ['nombres' => 'Laura',   'apellidos' => 'Quispe Apaza',   'ci' => '7891235', 'celular' => '71234568', 'correo' => 'laura.quispe@saltenieria.com',   'direccion' => 'Calle Sucre 456',   'cargo' => 'Cajera'],
            ['nombres' => 'Pedro',   'apellidos' => 'Choque Ticona',  'ci' => '7891236', 'celular' => '71234569', 'correo' => 'pedro.choque@saltenieria.com',   'direccion' => 'Av. América 789',   'cargo' => 'Repartidor'],
            ['nombres' => 'María',   'apellidos' => 'Flores Condori', 'ci' => '7891237', 'celular' => '71234570', 'correo' => 'maria.flores@saltenieria.com',   'direccion' => 'Calle Ayacucho 12',  'cargo' => 'Repartidora'],
            ['nombres' => 'Jorge',   'apellidos' => 'Rojas Vega',     'ci' => '7891238', 'celular' => '71234571', 'correo' => 'jorge.rojas@saltenieria.com',    'direccion' => 'Av. Ballivián 345', 'cargo' => 'Cocinero'],
            ['nombres' => 'Ana',     'apellidos' => 'Vásquez Soliz',  'ci' => '7891239', 'celular' => '71234572', 'correo' => 'ana.vasquez@saltenieria.com',    'direccion' => 'Calle Junín 567',   'cargo' => 'Ayudante de cocina'],
        ];

        foreach ($personal as $p) {
            Personal::firstOrCreate(
                ['ci' => $p['ci']],
                array_merge($p, ['activo' => 1, 'creado_el' => now()])
            );
        }
    }
}
