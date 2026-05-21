@extends('layouts.app')
@section('titulo', 'Historial de ventas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-clock-history me-1"></i> Historial de ventas</h4>
    
    <a href="{{ route('ventas.nueva') }}" class="btn btn-primario"><i class="bi bi-cart-plus"></i> Nueva venta</a>
    
</div>

<div class="card mb-3"><div class="card-body">
    <div class="row g-2">
        <div class="col-md-3"><label class="form-label small">Desde</label><input type="date" id="fi" class="form-control form-control-sm"></div>
        <div class="col-md-3"><label class="form-label small">Hasta</label><input type="date" id="ff" class="form-control form-control-sm"></div>
        <div class="col-md-3"><label class="form-label small">Estado</label>
            <select id="estado" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option value="pendiente">Pendiente</option>
                <option value="pagado">Pagado</option>
                <option value="anulado">Anulado</option>
            </select></div>
        <div class="col-md-3 d-flex align-items-end gap-2"><button class="btn btn-primario btn-sm" id="btnFiltrar"><i class="bi bi-funnel"></i> Filtrar</button></div>
    </div>
</div></div>

<div class="card"><div class="card-body">
    <table id="tbl" class="table table-striped table-hover" style="width:100%">
        <thead><tr><th>#</th><th>Fecha</th><th>Cliente</th><th>Tipo</th><th class="text-end">Total</th><th>Estado</th><th>Cajero</th><th>Acciones</th></tr></thead>
    </table>
</div></div>
@endsection

@push('scripts')
<script>
$(function(){
    const URL="{{ url('ventas') }}";
    let tbl = $('#tbl').DataTable({
        responsive:true, language:window.dtSpanish, order:[[0,'desc']],
        ajax:{
            url: URL+'/datatable',
            data: function(d){ d.fecha_inicio=$('#fi').val(); d.fecha_fin=$('#ff').val(); d.estado=$('#estado').val(); },
            dataSrc:'data'
        },
        columns:[
            { data:'id' },{ data:'fecha' },{ data:'cliente' },
            { data:'tipo_venta', render: t => `<span class="badge bg-secondary">${t.replace('_',' ')}</span>` },
            { data:'total', className:'text-end', render: v => 'Bs ' + parseFloat(v).toFixed(2) },
            { data:'estado', render: e => {
                const col = { pendiente:'warning', pagado:'success', anulado:'danger' }[e] || 'secondary';
                return `<span class="badge bg-${col}">${e}</span>`;
            }},
            { data:'usuario' },
            { data:'id', orderable:false, render: (id, _, row) => `
                <div class="acciones">
                    <a class="btn btn-info text-white" href="${URL}/mostrar/${id}" title="Ver"><i class="bi bi-eye"></i></a>
                    <a class="btn btn-secondary" href="${URL}/ticket/${id}" target="_blank" title="Ticket"><i class="bi bi-printer"></i></a>
                    
                    ${row.estado !== 'anulado' ? `<button class="btn btn-danger btn-anular" data-id="${id}" title="Anular"><i class="bi bi-x-circle"></i></button>` : ''}
                    
                </div>` }
        ]
    });
    $('#btnFiltrar').on('click', () => tbl.ajax.reload());
    $(document).on('click','.btn-anular', async function(){
        const ok=await notify.confirm('Esta acción restaurará el stock.','¿Anular venta?'); if(!ok.isConfirmed) return;
        $.post(URL+'/anular/'+$(this).data('id'),{_token:'{{ csrf_token() }}'})
            .done(r=>{notify.ok(r.mensaje);tbl.ajax.reload(null,false);})
            .fail(x=>notify.err(x.responseJSON?.mensaje||'Error'));
    });
});
</script>
@endpush
