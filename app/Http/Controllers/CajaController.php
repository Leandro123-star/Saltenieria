<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\MovimientoCaja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CajaController extends Controller
{
    public function index()
    {
        $cajaAbierta = Caja::activos()->where('estado', 'abierta')
            ->where('usuario_id', auth()->id())->latest('id')->first();
        return view('caja.index', compact('cajaAbierta'));
    }

    public function datatable()
    {
        $data = Caja::noEliminados()->with('usuario:id,usuario')
            ->orderByDesc('id')->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'usuario' => $c->usuario?->usuario,
                'fecha_apertura' => $c->fecha_apertura?->format('Y-m-d H:i'),
                'fecha_cierre' => $c->fecha_cierre?->format('Y-m-d H:i'),
                'monto_inicial' => $c->monto_inicial,
                'monto_final' => $c->monto_final,
                'total_ventas' => $c->total_ventas,
                'estado' => $c->estado,
            ]);
        return response()->json(['data' => $data]);
    }

    public function abrir(Request $request)
    {
        $request->validate([
            'monto_inicial' => ['required', 'numeric', 'min:0'],
        ], [
            'monto_inicial.required' => 'Ingrese el monto inicial.',
        ]);

        $existeAbierta = Caja::activos()->where('estado', 'abierta')
            ->where('usuario_id', auth()->id())->exists();

        if ($existeAbierta) {
            return $this->fail('Ya tiene una caja abierta. Ciérrela antes de abrir otra.', 422);
        }

        $caja = Caja::create([
            'usuario_id' => auth()->id(),
            'fecha_apertura' => now(),
            'monto_inicial' => $request->monto_inicial,
            'monto_final' => 0,
            'total_ventas' => 0,
            'estado' => 'abierta',
            'activo' => 1,
        ]);

        return $this->ok('Caja abierta correctamente.', ['caja' => $caja]);
    }

    public function cerrar(Request $request, $id)
    {
        $request->validate([
            'monto_final' => ['required', 'numeric', 'min:0'],
        ]);

        $caja = Caja::where('id', $id)->where('usuario_id', auth()->id())
            ->where('estado', 'abierta')->firstOrFail();

        DB::transaction(function () use ($caja, $request) {
            $caja->fecha_cierre = now();
            $caja->monto_final = $request->monto_final;
            $caja->estado = 'cerrada';
            $caja->save();
        });

        return $this->ok('Caja cerrada correctamente.');
    }

    public function movimiento(Request $request, $id)
    {
        $datos = $request->validate([
            'tipo'      => ['required', Rule::in(['ingreso','egreso'])],
            'concepto'  => ['required', 'string', 'max:150'],
            'monto'     => ['required', 'numeric', 'min:0.01'],
            'observacion' => ['nullable', 'string', 'max:255'],
        ]);

        $caja = Caja::where('id', $id)->where('usuario_id', auth()->id())
            ->where('estado', 'abierta')->firstOrFail();

        MovimientoCaja::create([
            'caja_id'   => $caja->id,
            'tipo'      => $datos['tipo'],
            'concepto'  => $datos['concepto'],
            'monto'     => $datos['monto'],
            'fecha'     => now(),
            'observacion' => $datos['observacion'] ?? null,
        ]);

        return $this->ok('Movimiento registrado.');
    }

    public function movimientos($id)
    {
        $movs = MovimientoCaja::where('caja_id', $id)->orderByDesc('id')->get();
        return response()->json(['data' => $movs]);
    }

    public function mostrar($id)
    {
        $caja = Caja::with('usuario:id,usuario','movimientos','ventas')->findOrFail($id);
        return view('caja.mostrar', compact('caja'));
    }
}
