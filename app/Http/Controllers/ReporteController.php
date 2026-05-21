<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Delivery;
use App\Models\DetalleVenta;
use App\Models\Venta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Shuchkin\SimpleXLSXGen;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index');
    }

    // ============================================================
    //  VENTAS
    // ============================================================
    public function ventas(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosVentas($request);
        return view('reportes.ventas', array_merge(compact('ini','fin'), $extra));
    }

    public function ventasPdf(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosVentas($request);
        $pdf = Pdf::loadView('reportes.print.ventas', array_merge(
            compact('ini','fin'), $extra, ['modo' => 'pdf']
        ))->setPaper('a4', 'landscape');
        return $pdf->download('reporte-ventas-'.now()->format('Ymd-His').'.pdf');
    }

    public function ventasExcel(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosVentas($request);
        $rows = [
            ['REPORTE DE VENTAS - ' . config('app.name')],
            ['Período: ' . $ini->format('d/m/Y') . ' al ' . $fin->format('d/m/Y')],
            ['Generado: ' . now()->format('d/m/Y H:i')],
            [],
            ['#', 'Fecha', 'Cliente', 'Tipo', 'Cajero', 'Estado', 'Subtotal', 'Descuento', 'Total'],
        ];
        foreach ($extra['ventas'] as $v) {
            $rows[] = [
                $v->id,
                $v->fecha?->format('d/m/Y H:i') ?? '',
                $v->cliente?->nombre_completo ?? 'Cliente general',
                ucfirst(str_replace('_',' ', $v->tipo_venta)),
                $v->usuario?->usuario ?? '',
                ucfirst($v->estado),
                (float)$v->subtotal,
                (float)$v->descuento,
                (float)$v->total,
            ];
        }
        $rows[] = [];
        $rows[] = ['', '', '', '', '', '', '', 'TOTAL (sin anuladas)', (float)$extra['total']];

        return SimpleXLSXGen::fromArray($rows)
            ->downloadAs('reporte-ventas-'.now()->format('Ymd-His').'.xlsx');
    }

    protected function datosVentas(Request $request): array
    {
        [$ini, $fin] = $this->rango($request);
        $q = Venta::noEliminados()
            ->with(['cliente:id,nombres,apellidos','usuario:id,usuario'])
            ->whereBetween('fecha', [$ini, $fin]);

        if ($request->estado)     $q->where('estado', $request->estado);
        if ($request->usuario_id) $q->where('usuario_id', $request->usuario_id);
        if ($request->cliente_id) $q->where('cliente_id', $request->cliente_id);

        $ventas = $q->orderByDesc('fecha')->get();
        $total  = $ventas->where('estado', '!=', 'anulado')->sum('total');

        return [$ini, $fin, compact('ventas', 'total')];
    }

    // ============================================================
    //  PRODUCTOS
    // ============================================================
    public function productos(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosProductos($request);
        return view('reportes.productos', array_merge(compact('ini','fin'), $extra));
    }

    public function productosPdf(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosProductos($request);
        $pdf = Pdf::loadView('reportes.print.productos', array_merge(
            compact('ini','fin'), $extra, ['modo' => 'pdf']
        ))->setPaper('a4');
        return $pdf->download('reporte-productos-'.now()->format('Ymd-His').'.pdf');
    }

    public function productosExcel(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosProductos($request);
        $rows = [
            ['PRODUCTOS MÁS VENDIDOS - ' . config('app.name')],
            ['Período: ' . $ini->format('d/m/Y') . ' al ' . $fin->format('d/m/Y')],
            [],
            ['#', 'Producto', 'Cantidad', 'Total Bs', 'Precio promedio'],
        ];
        foreach ($extra['data'] as $i => $row) {
            $cant = (int)$row->cantidad;
            $rows[] = [
                $i + 1,
                $row->producto?->nombre ?? '—',
                $cant,
                (float)$row->total,
                $cant > 0 ? round($row->total / $cant, 2) : 0,
            ];
        }
        $rows[] = [];
        $rows[] = ['', 'TOTAL', (int)$extra['data']->sum('cantidad'), (float)$extra['data']->sum('total'), ''];

        return SimpleXLSXGen::fromArray($rows)
            ->downloadAs('reporte-productos-'.now()->format('Ymd-His').'.xlsx');
    }

    protected function datosProductos(Request $request): array
    {
        [$ini, $fin] = $this->rango($request);
        $data = DetalleVenta::select(
                'producto_id',
                DB::raw('SUM(cantidad) as cantidad'),
                DB::raw('SUM(subtotal) as total')
            )
            ->whereHas('venta', function ($q) use ($ini, $fin) {
                $q->whereBetween('fecha', [$ini, $fin])
                  ->where('estado', '!=', 'anulado')
                  ->whereNull('eliminado_el');
            })
            ->groupBy('producto_id')
            ->with('producto:id,nombre')
            ->orderByDesc('cantidad')->get();

        return [$ini, $fin, compact('data')];
    }

    // ============================================================
    //  CAJA
    // ============================================================
    public function caja(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosCaja($request);
        return view('reportes.caja', array_merge(compact('ini','fin'), $extra));
    }

    public function cajaPdf(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosCaja($request);
        $pdf = Pdf::loadView('reportes.print.caja', array_merge(
            compact('ini','fin'), $extra, ['modo' => 'pdf']
        ))->setPaper('a4', 'landscape');
        return $pdf->download('reporte-caja-'.now()->format('Ymd-His').'.pdf');
    }

    public function cajaExcel(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosCaja($request);
        $rows = [
            ['REPORTE DE CAJA - ' . config('app.name')],
            ['Período: ' . $ini->format('d/m/Y') . ' al ' . $fin->format('d/m/Y')],
            [],
            ['#', 'Usuario', 'Apertura', 'Cierre', 'Monto inicial', 'Monto final', 'Total ventas', '# Movs', 'Estado'],
        ];
        foreach ($extra['cajas'] as $c) {
            $rows[] = [
                $c->id,
                $c->usuario?->usuario ?? '',
                $c->fecha_apertura?->format('d/m/Y H:i') ?? '',
                $c->fecha_cierre?->format('d/m/Y H:i') ?? '—',
                (float)$c->monto_inicial,
                (float)$c->monto_final,
                (float)$c->total_ventas,
                $c->movimientos->count(),
                ucfirst($c->estado),
            ];
        }

        return SimpleXLSXGen::fromArray($rows)
            ->downloadAs('reporte-caja-'.now()->format('Ymd-His').'.xlsx');
    }

    protected function datosCaja(Request $request): array
    {
        [$ini, $fin] = $this->rango($request);
        $cajas = Caja::noEliminados()->with('usuario:id,usuario','movimientos')
            ->whereBetween('fecha_apertura', [$ini, $fin])
            ->orderByDesc('id')->get();

        return [$ini, $fin, compact('cajas')];
    }

    // ============================================================
    //  DELIVERY
    // ============================================================
    public function delivery(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosDelivery($request);
        return view('reportes.delivery', array_merge(compact('ini','fin'), $extra));
    }

    public function deliveryPdf(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosDelivery($request);
        $pdf = Pdf::loadView('reportes.print.delivery', array_merge(
            compact('ini','fin'), $extra, ['modo' => 'pdf']
        ))->setPaper('a4', 'landscape');
        return $pdf->download('reporte-delivery-'.now()->format('Ymd-His').'.pdf');
    }

    public function deliveryExcel(Request $request)
    {
        [$ini, $fin, $extra] = $this->datosDelivery($request);
        $rows = [
            ['REPORTE DE DELIVERY - ' . config('app.name')],
            ['Período: ' . $ini->format('d/m/Y') . ' al ' . $fin->format('d/m/Y')],
            [],
            ['#', 'Venta', 'Cliente', 'Repartidor', 'Dirección', 'Costo envío', 'Estado', 'Fecha entrega'],
        ];
        foreach ($extra['deliveries'] as $d) {
            $rows[] = [
                $d->id,
                '#' . $d->venta_id,
                $d->cliente?->nombre_completo ?? '—',
                $d->repartidor?->nombre_completo ?? '—',
                $d->direccion_entrega,
                (float)$d->costo_envio,
                ucfirst(str_replace('_',' ', $d->estado)),
                $d->fecha_entrega?->format('d/m/Y H:i') ?? '—',
            ];
        }

        return SimpleXLSXGen::fromArray($rows)
            ->downloadAs('reporte-delivery-'.now()->format('Ymd-His').'.xlsx');
    }

    protected function datosDelivery(Request $request): array
    {
        [$ini, $fin] = $this->rango($request);
        $deliveries = Delivery::noEliminados()
            ->with(['venta:id,fecha,total','cliente:id,nombres,apellidos','repartidor:id,nombres,apellidos'])
            ->whereHas('venta', fn($q) => $q->whereBetween('fecha', [$ini, $fin]))
            ->orderByDesc('id')->get();

        return [$ini, $fin, compact('deliveries')];
    }

    // ============================================================
    //  Helpers
    // ============================================================
    protected function rango(Request $request): array
    {
        $ini = $request->fecha_inicio
            ? \Carbon\Carbon::parse($request->fecha_inicio)->startOfDay()
            : now()->startOfMonth();
        $fin = $request->fecha_fin
            ? \Carbon\Carbon::parse($request->fecha_fin)->endOfDay()
            : now()->endOfDay();
        return [$ini, $fin];
    }
}
