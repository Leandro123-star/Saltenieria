@extends('layouts.app')
@section('titulo', 'Clientes')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-person-vcard me-1"></i> Clientes</h4>
    
    <button class="btn btn-primario" id="btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo cliente</button>
    
</div>

<div class="card">
    <div class="card-body">
        <table id="tbl" class="table table-striped table-hover" style="width:100%">
            <thead><tr>
                <th>#</th><th>Nombres</th><th>Apellidos</th><th>Celular</th>
                <th>NIT</th><th>Razón social</th><th>Estado</th><th>Acciones</th>
            </tr></thead>
        </table>
    </div>
</div>

{{-- Modal Formulario --}}
<div class="modal fade" id="mdForm" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="frm" autocomplete="off">
                @csrf
                <input type="hidden" name="id" id="id">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModal">Nuevo cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombres *</label>
                            <input type="text" name="nombres" id="nombres" class="form-control"
                                   data-tipo="letra" placeholder="Ej: Juan Carlos" maxlength="100" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellidos</label>
                            <input type="text" name="apellidos" id="apellidos" class="form-control"
                                   data-tipo="letra" placeholder="Ej: Rodríguez Pérez" maxlength="100">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Celular</label>
                            <input type="text" name="celular" id="celular" class="form-control"
                                   data-tipo="numero" placeholder="Ej: 71234567" maxlength="15" inputmode="numeric">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIT</label>
                            <input type="text" name="nit" id="nit" class="form-control"
                                   data-tipo="numero" placeholder="Ej: 1234567" maxlength="30" inputmode="numeric">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Razón social</label>
                            <input type="text" name="razon_social" id="razon_social" class="form-control"
                                   placeholder="Ej: Mi Empresa SRL (solo si tiene NIT)" maxlength="150">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="direccion" id="direccion" class="form-control"
                                   placeholder="Ej: Av. Heroínas 1234" maxlength="255">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primario" id="btnGuardar"><i class="bi bi-check2"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Ver --}}
<div class="modal fade" id="mdVer" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="verBody"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    const URL = "{{ url('clientes') }}";
    let tbl = $('#tbl').DataTable({
        responsive: true,
        ajax: { url: URL + '/datatable', dataSrc: 'data' },
        language: window.dtSpanish,
        order: [[0, 'desc']],
        columns: [
            { data: 'id' },
            { data: 'nombres' },
            { data: 'apellidos' },
            { data: 'celular' },
            { data: 'nit' },
            { data: 'razon_social' },
            { data: 'activo', render: a => a
                ? '<span class="badge bg-success badge-estado">Activo</span>'
                : '<span class="badge bg-secondary badge-estado">Inactivo</span>' },
            { data: 'id', orderable:false, render: id => `
                <div class="acciones">
                    <button class="btn btn-info text-white btn-ver" data-id="${id}" title="Ver"><i class="bi bi-eye"></i></button>
                    
                    <button class="btn btn-warning btn-edit" data-id="${id}" title="Editar"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-secondary btn-toggle" data-id="${id}" title="Cambiar estado"><i class="bi bi-arrow-repeat"></i></button>
                    
                    
                    <button class="btn btn-danger btn-del" data-id="${id}" title="Eliminar"><i class="bi bi-trash"></i></button>
                    
                </div>` }
        ]
    });

    function limpiar(){
        $('#frm')[0].reset(); $('#id').val('');
        $('.is-invalid').removeClass('is-invalid');
    }

    $('#btnNuevo').on('click', function(){
        limpiar();
        $('#tituloModal').text('Nuevo cliente');
        $('#mdForm').modal('show');
    });

    $(document).on('click', '.btn-edit', function(){
        limpiar();
        const id = $(this).data('id');
        $.get(URL + '/editar/' + id, function(d){
            $('#id').val(d.id);
            ['nombres','apellidos','celular','nit','razon_social','direccion']
                .forEach(c => $('#' + c).val(d[c] ?? ''));
            $('#tituloModal').text('Editar cliente');
            $('#mdForm').modal('show');
        });
    });

    $('#frm').on('submit', function(e){
        e.preventDefault();
        $('.is-invalid').removeClass('is-invalid');
        const id = $('#id').val();
        const url = id ? URL + '/actualizar/' + id : URL + '/guardar';
        $.post(url, $(this).serialize())
            .done(r => {
                $('#mdForm').modal('hide');
                notify.ok(r.mensaje);
                tbl.ajax.reload(null, false);
            })
            .fail(xhr => {
                if (xhr.status === 422) {
                    const errs = xhr.responseJSON.errors || {};
                    for (const k in errs) {
                        $('[name="'+k+'"]').addClass('is-invalid').next('.invalid-feedback').text(errs[k][0]);
                    }
                } else notify.err(xhr.responseJSON?.mensaje || 'Error al guardar.');
            });
    });

    $(document).on('click', '.btn-ver', function(){
        $.get(URL + '/mostrar/' + $(this).data('id'), function(d){
            $('#verBody').html(`
                <table class="table table-sm">
                    <tr><th>Nombres</th><td>${d.nombres ?? ''}</td></tr>
                    <tr><th>Apellidos</th><td>${d.apellidos ?? ''}</td></tr>
                    <tr><th>Celular</th><td>${d.celular ?? '-'}</td></tr>
                    <tr><th>NIT</th><td>${d.nit ?? '-'}</td></tr>
                    <tr><th>Razón social</th><td>${d.razon_social ?? '-'}</td></tr>
                    <tr><th>Dirección</th><td>${d.direccion ?? '-'}</td></tr>
                    <tr><th>Estado</th><td>${d.activo ? 'Activo' : 'Inactivo'}</td></tr>
                </table>`);
            $('#mdVer').modal('show');
        });
    });

    $(document).on('click', '.btn-toggle', async function(){
        const id = $(this).data('id');
        const ok = await notify.confirm('¿Cambiar el estado del cliente?');
        if (!ok.isConfirmed) return;
        $.post(URL + '/cambiar-estado/' + id, {_token: '{{ csrf_token() }}'})
            .done(r => { notify.ok(r.mensaje); tbl.ajax.reload(null, false); })
            .fail(xhr => notify.err(xhr.responseJSON?.mensaje || 'Error.'));
    });

    $(document).on('click', '.btn-del', async function(){
        const id = $(this).data('id');
        const ok = await notify.confirm('Esta acción no se puede revertir.', '¿Eliminar cliente?');
        if (!ok.isConfirmed) return;
        $.post(URL + '/eliminar/' + id, {_token: '{{ csrf_token() }}'})
            .done(r => { notify.ok(r.mensaje); tbl.ajax.reload(null, false); })
            .fail(xhr => notify.err(xhr.responseJSON?.mensaje || 'Error.'));
    });
});
</script>
@endpush
