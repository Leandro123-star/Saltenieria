<?php

namespace Database\Seeders;

use App\Models\Personal;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        $personal = Personal::firstOrCreate(
            ['ci' => '0000000'],
            [
                'nombres' => 'Administrador',
                'apellidos' => 'Sistema',
                'celular' => '70000000',
                'correo' => 'admin@saltenieria.com',
                'direccion' => 'Oficina central',
                'cargo' => 'Administrador',
                'activo' => 1,
                'creado_el' => now(),
            ]
        );

        $admin = Usuario::firstOrCreate(
            ['usuario' => 'admin'],
            [
                'personal_id' => $personal->id,
                'email' => 'admin@saltenieria.com',
                'password' => Hash::make('12345678'),
                'activo' => 1,
                'creado_el' => now(),
            ]
        );

        $rolAdmin = Rol::where('nombre', 'Administrador')->first();
        if ($rolAdmin) {
            $admin->roles()->syncWithoutDetaching([$rolAdmin->id]);
        }
    }
}
