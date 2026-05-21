@extends('layouts.app')
@section('titulo', 'Venta #'.$venta->id)

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-receipt-cutoff me-1"></i> Venta #{{ $venta->id }}</h4>
    <div>
        <a href="{{ route('ventas.listar') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Volver</a>
        <a href="{{ route('ventas.ticket', $venta->id) }}" target="_blank" class="btn btn-primario"><i class="bi bi-printer"></i> Imprimir ticket</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Productos</div>
            <table class="table mb-0">
                <thead><tr><th>Producto</th><th class="text-end">Precio</th><th class="text-center">Cant.</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                @foreach($venta->detalles as $d)
                    <tr>
                        <td>{{ $d->producto?->nombre }}</td>
                        <td class="text-end">Bs {{ number_format($d->precio_unitario, 2) }}</td>
                        <td class="text-center">{{ $d->cantidad }}</td>
                        <td class="text-end">Bs {{ number_format($d->subtotal, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-end">Subtotal</th><th class="text-end">Bs {{ number_format($venta->subtotal,2) }}</th></tr>
                    <tr><th colspan="3" class="text-end">Descuento</th><th class="text-end">Bs {{ number_format($venta->descuento,2) }}</th></tr>
                    <tr><th colspan="3" class="text-end fs-5">Total</th><th class="text-end fs-5">Bs {{ number_format($venta->total,2) }}</th></tr>
                </tfoot>
            </table>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card mb-3">
            <div class="card-header">Información</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Fecha:</strong> {{ $venta->fecha?->format('d/m/Y H:i') }}</li>
                <li class="list-group-item"><strong>Cliente:</strong> {{ $venta->cliente ? $venta->cliente->nombre_completo : 'Cliente general' }}</li>
                <li class="list-group-item"><strong>Cajero:</strong> {{ $venta->usuario?->usuario }}</li>
                <li class="list-group-item"><strong>Tipo:</strong> {{ ucfirst(str_replace('_',' ', $venta->tipo_venta)) }}</li>
                <li class="list-group-item"><strong>Estado:</strong>
                    @php $col = ['pendiente'=>'warning','pagado'=>'success','anulado'=>'danger'][$venta->estado] ?? 'secondary'; @endphp
                    <span class="badge bg-{{ $col }}">{{ ucfirst($venta->estado) }}</span>
                </li>
                @if($venta->observacion)
                <li class="list-group-item"><strong>Obs.:</strong> {{ $venta->observacion }}</li>
                @endif
            </ul>
        </div>

        <div class="card mb-3">
            <div class="card-header">Pagos</div>
            <table class="table table-sm mb-0">
                @foreach($venta->pagos as $p)
                    <tr><td>{{ $p->metodoPago?->nombre }}</td><td class="text-end">Bs {{ number_format($p->monto,2) }}</td></tr>
                @endforeach
            </table>
        </div>

        @if($venta->delivery)
        <div class="card">
            <div class="card-header"><i class="bi bi-truck me-1"></i> Delivery</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Dirección:</strong> {{ $venta->delivery->direccion_entrega }}</li>
                <li class="list-group-item"><strong>Referencia:</strong> {{ $venta->delivery->referencia ?? '-' }}</li>
                <li class="list-group-item"><strong>Costo envío:</strong> Bs {{ number_format($venta->delivery->costo_envio,2) }}</li>
                <li class="list-group-item"><strong>Estado:</strong> {{ ucfirst(str_replace('_',' ', $venta->delivery->estado)) }}</li>
            </ul>
        </div>
        @endif
    </div>
</div>
@endsection
