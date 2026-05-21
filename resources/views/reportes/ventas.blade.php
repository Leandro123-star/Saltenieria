@extends('layouts.app')
@section('titulo', 'Reporte de ventas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-cash-coin me-1"></i> Reporte de ventas</h4>
    @php $qs = request()->getQueryString(); $qs = $qs ? '?'.$qs : ''; @endphp
    <div class="d-flex gap-2">
        <a href="{{ route('reportes.ventas.pdf').$qs }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="{{ route('reportes.ventas.excel').$qs }}" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
    </div>
</div>

<form method="GET" class="card mb-3"><div class="card-body">
    <div class="row g-2">
        <div class="col-md-3"><label class="form-label small">Desde</label><input type="date" name="fecha_inicio" value="{{ request('fecha_inicio', $ini->toDateString()) }}" class="form-control form-control-sm"></div>
        <div class="col-md-3"><label class="form-label small">Hasta</label><input type="date" name="fecha_fin" value="{{ request('fecha_fin', $fin->toDateString()) }}" class="form-control form-control-sm"></div>
        <div class="col-md-3"><label class="form-label small">Estado</label>
            <select name="estado" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option value="pagado"   {{ request('estado') === 'pagado' ? 'selected' : '' }}>Pagado</option>
                <option value="pendiente" {{ request('estado') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="anulado"   {{ request('estado') === 'anulado' ? 'selected' : '' }}>Anulado</option>
            </select></div>
        <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primario btn-sm"><i class="bi bi-funnel"></i> Filtrar</button></div>
    </div>
</div></form>

<div class="card"><div class="card-body">
    <p class="text-muted">Período: <strong>{{ $ini->format('d/m/Y') }} - {{ $fin->format('d/m/Y') }}</strong> · Total (sin anuladas): <strong>Bs {{ number_format($total,2) }}</strong> · Cantidad: <strong>{{ $ventas->count() }}</strong></p>
    <table class="table table-sm">
        <thead><tr><th>#</th><th>Fecha</th><th>Cliente</th><th>Tipo</th><th>Cajero</th><th>Estado</th><th class="text-end">Total</th></tr></thead>
        <tbody>
            @forelse($ventas as $v)
                <tr class="{{ $v->estado === 'anulado' ? 'text-decoration-line-through text-muted' : '' }}">
                    <td>{{ $v->id }}</td>
                    <td>{{ $v->fecha?->format('d/m/Y H:i') }}</td>
                    <td>{{ $v->cliente?->nombre_completo ?? 'Cliente general' }}</td>
                    <td>{{ str_replace('_',' ', $v->tipo_venta) }}</td>
                    <td>{{ $v->usuario?->usuario }}</td>
                    <td>{{ $v->estado }}</td>
                    <td class="text-end">Bs {{ number_format($v->total,2) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Sin resultados</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
