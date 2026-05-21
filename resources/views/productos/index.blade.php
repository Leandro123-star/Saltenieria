@extends('layouts.app')
@section('titulo', 'Productos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-box-seam me-1"></i> Productos</h4>
    
    <button class="btn btn-primario" id="btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo</button>
    
</div>

<div class="card"><div class="card-body">
    <table id="tbl" class="table table-striped table-hover" style="width:100%">
        <thead><tr><th>#</th><th>Nombre</th><th>Categoría</th><th class="text-end">Precio</th><th class="text-end">Stock</th><th>Disponible</th><th>Estado</th><th>Acciones</th></tr></thead>
    </table>
</div></div>

<div class="modal fade" id="mdForm" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
    <form id="frm">@csrf<input type="hidden" id="id">
    <div class="modal-header"><h5 class="modal-title" id="tituloModal">Nuevo producto</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><div class="row g-3">
        <div class="col-md-8"><label class="form-label">Nombre *</label>
            <input type="text" name="nombre" id="nombre" class="form-control"
                   placeholder="Ej: Salteña de Carne" maxlength="150" required>
            <div class="invalid-feedback"></div></div>
        <div class="col-md-4"><label class="form-label">Categoría *</label>
            <select name="categoria_id" id="categoria_id" class="form-select" required>
                <option value="">Seleccione...</option>
                @foreach($categorias as $c)<option value="{{ $c->id }}">{{ $c->nombre }}</option>@endforeach
            </select><div class="invalid-feedback"></div></div>
        <div class="col-md-4"><label class="form-label">Precio de venta (Bs) *</label>
            <input type="text" name="precio_venta" id="precio_venta" class="form-control"
                   data-tipo="decimal" placeholder="Ej: 6.00" inputmode="decimal" required>
            <div class="invalid-feedback"></div></div>
        <div class="col-md-4"><label class="form-label">Stock diario *</label>
            <input type="text" name="stock_diario" id="stock_diario" class="form-control"
                   data-tipo="numero" placeholder="Ej: 100" inputmode="numeric" required>
            <div class="invalid-feedback"></div></div>
        <div class="col-md-4 d-flex align-items-end"><div class="form-check form-switch">
            <input type="checkbox" name="disponible" id="disponible" class="form-check-input" value="1" checked>
            <label class="form-check-label" for="disponible">Disponible para venta</label>
        </div></div>
        <div class="col-12"><label class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" rows="2" class="form-control"
                      placeholder="Descripción breve del producto (opcional)" maxlength="255"></textarea></div>
    </div></div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primario">Guardar</button></div>
    </form>
</div></div></div>
@endsection

@push('scripts')
<script>
$(function(){
    const URL="{{ url('productos') }}";
    let tbl=$('#tbl').DataTable({
        responsive:true, language:window.dtSpanish, order:[[0,'desc']],
        ajax:{ url:URL+'/datatable', dataSrc:'data' },
        columns:[
            { data:'id' },{ data:'nombre' },{ data:'categoria' },
            { data:'precio_venta', className:'text-end', render: v => 'Bs ' + parseFloat(v).toFixed(2) },
            { data:'stock_diario', className:'text-end' },
            { data:'disponible', render:v => v?'<span class="badge bg-info">Sí</span>':'<span class="badge bg-warning text-dark">No</span>' },
            { data:'activo', render:a => a?'<span class="badge bg-success">Activo</span>':'<span class="badge bg-secondary">Inactivo</span>' },
            { data:'id', orderable:false, render: id => `
                <div class="acciones">
                    <button class="btn btn-warning btn-edit" data-id="${id}"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-secondary btn-toggle" data-id="${id}"><i class="bi bi-arrow-repeat"></i></button>
                    <button class="btn btn-danger btn-del" data-id="${id}"><i class="bi bi-trash"></i></button>
                </div>` }
        ]
    });
    const F=['nombre','categoria_id','precio_venta','stock_diario','descripcion'];
    function limpiar(){ $('#frm')[0].reset(); $('#id').val(''); $('#disponible').prop('checked',true); $('.is-invalid').removeClass('is-invalid'); }
    $('#btnNuevo').on('click', ()=>{ limpiar(); $('#tituloModal').text('Nuevo producto'); $('#mdForm').modal('show'); });
    $(document).on('click','.btn-edit', function(){
        limpiar();
        $.get(URL+'/editar/'+$(this).data('id'), d=>{
            $('#id').val(d.id);
            F.forEach(c=>$('#'+c).val(d[c] ?? ''));
            $('#disponible').prop('checked', !!d.disponible);
            $('#tituloModal').text('Editar producto'); $('#mdForm').modal('show');
        });
    });
    $('#frm').on('submit', function(e){
        e.preventDefault(); $('.is-invalid').removeClass('is-invalid');
        const id=$('#id').val();
        const url= id ? URL+'/actualizar/'+id : URL+'/guardar';
        $.post(url, $(this).serialize())
            .done(r=>{ $('#mdForm').modal('hide'); notify.ok(r.mensaje); tbl.ajax.reload(null,false); })
            .fail(xhr=>{
                if(xhr.status===422){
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
