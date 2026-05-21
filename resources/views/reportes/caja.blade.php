@extends('layouts.app')
@section('titulo', 'Reporte de caja')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-cash-stack me-1"></i> Reporte de caja</h4>
    @php $qs = request()->getQueryString(); $qs = $qs ? '?'.$qs : ''; @endphp
    <div class="d-flex gap-2">
        <a href="{{ route('reportes.caja.pdf').$qs }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="{{ route('reportes.caja.excel').$qs }}" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
    </div>
</div>

<form method="GET" class="card mb-3"><div class="card-body">
    <div class="row g-2">
        <div class="col-md-3"><label class="form-label small">Desde</label><input type="date" name="fecha_inicio" value="{{ request('fecha_inicio', $ini->toDateString()) }}" class="form-control form-control-sm"></div>
        <div class="col-md-3"><label class="form-label small">Hasta</label><input type="date" name="fecha_fin" value="{{ request('fecha_fin', $fin->toDateString()) }}" class="form-control form-control-sm"></div>
        <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primario btn-sm"><i class="bi bi-funnel"></i> Filtrar</button></div>
    </div>
</div></form>

<div class="card"><div class="card-body">
    <table class="table table-sm">
        <thead><tr><th>#</th><th>Usuario</th><th>Apertura</th><th>Cierre</th><th class="text-end">Inicial</th><th class="text-end">Final</th><th class="text-end">Ventas</th><th class="text-end">#Movs</th><th>Estado</th></tr></thead>
        <tbody>
            @forelse($cajas as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->usuario?->usuario }}</td>
                    <td>{{ $c->fecha_apertura?->format('d/m/Y H:i') }}</td>
                    <td>{{ $c->fecha_cierre?->format('d/m/Y H:i') }}</td>
                    <td class="text-end">Bs {{ number_format($c->monto_inicial,2) }}</td>
                    <td class="text-end">Bs {{ number_format($c->monto_final,2) }}</td>
                    <td class="text-end">Bs {{ number_format($c->total_ventas,2) }}</td>
                    <td class="text-end">{{ $c->movimientos->count() }}</td>
                    <td><span class="badge bg-{{ $c->estado === 'abierta' ? 'success' : 'secondary' }}">{{ $c->estado }}</span></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Sin resultados</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
