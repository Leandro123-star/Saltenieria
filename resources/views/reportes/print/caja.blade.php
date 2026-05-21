@extends('reportes.print.layout')
@section('titulo', 'Reporte de caja')

@section('contenido')

<div class="filtros">
    <strong>Período:</strong> {{ $ini->format('d/m/Y') }} — {{ $fin->format('d/m/Y') }}
</div>

@php
    $totalIni    = $cajas->sum('monto_inicial');
    $totalFin    = $cajas->sum('monto_final');
    $totalVentas = $cajas->sum('total_ventas');
    $totalMovs   = $cajas->sum(fn($c) => $c->movimientos->count());
@endphp

<div class="resumen">
    <div class="box">
        <div class="label">Cajas en período</div>
        <div class="value">{{ $cajas->count() }}</div>
    </div>
    <div class="box">
        <div class="label">Monto inicial total</div>
        <div class="value">Bs {{ number_format($totalIni, 2) }}</div>
    </div>
    <div class="box">
        <div class="label">Total ventas en caja</div>
        <div class="value">Bs {{ number_format($totalVentas, 2) }}</div>
    </div>
    <div class="box">
        <div class="label">Movimientos</div>
        <div class="value">{{ $totalMovs }}</div>
    </div>
</div>

<table class="data">
    <thead>
        <tr>
            <th>#</th>
            <th>Usuario</th>
            <th>Apertura</th>
            <th>Cierre</th>
            <th class="text-end">Inicial</th>
            <th class="text-end">Final</th>
            <th class="text-end">Ventas</th>
            <th class="text-center">Movs.</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @forelse($cajas as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->usuario?->usuario }}</td>
                <td>{{ $c->fecha_apertura?->format('d/m/Y H:i') }}</td>
                <td>{{ $c->fecha_cierre?->format('d/m/Y H:i') ?? '—' }}</td>
                <td class="text-end">{{ number_format($c->monto_inicial, 2) }}</td>
                <td class="text-end">{{ number_format($c->monto_final, 2) }}</td>
                <td class="text-end">{{ number_format($c->total_ventas, 2) }}</td>
                <td class="text-center">{{ $c->movimientos->count() }}</td>
                <td><span class="badge badge-{{ $c->estado === 'abierta' ? 'success' : 'secondary' }}">{{ ucfirst($c->estado) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center">Sin cajas en el período</td></tr>
        @endforelse
    </tbody>
    @if($cajas->isNotEmpty())
    <tfoot>
        <tr>
            <td colspan="4" class="text-end">TOTALES</td>
            <td class="text-end">{{ number_format($totalIni, 2) }}</td>
            <td class="text-end">{{ number_format($totalFin, 2) }}</td>
            <td class="text-end">{{ number_format($totalVentas, 2) }}</td>
            <td class="text-center">{{ $totalMovs }}</td>
            <td></td>
        </tr>
    </tfoot>
    @endif
</table>

@endsection
