@extends('layouts.app')
@section('titulo', 'Delivery')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-truck me-1"></i> Delivery</h4>
</div>

<div class="card"><div class="card-body">
    <table id="tbl" class="table table-striped table-hover" style="width:100%">
        <thead><tr><th>#</th><th>Venta</th><th>Cliente</th><th>Dirección</th><th>Repartidor</th><th class="text-end">Envío</th><th>Estado</th><th>Salida</th><th>Entrega</th><th>Acciones</th></tr></thead>
    </table>
</div></div>

<div class="modal fade" id="mdEdit" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form id="frmEdit">@csrf<input type="hidden" id="d_id">
    <div class="modal-header"><h5 class="modal-title">Editar delivery</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <div class="mb-2"><label class="form-label">Repartidor</label>
            <select name="personal_id" id="personal_id" class="form-select">
                <option value="">— Sin asignar —</option>
                @foreach($repartidores as $r)<option value="{{ $r->id }}">{{ $r->nombres }} {{ $r->apellidos }}</option>@endforeach
            </select></div>
        <div class="mb-2"><label class="form-label">Dirección de entrega *</label>
            <input type="text" name="direccion_entrega" id="direccion_entrega" class="form-control"
                   placeholder="Ej: Av. Heroínas 1234, dpto 5" maxlength="255" required></div>
        <div class="mb-2"><label class="form-label">Referencia</label>
            <input type="text" name="referencia" id="referencia" class="form-control"
                   placeholder="Ej: Frente a la plaza, junto a la farmacia" maxlength="255"></div>
        <div class="mb-2"><label class="form-label">Costo de envío (Bs)</label>
            <input type="text" name="costo_envio" id="costo_envio" class="form-control"
                   data-tipo="decimal" placeholder="Ej: 10.00" inputmode="decimal"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primario">Guardar</button></div>
    </form>
</div></div></div>
@endsection

@push('scripts')
<script>
$(function(){
    const URL="{{ url('delivery') }}";
    const ESTADOS = ['pendiente','en_camino','entregado','cancelado'];
    let tbl=$('#tbl').DataTable({
        responsive:true, language:window.dtSpanish, order:[[0,'desc']],
        ajax:{ url:URL+'/datatable', dataSrc:'data' },
        columns:[
            { data:'id' },{ data:'venta_id' },{ data:'cliente' },{ data:'direccion' },
            { data:'repartidor' },
            { data:'costo_envio', className:'text-end', render:v=>'Bs '+parseFloat(v??0).toFixed(2) },
            { data:'estado', render: (e, _, row) => {
                let html = `<select class="form-select form-select-sm sel-estado" data-id="${row.id}">`;
                ESTADOS.forEach(es => html += `<option value="${es}" ${es===e?'selected':''}>${es.replace('_',' ')}</option>`);
                return html + '</select>';
            } },
            { data:'fecha_salida' },{ data:'fecha_entrega' },
            { data:'id', orderable:false, render: id => `
                <div class="acciones">
                    <button class="btn btn-warning btn-edit" data-id="${id}"><i class="bi bi-pencil"></i></button>
                </div>` }
        ]
    });

    $(document).on('change','.sel-estado', function(){
        const id=$(this).data('id'), estado=this.value;
        $.post(URL+'/cambiar-estado/'+id,{_token:'{{ csrf_token() }}', estado})
            .done(r=>{ notify.ok(r.mensaje); tbl.ajax.reload(null,false); })
            .fail(xhr=>notify.err(xhr.responseJSON?.mensaje||'Error'));
    });

    $(document).on('click','.btn-edit', function(){
        $.get(URL+'/editar/'+$(this).data('id'), d => {
            $('#d_id').val(d.id);
            $('#personal_id').val(d.personal_id ?? '');
            $('#direccion_entrega').val(d.direccion_entrega);
            $('#referencia').val(d.referencia ?? '');
            $('#costo_envio').val(d.costo_envio);
            $('#mdEdit').modal('show');
        });
    });

    $('#frmEdit').on('submit', function(e){
        e.preventDefault();
        $.post(URL+'/actualizar/'+$('#d_id').val(), $(this).serialize())
            .done(r=>{ $('#mdEdit').modal('hide'); notify.ok(r.mensaje); tbl.ajax.reload(null,false); })
            .fail(xhr=>notify.err(xhr.responseJSON?.mensaje||'Error'));
    });
});
</script>
@endpush
