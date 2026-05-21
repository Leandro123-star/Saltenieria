@extends('layouts.app')
@section('titulo', 'Reportes')

@section('contenido')
<h4 class="mb-3"><i class="bi bi-graph-up me-1"></i> Reportes</h4>

<div class="row g-3">
    <div class="col-md-3"><a href="{{ route('reportes.ventas') }}" class="card text-decoration-none text-dark h-100 shadow-sm">
        <div class="card-body text-center"><i class="bi bi-cash-coin fs-1 text-warning"></i><h5>Ventas</h5><small class="text-muted">Reporte de ventas por período</small></div></a></div>
    <div class="col-md-3"><a href="{{ route('reportes.productos') }}" class="card text-decoration-none text-dark h-100 shadow-sm">
        <div class="card-body text-center"><i class="bi bi-box-seam fs-1 text-info"></i><h5>Productos</h5><small class="text-muted">Más vendidos por período</small></div></a></div>
    <div class="col-md-3"><a href="{{ route('reportes.caja') }}" class="card text-decoration-none text-dark h-100 shadow-sm">
        <div class="card-body text-center"><i class="bi bi-cash-stack fs-1 text-success"></i><h5>Caja</h5><small class="text-muted">Aperturas, cierres y movimientos</small></div></a></div>
    <div class="col-md-3"><a href="{{ route('reportes.delivery') }}" class="card text-decoration-none text-dark h-100 shadow-sm">
        <div class="card-body text-center"><i class="bi bi-truck fs-1 text-primary"></i><h5>Delivery</h5><small class="text-muted">Reparto y entregas</small></div></a></div>
</div>
@endsection
