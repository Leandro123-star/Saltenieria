@extends('layouts.app')
@section('titulo', 'Reporte de delivery')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-truck me-1"></i> Reporte de delivery</h4>
    @php $qs = request()->getQueryString(); $qs = $qs ? '?'.$qs : ''; @endphp
    <div class="d-flex gap-2">
        <a href="{{ route('reportes.delivery.pdf').$qs }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="{{ route('reportes.delivery.excel').$qs }}" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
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
        <thead><tr><th>#</th><th>Venta</th><th>Cliente</th><th>Repartidor</th><th>Dirección</th><th class="text-end">Envío</th><th>Estado</th><th>Entrega</th></tr></thead>
        <tbody>
            @forelse($deliveries as $d)
                <tr>
                    <td>{{ $d->id }}</td>
                    <td>#{{ $d->venta_id }}</td>
                    <td>{{ $d->cliente?->nombre_completo }}</td>
                    <td>{{ $d->repartidor?->nombre_completo ?? '—' }}</td>
                    <td>{{ $d->direccion_entrega }}</td>
                    <td class="text-end">Bs {{ number_format($d->costo_envio,2) }}</td>
                    <td>{{ str_replace('_',' ', $d->estado) }}</td>
                    <td>{{ $d->fecha_entrega?->format('d/m H:i') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Sin resultados</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
