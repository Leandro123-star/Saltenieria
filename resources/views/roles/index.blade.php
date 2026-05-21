@extends('layouts.app')
@section('titulo', 'Roles')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-shield-lock me-1"></i> Roles</h4>
    <button class="btn btn-primario" id="btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo</button>
</div>

<div class="card"><div class="card-body">
    <table id="tbl" class="table table-striped table-hover" style="width:100%">
        <thead><tr><th>#</th><th>Nombre</th><th>Descripción</th><th>Vista inicio</th><th>Permisos</th><th>Usuarios</th><th>Estado</th><th>Acciones</th></tr></thead>
    </table>
</div></div>

<div class="modal fade" id="mdForm" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
    <form id="frm">@csrf<input type="hidden" id="id">
    <div class="modal-header"><h5 class="modal-title" id="tituloModal">Nuevo rol</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">

        <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label">Nombre *</label>
                <input type="text" name="nombre" id="nombre" class="form-control"
                       placeholder="Ej: Supervisor, Mesero" maxlength="80" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-4"><label class="form-label">Descripción</label>
                <input type="text" name="descripcion" id="descripcion" class="form-control"
                       placeholder="Qué hace este rol en el sistema" maxlength="255">
            </div>
            <div class="col-md-4"><label class="form-label">Vista al iniciar sesión *</label>
                <select name="vista_inicio" id="vista_inicio" class="form-select" required>
                    @foreach($vistas as $key => $info)
                        <option value="{{ $key }}" data-permiso="{{ $info[1] }}">{{ $info[0] }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback"></div>
                <small class="text-muted">Solo se habilitan vistas cuyo permiso esté marcado abajo.</small>
            </div>
        </div>

        <h6 class="text-muted mt-2 d-flex justify-content-between align-items-center">
            <span>Permisos del rol</span>
            <small class="text-muted fw-normal">Marca un permiso para habilitar su vista en el selector de arriba</small>
        </h6>

        <div class="row g-3">
            @foreach($agrupados as $modulo => $items)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <strong>{{ $modulo }}</strong>
                        <div class="form-check form-switch mb-0">
                            <input type="checkbox" class="form-check-input toggle-modulo" id="mod-{{ Str::slug($modulo) }}" data-modulo="{{ Str::slug($modulo) }}">
                        </div>
                    </div>
                    <div class="card-body py-2">
                        @foreach($items as $p)
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input chk-permiso permiso-{{ Str::slug($modulo) }}"
                                   name="permisos[]" id="p-{{ $p->id }}" value="{{ $p->id }}" data-nombre="{{ $p->nombre }}">
                            <label class="form-check-label small" for="p-{{ $p->id }}">{{ $p->nombre }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-primario">Guardar</button>
    </div>
    </form>
</div></div></div>
@endsection

@push('scripts')
<script>
$(function(){
    const URL="{{ url('roles') }}";

    let tbl=$('#tbl').DataTable({
        responsive:true, language:window.dtSpanish, order:[[0,'desc']],
        ajax:{ url:URL+'/datatable', dataSrc:'data' },
        columns:[
            { data:'id' },
            { data:'nombre' },
            { data:'descripcion' },
            { data:'vista_inicio', render: v => `<span class="badge bg-info text-dark">${v}</span>` },
            { data:'permisos_count', className:'text-center' },
            { data:'usuarios_count', className:'text-center' },
            { data:'activo', render:a => a?'<span class="badge bg-success">Activo</span>':'<span class="badge bg-secondary">Inactivo</span>' },
            { data:'id', orderable:false, render: id => `
                <div class="acciones">
                    <button class="btn btn-warning btn-edit" data-id="${id}"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-secondary btn-toggle" data-id="${id}"><i class="bi bi-arrow-repeat"></i></button>
                    <button class="btn btn-danger btn-del" data-id="${id}"><i class="bi bi-trash"></i></button>
                </div>`}
        ]
    });

    function limpiar(){
        $('#frm')[0].reset();
        $('#id').val('');
        $('.chk-permiso').prop('checked',false);
        $('.toggle-modulo').prop('checked',false);
        $('.is-invalid').removeClass('is-invalid');
        actualizarVistasDisponibles();
    }

    // Refresca el select "Vista al iniciar sesión" según los permisos marcados
    function actualizarVistasDisponibles(){
        const permisosMarcados = $('.chk-permiso:checked').map(function(){ return $(this).data('nombre'); }).get();
        const $sel = $('#vista_inicio');
        const valActual = $sel.val();
        let primerOpcionDisponible = null;

        $sel.find('option').each(function(){
            const permReq = $(this).data('permiso');
            // sin permReq = siempre disponible (mi perfil); o si el permiso requerido está marcado
            const disponible = !permReq || permisosMarcados.includes(permReq);
            $(this).prop('disabled', !disponible);
            if (disponible && !primerOpcionDisponible) primerOpcionDisponible = $(this).val();
        });

        // Si la opción actualmente seleccionada quedó deshabilitada, mover a la primera disponible
        const $opcActual = $sel.find(`option[value="${valActual}"]`);
        if ($opcActual.prop('disabled') && primerOpcionDisponible) {
            $sel.val(primerOpcionDisponible);
        }
    }

    $('#btnNuevo').on('click', ()=>{
        limpiar();
        $('#tituloModal').text('Nuevo rol');
        $('#mdForm').modal('show');
    });

    // Toggle módulo: marca/desmarca todos los permisos del módulo
    $(document).on('change','.toggle-modulo', function(){
        $('.permiso-' + $(this).data('modulo')).prop('checked', this.checked);
        actualizarVistasDisponibles();
    });

    // Cualquier cambio en permisos refresca el select de vista
    $(document).on('change','.chk-permiso', actualizarVistasDisponibles);

    $(document).on('click','.btn-edit', function(){
        limpiar();
        $.get(URL+'/editar/'+$(this).data('id'), d=>{
            $('#id').val(d.id);
            $('#nombre').val(d.nombre);
            $('#descripcion').val(d.descripcion ?? '');
            (d.permisos||[]).forEach(pid => $('#p-' + pid).prop('checked', true));
            actualizarVistasDisponibles();
            $('#vista_inicio').val(d.vista_inicio);
            $('#tituloModal').text('Editar rol');
            $('#mdForm').modal('show');
        });
    });

    $('#frm').on('submit', function(e){
        e.preventDefault();
        $('.is-invalid').removeClass('is-invalid');
        const id=$('#id').val();
        const url= id ? URL+'/actualizar/'+id : URL+'/guardar';
        $.post(url, $(this).serialize())
            .done(r=>{ $('#mdForm').modal('hide'); notify.ok(r.mensaje); tbl.ajax.reload(null,false); })
            .fail(xhr=>{
                if(xhr.status===422){
                    const e=xhr.responseJSON.errors||{};
                    for(const k in e){
                        $('[name="'+k+'"]').addClass('is-invalid').next('.invalid-feedback').text(e[k][0]);
                    }
                } else notify.err(xhr.responseJSON?.mensaje||'Error');
            });
    });

    $(document).on('click','.btn-toggle', async function(){
        const ok=await notify.confirm('¿Cambiar estado?'); if(!ok.isConfirmed) return;
        $.post(URL+'/cambiar-estado/'+$(this).data('id'),{_token:'{{ csrf_token() }}'})
            .done(r=>{notify.ok(r.mensaje);tbl.ajax.reload(null,false);})
            .fail(x=>notify.err(x.responseJSON?.mensaje||'Error'));
    });
    $(document).on('click','.btn-del', async function(){
        const ok=await notify.confirm('Acción irreversible.','¿Eliminar?'); if(!ok.isConfirmed) return;
        $.post(URL+'/eliminar/'+$(this).data('id'),{_token:'{{ csrf_token() }}'})
            .done(r=>{notify.ok(r.mensaje);tbl.ajax.reload(null,false);})
            .fail(x=>notify.err(x.responseJSON?.mensaje||'Error'));
    });

    // Estado inicial del select
    actualizarVistasDisponibles();
});
</script>
@endpush
