@extends('layouts.app')
@section('titulo', 'Caja')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-cash-stack me-1"></i> Caja</h4>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-5">
        @if($cajaAbierta)
            <div class="card border-success">
                <div class="card-header bg-success text-white d-flex justify-content-between">
                    <span><i class="bi bi-unlock-fill"></i> Caja abierta</span>
                    <small>#{{ $cajaAbierta->id }}</small>
                </div>
                <div class="card-body">
                    <p><strong>Apertura:</strong> {{ $cajaAbierta->fecha_apertura?->format('d/m/Y H:i') }}</p>
                    <p><strong>Monto inicial:</strong> Bs {{ number_format($cajaAbierta->monto_inicial, 2) }}</p>
                    <p><strong>Total ventas:</strong> Bs {{ number_format($cajaAbierta->total_ventas, 2) }}</p>
                    <hr>
                    
                    <button class="btn btn-outline-success btn-sm me-1" data-bs-toggle="modal" data-bs-target="#mdMov" data-tipo="ingreso"><i class="bi bi-plus-circle"></i> Ingreso</button>
                    <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#mdMov" data-tipo="egreso"><i class="bi bi-dash-circle"></i> Egreso</button>
                    
                    
                    <button class="btn btn-danger btn-sm float-end" data-bs-toggle="modal" data-bs-target="#mdCerrar"><i class="bi bi-lock-fill"></i> Cerrar caja</button>
                    
                </div>
            </div>
        @else
            <div class="card border-warning">
                <div class="card-header bg-warning"><i class="bi bi-lock-fill"></i> No tiene caja abierta</div>
                
                <div class="card-body">
                    <form id="frmAbrir">@csrf
                        <label class="form-label">Monto inicial</label>
                        <div class="input-group">
                            <span class="input-group-text">Bs</span>
                            <input type="text" name="monto_inicial" class="form-control"
                                   data-tipo="decimal" placeholder="Ej: 200.00" inputmode="decimal" required>
                            <button class="btn btn-success" type="submit"><i class="bi bi-unlock-fill"></i> Abrir caja</button>
                        </div>
                        <div class="invalid-feedback d-block" id="errAbrir"></div>
                    </form>
                </div>
                
            </div>
        @endif
    </div>

    <div class="col-md-7">
        @if($cajaAbierta)
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span>Movimientos de la caja actual</span><span class="badge bg-secondary" id="badgeMov">0</span></div>
            <div class="card-body p-0" style="max-height:300px; overflow-y:auto;">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Fecha</th><th>Tipo</th><th>Concepto</th><th class="text-end">Monto</th></tr></thead>
                    <tbody id="movs"></tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="card"><div class="card-header"><i class="bi bi-clock-history"></i> Historial de cajas</div><div class="card-body">
    <table id="tbl" class="table table-striped" style="width:100%">
        <thead><tr><th>#</th><th>Usuario</th><th>Apertura</th><th>Cierre</th><th class="text-end">Inicial</th><th class="text-end">Final</th><th class="text-end">Ventas</th><th>Estado</th></tr></thead>
    </table>
</div></div>

@if($cajaAbierta)
<div class="modal fade" id="mdMov" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form id="frmMov">@csrf<input type="hidden" name="tipo" id="movTipo">
    <div class="modal-header"><h5 class="modal-title" id="movTitulo">Movimiento</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <div class="mb-2"><label class="form-label">Concepto *</label>
            <input type="text" name="concepto" class="form-control"
                   placeholder="Ej: Compra de servilletas, Pago a proveedor" maxlength="150" required></div>
        <div class="mb-2"><label class="form-label">Monto (Bs) *</label>
            <input type="text" name="monto" class="form-control"
                   data-tipo="decimal" placeholder="Ej: 100.00" inputmode="decimal" required></div>
        <div class="mb-2"><label class="form-label">Observación</label>
            <textarea name="observacion" rows="2" class="form-control"
                      placeholder="Detalle adicional (opcional)" maxlength="255"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primario">Registrar</button></div>
    </form>
