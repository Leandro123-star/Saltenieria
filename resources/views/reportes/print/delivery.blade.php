@extends('reportes.print.layout')
@section('titulo', 'Reporte de delivery')

@section('contenido')

<div class="filtros">
    <strong>Período:</strong> {{ $ini->format('d/m/Y') }} — {{ $fin->format('d/m/Y') }}
</div>

@php
    $totalEnvio   = $deliveries->sum('costo_envio');
    $entregados   = $deliveries->where('estado', 'entregado')->count();
    $pendientes   = $deliveries->where('estado', 'pendiente')->count();
    $enCamino     = $deliveries->where('estado', 'en_camino')->count();
@endphp

<div class="resumen">
    <div class="box">
        <div class="label">Total deliveries</div>
        <div class="value">{{ $deliveries->count() }}</div>
    </div>
    <div class="box">
        <div class="label">Entregados</div>
        <div class="value">{{ $entregados }}</div>
    </div>
    <div class="box">
        <div class="label">En camino / Pend.</div>
        <div class="value">{{ $enCamino + $pendientes }}</div>
    </div>
    <div class="box">
        <div class="label">Total cobrado envío</div>
        <div class="value">Bs {{ number_format($totalEnvio, 2) }}</div>
    </div>
</div>

<table class="data">
    <thead>
        <tr>
            <th>#</th>
            <th>Venta</th>
            <th>Cliente</th>
            <th>Repartidor</th>
            <th>Dirección</th>
            <th class="text-end">Envío (Bs)</th>
            <th>Estado</th>
            <th>Entregado</th>
        </tr>
    </thead>
    <tbody>
        @forelse($deliveries as $d)
            @php
                $bcol = ['pendiente'=>'warn','en_camino'=>'info','entregado'=>'success','cancelado'=>'danger'][$d->estado] ?? 'secondary';
            @endphp
            <tr>
                <td>{{ $d->id }}</td>
                <td>#{{ $d->venta_id }}</td>
                <td>{{ $d->cliente?->nombre_completo ?? '—' }}</td>
                <td>{{ $d->repartidor?->nombre_completo ?? '—' }}</td>
                <td>{{ $d->direccion_entrega }}</td>
                <td class="text-end">{{ number_format($d->costo_envio, 2) }}</td>
                <td><span class="badge badge-{{ $bcol }}">{{ ucfirst(str_replace('_',' ',$d->estado)) }}</span></td>
                <td>{{ $d->fecha_entrega?->format('d/m H:i') ?? '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center">Sin deliveries en el período</td></tr>
        @endforelse
    </tbody>
</table>

@endsection
