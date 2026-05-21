@extends('layouts.app')
@section('titulo', 'Usuarios')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-people me-1"></i> Usuarios</h4>
    
    <button class="btn btn-primario" id="btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo</button>
    
</div>

<div class="card"><div class="card-body">
    <table id="tbl" class="table table-striped table-hover" style="width:100%">
        <thead><tr><th>#</th><th>Usuario</th><th>Email</th><th>Personal</th><th>Roles</th><th>Último login</th><th>Estado</th><th>Acciones</th></tr></thead>
    </table>
</div></div>

<div class="modal fade" id="mdForm" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
    <form id="frm">@csrf<input type="hidden" id="id">
    <div class="modal-header"><h5 class="modal-title" id="tituloModal">Nuevo usuario</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><div class="row g-3">
        <div class="col-md-6"><label class="form-label">Personal vinculado</label>
            <div class="autocomplete" id="acPersonal">
                <input type="hidden" name="personal_id" id="personal_id" value="">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="personal_buscar" class="form-control"
                           placeholder="Buscar por nombre, CI o cargo…" autocomplete="off">
                    <button type="button" class="btn btn-outline-secondary d-none" id="btnLimpiarPersonal" title="Quitar vínculo">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <ul class="ac-dropdown" id="acPersonalDropdown"></ul>
                <small class="ac-hint" id="acPersonalHint">Sin vincular (opcional)</small>
            </div>
        </div>
        <div class="col-md-6"><label class="form-label">Usuario *</label>
            <input type="text" name="usuario" id="usuario" class="form-control"
                   data-tipo="usuario" placeholder="Ej: carlos.mamani (solo letras, números, . _ -)" maxlength="60" required>
            <div class="invalid-feedback"></div></div>
        <div class="col-md-12"><label class="form-label">Correo *</label>
            <input type="email" name="email" id="email" class="form-control"
                   placeholder="ejemplo@correo.com" maxlength="150" required>
            <div class="invalid-feedback"></div></div>
        <div class="col-md-6"><label class="form-label">Contraseña <small class="text-muted">(mín. 6 caracteres)</small></label>
            <input type="password" name="password" id="password" class="form-control"
                   placeholder="Dejar vacío al editar para no cambiar" minlength="6" maxlength="60" autocomplete="new-password">
            <div class="invalid-feedback"></div></div>
        <div class="col-md-6"><label class="form-label">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                   placeholder="Repita la contraseña" minlength="6" maxlength="60" autocomplete="new-password">
            <div class="invalid-feedback"></div></div>
        <div class="col-12"><label class="form-label">Roles</label>
            <div class="border rounded p-3" style="max-height:180px; overflow:auto;">
                @foreach($roles as $r)
                <div class="form-check"><input type="checkbox" class="form-check-input chk-rol" name="roles[]" value="{{ $r->id }}" id="r-{{ $r->id }}"><label class="form-check-label" for="r-{{ $r->id }}">{{ $r->nombre }}</label></div>
                @endforeach
            </div>
            <div class="invalid-feedback d-block" id="errRoles"></div>
        </div>
    </div></div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primario">Guardar</button></div>
    </form>
</div></div></div>
@endsection

