<?php

namespace Database\Seeders;

use App\Models\Caja;
use App\Models\Cliente;
use App\Models\Delivery;
use App\Models\DetalleVenta;
use App\Models\MetodoPago;
use App\Models\MovimientoCaja;
use App\Models\Pago;
use App\Models\Personal;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Database\Seeder;

class VentasDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Usuario::where('usuario', 'admin')->first();
        if (!$admin) return;

        if (Venta::count() > 0) return;

        $clientes    = Cliente::activos()->pluck('id')->all();
        $productos   = Producto::activos()->where('disponible', 1)->get(['id','precio_venta'])->all();
        $metodos     = MetodoPago::where('activo', 1)->pluck('id')->all();
        $repartidores = Personal::activos()->where('cargo', 'like', '%epartidor%')->pluck('id')->all();
        $cajas       = Caja::where('estado', 'cerrada')->orderBy('fecha_apertura')->get();

        if (!$productos || !$metodos) return;

        $tipos = ['local', 'local', 'local', 'para_llevar', 'para_llevar', 'delivery'];
        $totalCreadas = 0;

        // 25 ventas distribuidas en últimos 3 días
        for ($i = 1; $i <= 25; $i++) {
            $tipo = $tipos[array_rand($tipos)];

            // Fecha aleatoria dentro del rango de alguna caja cerrada (o de hoy si todas vacías)
            $caja = $cajas->isNotEmpty() ? $cajas->random() : null;
            $fecha = $caja
                ? $caja->fecha_apertura->copy()->addMinutes(rand(30, 60 * 10))
                : now()->subHours(rand(1, 48));

            // Detalle: 1 a 4 productos
            $items = collect($productos)->random(rand(1, min(4, count($productos))));
            $subtotal = 0;
            $detalleData = [];
            foreach ($items as $p) {
                $cantidad = rand(1, 5);
                $sub = round($p->precio_venta * $cantidad, 2);
                $subtotal += $sub;
                $detalleData[] = [
                    'producto_id'     => $p->id,
                    'cantidad'        => $cantidad,
                    'precio_unitario' => $p->precio_venta,
                    'subtotal'        => $sub,
                ];
            }

            $descuento = rand(0, 10) > 7 ? rand(5, 20) : 0;
            $total = max(0, $subtotal - $descuento);

            $venta = Venta::create([
                'cliente_id' => $clientes ? $clientes[array_rand($clientes)] : null,
                'usuario_id' => $admin->id,
                'caja_id'    => $caja?->id,
                'fecha'      => $fecha,
                'tipo_venta' => $tipo,
                'subtotal'   => $subtotal,
                'descuento'  => $descuento,
                'total'      => $total,
                'estado'     => 'pagado',
                'observacion'=> null,
                'activo'     => 1,
                'creado_el'  => $fecha,
            ]);

            foreach ($detalleData as $d) {
                DetalleVenta::create(['venta_id' => $venta->id] + $d);
            }

            // Pago en uno o dos métodos
            $usaSplit = rand(0, 10) > 8 && $total > 20;
            if ($usaSplit) {
                $monto1 = round($total / 2, 2);
                $monto2 = $total - $monto1;
                Pago::create(['venta_id' => $venta->id, 'metodo_pago_id' => $metodos[array_rand($metodos)], 'monto' => $monto1, 'fecha' => $fecha]);
                Pago::create(['venta_id' => $venta->id, 'metodo_pago_id' => $metodos[array_rand($metodos)], 'monto' => $monto2, 'fecha' => $fecha]);
            } else {
                Pago::create(['venta_id' => $venta->id, 'metodo_pago_id' => $metodos[array_rand($metodos)], 'monto' => $total, 'fecha' => $fecha]);
            }

            if ($caja) {
                MovimientoCaja::create([
                    'caja_id'  => $caja->id,
                    'tipo'     => 'ingreso',
                    'concepto' => "Venta #{$venta->id}",
                    'monto'    => $total,
                    'fecha'    => $fecha,
                    'observacion' => $tipo,
                ]);
            }

            if ($tipo === 'delivery') {
                $estados = ['pendiente', 'en_camino', 'entregado', 'entregado', 'entregado'];
                $estado = $estados[array_rand($estados)];
                Delivery::create([
                    'venta_id'         => $venta->id,
                    'cliente_id'       => $venta->cliente_id,
                    'personal_id'      => $repartidores ? $repartidores[array_rand($repartidores)] : null,
                    'direccion_entrega'=> 'Av. ' . ['América', 'Heroínas', 'Sucre', 'Ayacucho', 'Villazón'][rand(0,4)] . ' #' . rand(100, 1999),
                    'referencia'       => rand(0,1) ? 'Junto a la farmacia' : null,
                    'costo_envio'      => [5, 8, 10][rand(0, 2)],
                    'estado'           => $estado,
                    'fecha_salida'     => in_array($estado, ['en_camino','entregado']) ? $fecha->copy()->addMinutes(10) : null,
                    'fecha_entrega'    => $estado === 'entregado' ? $fecha->copy()->addMinutes(35) : null,
                    'activo'           => 1,
                    'creado_el'        => $fecha,
                ]);
            }

            $totalCreadas++;
        }

        $this->command?->info("Ventas demo creadas: $totalCreadas");
    }
}
