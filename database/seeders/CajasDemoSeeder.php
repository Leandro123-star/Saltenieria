<?php

namespace Database\Seeders;

use App\Models\Caja;
use App\Models\MovimientoCaja;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class CajasDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Usuario::where('usuario', 'admin')->first();
        if (!$admin) return;

        // Caja 1 — cerrada hace 3 días
        if (!Caja::where('usuario_id', $admin->id)->where('estado', 'cerrada')->where('total_ventas', 320.00)->exists()) {
            $c1 = Caja::create([
                'usuario_id' => $admin->id,
                'fecha_apertura' => now()->subDays(3)->setTime(8, 0),
                'fecha_cierre'   => now()->subDays(3)->setTime(20, 30),
                'monto_inicial'  => 200.00,
                'monto_final'    => 510.00,
                'total_ventas'   => 320.00,
                'estado'         => 'cerrada',
                'activo'         => 1,
                'creado_el'      => now()->subDays(3),
            ]);
            MovimientoCaja::create([
                'caja_id' => $c1->id, 'tipo' => 'ingreso', 'concepto' => 'Apertura de caja',
                'monto' => 200.00, 'fecha' => $c1->fecha_apertura,
            ]);
            MovimientoCaja::create([
                'caja_id' => $c1->id, 'tipo' => 'egreso', 'concepto' => 'Compra de servilletas',
                'monto' => 25.00, 'fecha' => now()->subDays(3)->setTime(14, 15), 'observacion' => 'Insumos',
            ]);
        }

        // Caja 2 — cerrada ayer
        if (!Caja::where('usuario_id', $admin->id)->where('estado', 'cerrada')->where('total_ventas', 485.00)->exists()) {
            $c2 = Caja::create([
                'usuario_id' => $admin->id,
                'fecha_apertura' => now()->subDay()->setTime(8, 15),
                'fecha_cierre'   => now()->subDay()->setTime(21, 0),
                'monto_inicial'  => 300.00,
                'monto_final'    => 785.00,
                'total_ventas'   => 485.00,
                'estado'         => 'cerrada',
                'activo'         => 1,
                'creado_el'      => now()->subDay(),
            ]);
            MovimientoCaja::create([
                'caja_id' => $c2->id, 'tipo' => 'ingreso', 'concepto' => 'Apertura de caja',
                'monto' => 300.00, 'fecha' => $c2->fecha_apertura,
            ]);
            MovimientoCaja::create([
                'caja_id' => $c2->id, 'tipo' => 'egreso', 'concepto' => 'Pago delivery a repartidor',
                'monto' => 40.00, 'fecha' => now()->subDay()->setTime(18, 30),
            ]);
        }
    }
}
