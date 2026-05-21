<?php

namespace Database\Seeders;

use App\Models\Personal;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosDemoSeeder extends Seeder
{
    /**
     * Crea usuarios demo vinculados al personal demo.
     * Todos con contraseña: 12345678
     */
    public function run(): void
    {
        $rolAdmin      = Rol::where('nombre', 'Administrador')->first();
        $rolCajero     = Rol::where('nombre', 'Cajero')->first();
        $rolRepartidor = Rol::where('nombre', 'Repartidor')->first();

        $usuarios = [
            // [usuario, email, ci_personal, rol]
            ['carlos', 'carlos@saltenieria.com', '7891234', $rolCajero?->id],
            ['laura',  'laura@saltenieria.com',  '7891235', $rolCajero?->id],
            ['pedro',  'pedro@saltenieria.com',  '7891236', $rolRepartidor?->id],
            ['maria',  'maria@saltenieria.com',  '7891237', $rolRepartidor?->id],
            ['jorge',  'jorge@saltenieria.com',  '7891238', $rolAdmin?->id],
        ];

        foreach ($usuarios as [$usuario, $email, $ciPersonal, $rolId]) {
            $personal = Personal::where('ci', $ciPersonal)->first();

            $u = Usuario::firstOrCreate(
                ['usuario' => $usuario],
                [
                    'personal_id' => $personal?->id,
                    'email'       => $email,
                    'password'    => Hash::make('12345678'),
                    'activo'      => 1,
                    'creado_el'   => now(),
                ]
            );

            if ($rolId) {
                $u->roles()->syncWithoutDetaching([$rolId]);
            }
        }
    }
}
