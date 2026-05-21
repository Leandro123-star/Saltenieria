@extends('layouts.app')
@section('titulo', 'Reporte de productos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-box-seam me-1"></i> Productos más vendidos</h4>
    @php $qs = request()->getQueryString(); $qs = $qs ? '?'.$qs : ''; @endphp
    <div class="d-flex gap-2">
        <a href="{{ route('reportes.productos.pdf').$qs }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="{{ route('reportes.productos.excel').$qs }}" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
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
    <p class="text-muted">Período: <strong>{{ $ini->format('d/m/Y') }} - {{ $fin->format('d/m/Y') }}</strong></p>
    <table class="table table-sm">
        <thead><tr><th>#</th><th>Producto</th><th class="text-end">Cantidad</th><th class="text-end">Total Bs</th></tr></thead>
        <tbody>
            @forelse($data as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->producto?->nombre }}</td>
                    <td class="text-end">{{ $row->cantidad }}</td>
                    <td class="text-end">Bs {{ number_format($row->total,2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Sin resultados</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