</div></div></div>

<div class="modal fade" id="mdCerrar" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form id="frmCerrar">@csrf
    <div class="modal-header bg-danger text-white"><h5 class="modal-title">Cerrar caja #{{ $cajaAbierta->id }}</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <p>Total ventas: <strong>Bs {{ number_format($cajaAbierta->total_ventas, 2) }}</strong></p>
        <div class="mb-2"><label class="form-label">Monto final en caja (Bs) *</label>
            <input type="text" name="monto_final" class="form-control"
                   data-tipo="decimal" placeholder="Ingrese el efectivo contado al cierre" inputmode="decimal" required></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-danger">Cerrar caja</button></div>
    </form>
</div></div></div>
@endif
@endsection

@push('scripts')
<script>
$(function(){
    const URL="{{ url('caja') }}";
    const CAJA_ID = {{ $cajaAbierta?->id ?? 'null' }};

    let tbl = $('#tbl').DataTable({
        responsive:true, language:window.dtSpanish, order:[[0,'desc']],
        ajax:{ url:URL+'/datatable', dataSrc:'data' },
        columns:[
            { data:'id' },{ data:'usuario' },{ data:'fecha_apertura' },{ data:'fecha_cierre' },
            { data:'monto_inicial', className:'text-end', render:v => 'Bs '+parseFloat(v).toFixed(2) },
            { data:'monto_final', className:'text-end', render:v => 'Bs '+parseFloat(v).toFixed(2) },
            { data:'total_ventas', className:'text-end', render:v => 'Bs '+parseFloat(v).toFixed(2) },
            { data:'estado', render:e => `<span class="badge bg-${e==='abierta'?'success':'secondary'}">${e}</span>` },
        ]
    });

    function cargarMovs(){
        if (!CAJA_ID) return;
        $.get(URL+'/movimientos/'+CAJA_ID, r => {
            $('#badgeMov').text(r.data.length);
            $('#movs').html(r.data.map(m => `
                <tr>
                    <td><small>${m.fecha ? new Date(m.fecha).toLocaleString() : ''}</small></td>
                    <td><span class="badge bg-${m.tipo==='ingreso'?'success':'danger'}">${m.tipo}</span></td>
                    <td>${m.concepto}</td>
                    <td class="text-end">Bs ${parseFloat(m.monto).toFixed(2)}</td>
                </tr>`).join('') || '<tr><td colspan="4" class="text-center text-muted py-3">Sin movimientos</td></tr>');
        });
    }
    cargarMovs();

    $('#frmAbrir').on('submit', function(e){
        e.preventDefault();
        $.post(URL+'/abrir', $(this).serialize())
            .done(r => { notify.ok(r.mensaje); setTimeout(()=>location.reload(), 800); })
            .fail(xhr => $('#errAbrir').text(xhr.responseJSON?.mensaje || 'Error.'));
    });

    $('#mdMov').on('show.bs.modal', function(e){
        const tipo = $(e.relatedTarget).data('tipo');
        $('#movTipo').val(tipo); $('#movTitulo').text(tipo === 'ingreso' ? 'Ingreso de caja' : 'Egreso de caja');
        $('#frmMov')[0].reset(); $('#movTipo').val(tipo);
    });

    $('#frmMov').on('submit', function(e){
        e.preventDefault();
        $.post(URL+'/movimiento/'+CAJA_ID, $(this).serialize())
            .done(r => { $('#mdMov').modal('hide'); notify.ok(r.mensaje); cargarMovs(); tbl.ajax.reload(null,false); })
            .fail(xhr => notify.err(xhr.responseJSON?.mensaje || 'Error.'));
    });

    $('#frmCerrar').on('submit', function(e){
        e.preventDefault();
        $.post(URL+'/cerrar/'+CAJA_ID, $(this).serialize())
            .done(r => { notify.ok(r.mensaje); setTimeout(()=>location.reload(), 800); })
            .fail(xhr => notify.err(xhr.responseJSON?.mensaje || 'Error.'));
    });
});
</script>
@endpush