@push('scripts')
<script>
$(function(){
    const URL="{{ url('usuarios') }}";
    let tbl=$('#tbl').DataTable({
        responsive:true, language:window.dtSpanish, order:[[0,'desc']],
        ajax:{ url:URL+'/datatable', dataSrc:'data' },
        columns:[
            { data:'id' },{ data:'usuario' },{ data:'email' },{ data:'personal' },{ data:'roles' },{ data:'ultimo_login' },
            { data:'activo', render:a => a?'<span class="badge bg-success">Activo</span>':'<span class="badge bg-secondary">Inactivo</span>' },
            { data:'id', orderable:false, render: id => `
                <div class="acciones">
                    <button class="btn btn-warning btn-edit" data-id="${id}"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-secondary btn-toggle" data-id="${id}"><i class="bi bi-arrow-repeat"></i></button>
                    <button class="btn btn-danger btn-del" data-id="${id}"><i class="bi bi-trash"></i></button>
                </div>`}
        ]
    });
    // ====== AUTOCOMPLETE DE PERSONAL ======
    const URL_BUSCAR_PERSONAL = "{{ route('personal.buscar') }}";
    const $apInput    = $('#personal_buscar');
    const $apHidden   = $('#personal_id');
    const $apDropdown = $('#acPersonalDropdown');
    const $apHint     = $('#acPersonalHint');
    const $btnLimpiarP= $('#btnLimpiarPersonal');
    let apTimer, apResultados = [], apIndice = -1;

    function apRender(items){
        apResultados = items; apIndice = -1;
        if (!items.length){
            $apDropdown.html('<li class="vacio">Sin coincidencias</li>').addClass('mostrar');
            return;
        }
        const html = items.map((p, i) => {
            const nombre = `${p.nombres} ${p.apellidos ?? ''}`.trim();
            const meta = [
                p.cargo   ? '<i class="bi bi-briefcase"></i> ' + p.cargo : '',
                p.ci      ? 'CI: ' + p.ci                                : '',
                p.celular ? '📱 ' + p.celular                            : ''
            ].filter(Boolean).join(' · ');
            return `
                <li data-i="${i}">
                    <div class="ac-nombre">${nombre}</div>
                    ${meta ? '<div class="ac-meta">' + meta + '</div>' : ''}
                </li>`;
        }).join('');
        $apDropdown.html(html).addClass('mostrar');
    }

    function apCerrar(){ $apDropdown.removeClass('mostrar'); apIndice = -1; }

    function apSeleccionar(item){
        const nombre = `${item.nombres} ${item.apellidos ?? ''}`.trim();
        $apInput.val(nombre);
        $apHidden.val(item.id);
        $apHint.html('<i class="bi bi-check-circle-fill"></i> Personal: <strong>' + nombre + '</strong>').addClass('sel');
        $btnLimpiarP.removeClass('d-none');
        apCerrar();
    }

    function apLimpiar(){
        $apInput.val('');
        $apHidden.val('');
        $apHint.text('Sin vincular (opcional)').removeClass('sel');
        $btnLimpiarP.addClass('d-none');
        apCerrar();
    }

    function apBuscar(q){
        $apHint.text('Buscando…').removeClass('sel');
        $.get(URL_BUSCAR_PERSONAL, { q })
            .done(list => {
                apRender(list);
                $apHint.text(list.length ? list.length + ' resultado(s)' : 'Sin coincidencias');
            })
            .fail(() => { $apHint.text('Error al buscar personal'); apCerrar(); });
    }

    // Precarga el personal al editar usuario (busca por id en el mismo endpoint)
    function apPrecargar(personalId){
        if (!personalId){ apLimpiar(); return; }
        $.get(URL_BUSCAR_PERSONAL, { id: personalId })
            .done(list => list && list.length ? apSeleccionar(list[0]) : apLimpiar())
            .fail(() => apLimpiar());
    }

    $apInput.on('input', function(){
        clearTimeout(apTimer);
        const q = this.value.trim();
        if ($apHidden.val()){
            $apHidden.val(''); $btnLimpiarP.addClass('d-none'); $apHint.removeClass('sel');
        }
        if (!q){ apCerrar(); $apHint.text('Sin vincular (opcional)'); return; }
        apTimer = setTimeout(() => apBuscar(q), 200);
    });
    $apInput.on('focus', function(){
        if (!this.value.trim() && !$apHidden.val()) apBuscar('');
        else if (apResultados.length) $apDropdown.addClass('mostrar');
    });
    $apInput.on('keydown', function(e){
        const items = $apDropdown.find('li[data-i]');
        if (!items.length) return;
        if (e.key === 'ArrowDown'){ e.preventDefault(); apIndice = Math.min(apIndice + 1, items.length - 1); }
        else if (e.key === 'ArrowUp'){ e.preventDefault(); apIndice = Math.max(apIndice - 1, 0); }
        else if (e.key === 'Enter'){ if (apIndice >= 0){ e.preventDefault(); apSeleccionar(apResultados[apIndice]); } return; }
        else if (e.key === 'Escape'){ apCerrar(); return; }
        else { return; }
        items.removeClass('activo').eq(apIndice).addClass('activo')[0]?.scrollIntoView({ block: 'nearest' });
    });
    $(document).on('mousedown', '#acPersonalDropdown li[data-i]', function(e){
        e.preventDefault();
        const i = +$(this).data('i');
        if (apResultados[i]) apSeleccionar(apResultados[i]);
    });
    $btnLimpiarP.on('click', apLimpiar);
    $(document).on('click', function(e){
        if (!$(e.target).closest('#acPersonal').length) apCerrar();
    });

    // ====== FORM ======
    function limpiar(){
        $('#frm')[0].reset(); $('#id').val('');
        $('.chk-rol').prop('checked',false);
        $('.is-invalid').removeClass('is-invalid');
        apLimpiar();
    }
    $('#btnNuevo').on('click', ()=>{ limpiar(); $('#tituloModal').text('Nuevo usuario'); $('#mdForm').modal('show'); });
    $(document).on('click','.btn-edit', function(){
        limpiar();
        $.get(URL+'/editar/'+$(this).data('id'), d=>{
            $('#id').val(d.id);
            $('#usuario').val(d.usuario); $('#email').val(d.email);
            (d.roles||[]).forEach(rid => $('#r-' + rid).prop('checked',true));
            apPrecargar(d.personal_id);
            $('#tituloModal').text('Editar usuario'); $('#mdForm').modal('show');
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
                    for(const k in e) $('[name="'+k.split('.')[0]+'"]').addClass('is-invalid').next('.invalid-feedback').text(e[k][0]);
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
