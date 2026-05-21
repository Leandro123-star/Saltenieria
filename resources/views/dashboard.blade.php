@extends('layouts.app')
@section('titulo', 'Dashboard')

@section('contenido')
<h4 class="mb-3"><i class="bi bi-speedometer2 me-1"></i> Panel de control</h4>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="kpi-card d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg,#ea580c,#f97316);">
            <div>
                <div class="titulo">Ventas hoy</div>
                <div class="valor">Bs {{ number_format($totalHoy, 2) }}</div>
            </div>
            <i class="bi bi-cash-coin icono"></i>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="kpi-card d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg,#1f2937,#374151);">
            <div>
                <div class="titulo">Tickets hoy</div>
                <div class="valor">{{ $cantidad }}</div>
            </div>
            <i class="bi bi-receipt icono"></i>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="kpi-card d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg,#059669,#10b981);">
            <div>
                <div class="titulo">Clientes</div>
                <div class="valor">{{ $clientesTotal }}</div>
            </div>
            <i class="bi bi-people icono"></i>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="kpi-card d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg,#1d4ed8,#3b82f6);">
            <div>
                <div class="titulo">Caja</div>
                <div class="valor" style="font-size:22px;">{{ $cajaAbierta ? 'Abierta' : 'Cerrada' }}</div>
                @if($cajaAbierta)<small>Bs {{ number_format($cajaAbierta->monto_inicial, 2) }} inicial</small>@endif
            </div>
            <i class="bi bi-cash-stack icono"></i>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-clock me-1"></i> Últimas ventas</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>#</th><th>Cliente</th><th>Tipo</th><th class="text-end">Total</th><th>Estado</th><th>Cajero</th></tr></thead>
                        <tbody>
                        @forelse($ultimasVentas as $v)
                            <tr>
                                <td>{{ $v->id }}</td>
                                <td>{{ $v->cliente ? $v->cliente->nombre_completo : 'Cliente general' }}</td>
                                <td><span class="badge bg-secondary">{{ ucfirst($v->tipo_venta) }}</span></td>
                                <td class="text-end">Bs {{ number_format($v->total, 2) }}</td>
                                <td>
                                    @php $col = ['pendiente'=>'warning','pagado'=>'success','anulado'=>'danger'][$v->estado] ?? 'secondary'; @endphp
                                    <span class="badge bg-{{ $col }}">{{ ucfirst($v->estado) }}</span>
                                </td>
                                <td>{{ $v->usuario?->usuario }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Sin ventas registradas</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-trophy me-1"></i> Top productos del día</div>
            <ul class="list-group list-group-flush">
                @forelse($topProductos as $tp)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $tp->producto?->nombre }}</span>
                        <span class="badge bg-primario">{{ $tp->cantidad }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Sin datos</li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-credit-card me-1"></i> Ventas por método (hoy)</div>
            <ul class="list-group list-group-flush">
                @forelse($ventasPorMetodo as $mp)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $mp->metodoPago?->nombre }}</span>
                        <strong>Bs {{ number_format($mp->total, 2) }}</strong>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Sin pagos hoy</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
