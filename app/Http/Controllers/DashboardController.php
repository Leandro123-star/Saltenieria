<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\Pago;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = now()->toDateString();

        $ventasHoy = Venta::whereDate('fecha', $hoy)->where('estado', '!=', 'anulado')->noEliminados();
        $totalHoy  = (clone $ventasHoy)->sum('total');
        $cantidad  = (clone $ventasHoy)->count();

        $clientesTotal = Cliente::activos()->count();

        $cajaAbierta = Caja::activos()->where('estado', 'abierta')
            ->where('usuario_id', auth()->id())->latest('id')->first();

        $topProductos = DetalleVenta::select('producto_id', DB::raw('SUM(cantidad) as cantidad'))
            ->whereHas('venta', function ($q) use ($hoy) {
                $q->whereDate('fecha', $hoy)->where('estado', '!=', 'anulado')->whereNull('eliminado_el');
            })
            ->groupBy('producto_id')
            ->orderByDesc('cantidad')
            ->limit(5)
            ->with('producto:id,nombre')
            ->get();

        $ventasPorMetodo = Pago::select('metodo_pago_id', DB::raw('SUM(monto) as total'))
            ->whereDate('fecha', $hoy)
            ->groupBy('metodo_pago_id')
            ->with('metodoPago:id,nombre')
            ->get();

        $ultimasVentas = Venta::with(['cliente:id,nombres,apellidos', 'usuario:id,usuario'])
            ->noEliminados()
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('dashboard', compact(
            'totalHoy', 'cantidad', 'clientesTotal', 'cajaAbierta',
            'topProductos', 'ventasPorMetodo', 'ultimasVentas'
        ));
    }
}
