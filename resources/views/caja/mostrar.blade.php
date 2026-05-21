@extends('layouts.app')
@section('titulo', 'Caja #'.$caja->id)

@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h4><i class="bi bi-cash-stack me-1"></i> Caja #{{ $caja->id }}</h4>
    <a href="{{ route('caja.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Volver</a>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Datos</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Usuario:</strong> {{ $caja->usuario?->usuario }}</li>
                <li class="list-group-item"><strong>Apertura:</strong> {{ $caja->fecha_apertura?->format('d/m/Y H:i') }}</li>
                <li class="list-group-item"><strong>Cierre:</strong> {{ $caja->fecha_cierre?->format('d/m/Y H:i') ?? '—' }}</li>
                <li class="list-group-item"><strong>Monto inicial:</strong> Bs {{ number_format($caja->monto_inicial,2) }}</li>
                <li class="list-group-item"><strong>Monto final:</strong> Bs {{ number_format($caja->monto_final,2) }}</li>
                <li class="list-group-item"><strong>Total ventas:</strong> Bs {{ number_format($caja->total_ventas,2) }}</li>
                <li class="list-group-item"><strong>Estado:</strong> {{ $caja->estado }}</li>
            </ul>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Movimientos ({{ $caja->movimientos->count() }})</div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Fecha</th><th>Tipo</th><th>Concepto</th><th class="text-end">Monto</th></tr></thead>
                <tbody>
                    @forelse($caja->movimientos as $m)
                    <tr>
                        <td>{{ $m->fecha?->format('d/m H:i') }}</td>
                        <td><span class="badge bg-{{ $m->tipo === 'ingreso' ? 'success':'danger' }}">{{ $m->tipo }}</span></td>
                        <td>{{ $m->concepto }}</td>
                        <td class="text-end">Bs {{ number_format($m->monto,2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Sin movimientos</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
