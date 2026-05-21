@extends('reportes.print.layout')
@section('titulo', 'Reporte de ventas')

@section('contenido')

<div class="filtros">
    <strong>Período:</strong> {{ $ini->format('d/m/Y') }} — {{ $fin->format('d/m/Y') }}
    @if(request('estado'))
        · <strong>Estado:</strong> {{ ucfirst(request('estado')) }}
    @endif
</div>

<div class="resumen">
    <div class="box">
        <div class="label">Total facturado</div>
        <div class="value">Bs {{ number_format($total, 2) }}</div>
    </div>
    <div class="box">
        <div class="label">Cantidad de ventas</div>
        <div class="value">{{ $ventas->count() }}</div>
    </div>
    <div class="box">
        <div class="label">Anuladas</div>
        <div class="value">{{ $ventas->where('estado', 'anulado')->count() }}</div>
    </div>
    <div class="box">
        <div class="label">Promedio por venta</div>
        <div class="value">Bs {{ number_format($ventas->where('estado','!=','anulado')->avg('total') ?? 0, 2) }}</div>
    </div>
</div>

<table class="data">
    <thead>
        <tr>
            <th>#</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Tipo</th>
            <th>Cajero</th>
            <th>Estado</th>
            <th class="text-end">Total (Bs)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($ventas as $v)
            @php
                $cls = $v->estado === 'anulado' ? 'anulado' : '';
                $bcol = ['pendiente'=>'warn','pagado'=>'success','anulado'=>'danger'][$v->estado] ?? 'secondary';
            @endphp
            <tr class="{{ $cls }}">
                <td>{{ $v->id }}</td>
                <td>{{ $v->fecha?->format('d/m/Y H:i') }}</td>
                <td>{{ $v->cliente?->nombre_completo ?? 'Cliente general' }}</td>
                <td>{{ ucfirst(str_replace('_',' ',$v->tipo_venta)) }}</td>
                <td>{{ $v->usuario?->usuario }}</td>
                <td><span class="badge badge-{{ $bcol }}">{{ ucfirst($v->estado) }}</span></td>
                <td class="text-end">{{ number_format($v->total, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Sin resultados en el período seleccionado</td></tr>
        @endforelse
    </tbody>
    @if($ventas->isNotEmpty())
    <tfoot>
        <tr>
            <td colspan="6" class="text-end">TOTAL (excluye anuladas)</td>
            <td class="text-end">Bs {{ number_format($total, 2) }}</td>
        </tr>
    </tfoot>
    @endif
</table>

@endsection
