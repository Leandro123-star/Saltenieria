<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\MetodoPago;
use App\Models\MovimientoCaja;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VentaController extends Controller
{
    public function listar()
    {
        return view('ventas.index');
    }

    public function datatable(Request $request)
    {
        $q = Venta::noEliminados()
            ->with(['cliente:id,nombres,apellidos','usuario:id,usuario'])
            ->orderByDesc('id');

        if ($request->fecha_inicio) $q->whereDate('fecha', '>=', $request->fecha_inicio);
        if ($request->fecha_fin)    $q->whereDate('fecha', '<=', $request->fecha_fin);
        if ($request->estado)       $q->where('estado', $request->estado);

        $data = $q->get()->map(fn($v) => [
            'id' => $v->id,
            'fecha' => $v->fecha?->format('Y-m-d H:i'),
            'cliente' => $v->cliente?->nombre_completo ?? 'Cliente general',
            'tipo_venta' => $v->tipo_venta,
            'total' => $v->total,
            'estado' => $v->estado,
            'usuario' => $v->usuario?->usuario,
        ]);
        return response()->json(['data' => $data]);
    }

    public function nueva()
    {
        $cajaAbierta = Caja::activos()->where('estado', 'abierta')
            ->where('usuario_id', auth()->id())->latest('id')->first();

        $categorias = Categoria::activos()->orderBy('nombre')->get(['id','nombre']);
        $productos = Producto::activos()->where('disponible', 1)
            ->with('categoria:id,nombre')
            ->orderBy('nombre')->get(['id','nombre','precio_venta','stock_diario','categoria_id']);
        $metodos = MetodoPago::where('activo', 1)->orderBy('nombre')->get(['id','nombre']);

        return view('ventas.nueva', compact('cajaAbierta','categorias','productos','metodos'));
    }

    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'cliente_id'  => ['nullable', 'exists:clientes,id'],
            'tipo_venta'  => ['required', Rule::in(['local','para_llevar','delivery'])],
            'descuento'   => ['nullable', 'numeric', 'min:0'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'detalle'                => ['required', 'array', 'min:1'],
            'detalle.*.producto_id'  => ['required', 'exists:productos,id'],
            'detalle.*.cantidad'     => ['required', 'integer', 'min:1'],
            'pagos'                  => ['required', 'array', 'min:1'],
            'pagos.*.metodo_pago_id' => ['required', 'exists:metodos_pago,id'],
            'pagos.*.monto'          => ['required', 'numeric', 'min:0.01'],
            'pagos.*.referencia'     => ['nullable', 'string', 'max:100'],
            'delivery'                  => ['nullable', 'array'],
            'delivery.direccion_entrega'=> ['required_if:tipo_venta,delivery', 'nullable', 'string', 'max:255'],
            'delivery.costo_envio'      => ['nullable', 'numeric', 'min:0'],
            'delivery.referencia'       => ['nullable', 'string', 'max:255'],
            'delivery.personal_id'      => ['nullable', 'exists:personal,id'],
        ], [
            'detalle.required' => 'Debe agregar al menos un producto.',
            'pagos.required'   => 'Debe registrar al menos un pago.',
            'delivery.direccion_entrega.required_if' => 'Ingrese la dirección de entrega.',
        ]);

        $caja = Caja::activos()->where('estado', 'abierta')
            ->where('usuario_id', auth()->id())->latest('id')->first();

        if (!$caja) {
            return $this->fail('Debe abrir caja antes de registrar ventas.', 422);
        }

        try {
            $venta = DB::transaction(function () use ($datos, $caja) {
                $subtotal = 0;
                $detalleData = [];

                foreach ($datos['detalle'] as $linea) {
                    $producto = Producto::where('id', $linea['producto_id'])
                        ->whereNull('eliminado_el')->lockForUpdate()->firstOrFail();

                    if ($producto->stock_diario < $linea['cantidad']) {
                        throw new \RuntimeException("Stock insuficiente para «{$producto->nombre}». Disponible: {$producto->stock_diario}.");
                    }

                    $sub = round($producto->precio_venta * $linea['cantidad'], 2);
                    $subtotal += $sub;
                    $detalleData[] = [
                        'producto' => $producto,
                        'cantidad' => $linea['cantidad'],
                        'precio_unitario' => $producto->precio_venta,
                        'subtotal' => $sub,
                    ];
                }

                $descuento = (float)($datos['descuento'] ?? 0);
                $total = max(0, $subtotal - $descuento);

                $totalPagos = collect($datos['pagos'])->sum('monto');
                if (round($totalPagos, 2) < round($total, 2)) {
                    throw new \RuntimeException('El total de pagos no cubre el total de la venta.');
                }

                $venta = Venta::create([
                    'cliente_id' => $datos['cliente_id'] ?? null,
                    'usuario_id' => auth()->id(),
                    'caja_id'    => $caja->id,
                    'fecha'      => now(),
                    'tipo_venta' => $datos['tipo_venta'],
                    'subtotal'   => $subtotal,
                    'descuento'  => $descuento,
                    'total'      => $total,
                    'estado'     => 'pagado',
                    'observacion'=> $datos['observacion'] ?? null,
                    'activo'     => 1,
                ]);

                foreach ($detalleData as $d) {
                    DetalleVenta::create([
                        'venta_id' => $venta->id,
                        'producto_id' => $d['producto']->id,
                        'cantidad' => $d['cantidad'],
                        'precio_unitario' => $d['precio_unitario'],
                        'subtotal' => $d['subtotal'],
                    ]);
                    $d['producto']->decrement('stock_diario', $d['cantidad']);
                }

                foreach ($datos['pagos'] as $p) {
                    Pago::create([
                        'venta_id' => $venta->id,
                        'metodo_pago_id' => $p['metodo_pago_id'],
                        'monto' => $p['monto'],
                        'referencia' => $p['referencia'] ?? null,
                        'fecha' => now(),
                    ]);
                }

                MovimientoCaja::create([
                    'caja_id'   => $caja->id,
                    'tipo'      => 'ingreso',
                    'concepto'  => "Venta #{$venta->id}",
                    'monto'     => $total,
                    'fecha'     => now(),
                    'observacion' => $datos['tipo_venta'],
                ]);

                $caja->total_ventas = ($caja->total_ventas ?? 0) + $total;
                $caja->save();

                if ($datos['tipo_venta'] === 'delivery') {
                    $venta->delivery()->create([
                        'cliente_id' => $datos['cliente_id'] ?? null,
                        'personal_id' => $datos['delivery']['personal_id'] ?? null,
                        'direccion_entrega' => $datos['delivery']['direccion_entrega'] ?? '',
                        'referencia' => $datos['delivery']['referencia'] ?? null,
                        'costo_envio' => $datos['delivery']['costo_envio'] ?? 0,
                        'estado' => 'pendiente',
                        'activo' => 1,
                    ]);
                }

                return $venta;
            });
        } catch (\Throwable $e) {
            return $this->fail($e->getMessage(), 422);
        }

        return $this->ok('Venta registrada correctamente.', ['venta_id' => $venta->id]);
    }

    public function mostrar($id)
    {
        $venta = Venta::with([
            'cliente','usuario:id,usuario','caja:id,fecha_apertura',
            'detalles.producto:id,nombre',
            'pagos.metodoPago:id,nombre',
            'delivery'
        ])->findOrFail($id);
        return view('ventas.mostrar', compact('venta'));
    }

    public function anular($id)
    {
        $venta = Venta::with('detalles')->noEliminados()->findOrFail($id);
        if ($venta->estado === 'anulado') {
            return $this->fail('La venta ya está anulada.', 422);
        }

        DB::transaction(function () use ($venta) {
            foreach ($venta->detalles as $d) {
                $d->producto?->increment('stock_diario', $d->cantidad);
            }
            if ($venta->caja_id) {
                MovimientoCaja::create([
                    'caja_id'  => $venta->caja_id,
                    'tipo'     => 'egreso',
                    'concepto' => "Anulación venta #{$venta->id}",
                    'monto'    => $venta->total,
                    'fecha'    => now(),
                    'observacion' => 'Anulación',
                ]);
                if ($venta->caja) {
                    $venta->caja->decrement('total_ventas', $venta->total);
                }
            }
            $venta->estado = 'anulado';
            $venta->save();
        });

        return $this->ok('Venta anulada.');
    }

    public function ticket($id)
    {
        $venta = Venta::with(['cliente','usuario','detalles.producto','pagos.metodoPago'])
            ->findOrFail($id);
        return view('ventas.ticket', compact('venta'));
    }
}
