<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #{{ $venta->id }}</title>
    <style>
        @page { size: 80mm auto; margin: 4mm; }
        body { font-family: 'Courier New', monospace; max-width: 280px; margin: 0 auto; padding: 6px; font-size: 12px; color:#000; }
        .center { text-align: center; }
        .right { text-align: right; }
        hr { border:none; border-top:1px dashed #000; margin:6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 2px 0; font-size: 12px; }
        h3, h4 { margin: 2px 0; }
        .botn { text-align:center; margin-top:8px; }
        @media print { .botn { display: none; } }
    </style>
</head>
<body>
    <div class="center">
        <h3>{{ config('app.name') }}</h3>
        <div>Sistema de gestión POS</div>
        <hr>
        <div><strong>Ticket #{{ $venta->id }}</strong></div>
        <div>{{ $venta->fecha?->format('d/m/Y H:i') }}</div>
        <div>Cajero: {{ $venta->usuario?->usuario }}</div>
    </div>
    <hr>
    <div>Cliente: {{ $venta->cliente ? $venta->cliente->nombre_completo : 'Cliente general' }}</div>
    @if($venta->cliente?->nit)<div>NIT: {{ $venta->cliente->nit }}</div>@endif
    <div>Tipo: {{ strtoupper(str_replace('_',' ', $venta->tipo_venta)) }}</div>
    <hr>
    <table>
        <thead><tr><th style="text-align:left">Producto</th><th class="right">Total</th></tr></thead>
        <tbody>
        @foreach($venta->detalles as $d)
            <tr>
                <td>{{ $d->cantidad }}x {{ $d->producto?->nombre }}<br><small>@ Bs {{ number_format($d->precio_unitario,2) }}</small></td>
                <td class="right">Bs {{ number_format($d->subtotal,2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <hr>
    <table>
        <tr><td>Subtotal</td><td class="right">Bs {{ number_format($venta->subtotal,2) }}</td></tr>
        <tr><td>Descuento</td><td class="right">Bs {{ number_format($venta->descuento,2) }}</td></tr>
        <tr><td><strong>TOTAL</strong></td><td class="right"><strong>Bs {{ number_format($venta->total,2) }}</strong></td></tr>
    </table>
    <hr>
    @foreach($venta->pagos as $p)
        <div>{{ $p->metodoPago?->nombre }}: Bs {{ number_format($p->monto,2) }}@if($p->referencia) ({{ $p->referencia }})@endif</div>
    @endforeach
    <hr>
    <div class="center">¡Gracias por su compra!</div>
    <div class="botn">
        <button onclick="window.print()" style="padding:8px 16px;">Imprimir</button>
    </div>
    <script>window.onload = () => setTimeout(() => window.print(), 300);</script>
</body>
</html>
