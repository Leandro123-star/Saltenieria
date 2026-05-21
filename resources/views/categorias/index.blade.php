@extends('layouts.app')
@section('titulo', 'Categorías')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-tags me-1"></i> Categorías</h4>
    
    <button class="btn btn-primario" id="btnNuevo"><i class="bi bi-plus-lg"></i> Nueva</button>
    
</div>

<div class="card"><div class="card-body">
    <table id="tbl" class="table table-striped table-hover" style="width:100%">
        <thead><tr><th>#</th><th>Nombre</th><th>Descripción</th><th>Productos</th><th>Estado</th><th>Acciones</th></tr></thead>
    </table>
</div></div>

<div class="modal fade" id="mdForm" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form id="frm">@csrf<input type="hidden" id="id">
    <div class="modal-header"><h5 class="modal-title" id="tituloModal">Nueva categoría</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <div class="mb-3"><label class="form-label">Nombre *</label>
            <input type="text" name="nombre" id="nombre" class="form-control"
                   placeholder="Ej: Salteñas, Bebidas, Postres" maxlength="100" required>
            <div class="invalid-feedback"></div></div>
        <div class="mb-3"><label class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" rows="3" class="form-control"
                      placeholder="Descripción breve de la categoría (opcional)" maxlength="255"></textarea>
            <div class="invalid-feedback"></div></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primario">Guardar</button></div>
    </form>
</div></div></div>
@endsection

@push('scripts')
<script>
$(function(){
    const URL = "{{ url('categorias') }}";
    let tbl = $('#tbl').DataTable({
        responsive:true, language: window.dtSpanish, order:[[0,'desc']],
        ajax:{ url: URL + '/datatable', dataSrc:'data' },
        columns:[
            { data:'id' },{ data:'nombre' },{ data:'descripcion' },
            { data:'productos_count', className:'text-center' },
            { data:'activo', render:a => a?'<span class="badge bg-success">Activo</span>':'<span class="badge bg-secondary">Inactivo</span>' },
            { data:'id', orderable:false, render: id => `
                <div class="acciones">
                    
                    <button class="btn btn-warning btn-edit" data-id="${id}"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-secondary btn-toggle" data-id="${id}"><i class="bi bi-arrow-repeat"></i></button>
                    
                    <button class="btn btn-danger btn-del" data-id="${id}"><i class="bi bi-trash"></i></button>
                </div>`}
        ]
    });
    function limpiar(){ $('#frm')[0].reset(); $('#id').val(''); $('.is-invalid').removeClass('is-invalid'); }
    $('#btnNuevo').on('click', ()=>{ limpiar(); $('#tituloModal').text('Nueva categoría'); $('#mdForm').modal('show'); });
    $(document).on('click','.btn-edit', function(){
        limpiar();
        $.get(URL + '/editar/' + $(this).data('id'), d=>{
            $('#id').val(d.id); $('#nombre').val(d.nombre); $('#descripcion').val(d.descripcion ?? '');
            $('#tituloModal').text('Editar categoría'); $('#mdForm').modal('show');
        });
    });
    $('#frm').on('submit', function(e){
        e.preventDefault(); $('.is-invalid').removeClass('is-invalid');
        const id=$('#id').val();
        const url= id ? URL+'/actualizar/'+id : URL+'/guardar';
        $.post(url, $(this).serialize())
            .done(r=>{ $('#mdForm').modal('hide'); notify.ok(r.mensaje); tbl.ajax.reload(null,false); })
            .fail(xhr=>{
                if (xhr.status===422){
                    const e=xhr.responseJSON.errors||{};
                    for(const k in e) $('[name="'+k+'"]').addClass('is-invalid').next('.invalid-feedback').text(e[k][0]);
                } else notify.err(xhr.responseJSON?.mensaje||'Error');
            });
    });
    $(document).on('click','.btn-toggle', async function(){
        const ok=await notify.confirm('¿Cambiar estado?'); if(!ok.isConfirmed) return;
        $.post(URL+'/cambiar-estado/'+$(this).data('id'),{_token:'{{ csrf_token() }}'}).done(r=>{notify.ok(r.mensaje);tbl.ajax.reload(null,false);}).fail(x=>notify.err(x.responseJSON?.mensaje||'Error'));
    });
    $(document).on('click','.btn-del', async function(){
        const ok=await notify.confirm('Acción irreversible.','¿Eliminar?'); if(!ok.isConfirmed) return;
        $.post(URL+'/eliminar/'+$(this).data('id'),{_token:'{{ csrf_token() }}'}).done(r=>{notify.ok(r.mensaje);tbl.ajax.reload(null,false);}).fail(x=>notify.err(x.responseJSON?.mensaje||'Error'));
    });
});
</script>
@endpush
