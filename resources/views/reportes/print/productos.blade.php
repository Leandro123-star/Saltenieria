@extends('reportes.print.layout')
@section('titulo', 'Productos más vendidos')

@section('contenido')

<div class="filtros">
    <strong>Período:</strong> {{ $ini->format('d/m/Y') }} — {{ $fin->format('d/m/Y') }}
</div>

<div class="resumen">
    <div class="box">
        <div class="label">Productos vendidos (referencias)</div>
        <div class="value">{{ $data->count() }}</div>
    </div>
    <div class="box">
        <div class="label">Unidades totales</div>
        <div class="value">{{ number_format($data->sum('cantidad')) }}</div>
    </div>
    <div class="box">
        <div class="label">Total facturado</div>
        <div class="value">Bs {{ number_format($data->sum('total'), 2) }}</div>
    </div>
</div>

<table class="data">
    <thead>
        <tr>
            <th style="width: 50px;">#</th>
            <th>Producto</th>
            <th class="text-end">Cantidad</th>
            <th class="text-end">Total (Bs)</th>
            <th class="text-end">Precio promedio</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $i => $row)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $row->producto?->nombre ?? '—' }}</td>
                <td class="text-end">{{ number_format($row->cantidad) }}</td>
                <td class="text-end">{{ number_format($row->total, 2) }}</td>
                <td class="text-end">{{ number_format($row->cantidad > 0 ? $row->total / $row->cantidad : 0, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Sin ventas en el período</td></tr>
        @endforelse
    </tbody>
    @if($data->isNotEmpty())
    <tfoot>
        <tr>
            <td colspan="2" class="text-end">TOTAL</td>
            <td class="text-end">{{ number_format($data->sum('cantidad')) }}</td>
            <td class="text-end">{{ number_format($data->sum('total'), 2) }}</td>
            <td></td>
        </tr>
    </tfoot>
    @endif
</table>

@endsection
