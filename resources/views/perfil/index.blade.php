@extends('layouts.app')
@section('titulo', 'Mi perfil')

@section('contenido')
<h4 class="mb-3"><i class="bi bi-person-gear me-1"></i> Mi perfil</h4>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="avatar-circle mx-auto mb-2" style="width:80px;height:80px;font-size:32px;">{{ strtoupper(substr($u->usuario,0,1)) }}</div>
                <h5 class="mb-0">{{ $u->personal?->nombre_completo ?? $u->usuario }}</h5>
                <p class="text-muted small">{{ $u->email }}</p>
                <p>
                    @foreach($u->roles as $r)
                        <span class="badge bg-primario">{{ $r->nombre }}</span>
                    @endforeach
                </p>
                @if($u->ultimo_login)
                <p class="small text-muted">Último ingreso: {{ $u->ultimo_login->format('d/m/Y H:i') }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i> Datos de contacto</div>
            <div class="card-body">
                <form id="frmDatos">@csrf
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Correo *</label>
                            <input type="email" name="email" id="email" class="form-control"
                                   value="{{ $u->email }}" placeholder="ejemplo@correo.com" maxlength="150" required>
                            <div class="invalid-feedback"></div></div>
                        <div class="col-md-6"><label class="form-label">Celular</label>
                            <input type="text" name="celular" id="celular" class="form-control"
                                   data-tipo="numero" maxlength="15" inputmode="numeric"
                                   value="{{ $u->personal?->celular }}" placeholder="Ej: 71234567">
                            <div class="invalid-feedback"></div></div>
                    </div>
                    <div class="mt-3 text-end"><button class="btn btn-primario"><i class="bi bi-check2"></i> Actualizar datos</button></div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-key me-1"></i> Cambiar contraseña</div>
            <div class="card-body">
                <form id="frmPwd">@csrf
                    <div class="row g-3">
                        <div class="col-md-12"><label class="form-label">Contraseña actual *</label>
                            <input type="password" name="password_actual" class="form-control"
                                   placeholder="Ingrese su contraseña actual" required>
                            <div class="invalid-feedback"></div></div>
                        <div class="col-md-6"><label class="form-label">Nueva contraseña *</label>
                            <input type="password" name="password_nuevo" class="form-control"
                                   placeholder="Mínimo 6 caracteres" required minlength="6" maxlength="60">
                            <div class="invalid-feedback"></div></div>
                        <div class="col-md-6"><label class="form-label">Confirmar *</label>
                            <input type="password" name="password_confirm" class="form-control"
                                   placeholder="Repita la nueva contraseña" required minlength="6" maxlength="60">
                            <div class="invalid-feedback"></div></div>
                    </div>
                    <div class="mt-3 text-end"><button class="btn btn-primario"><i class="bi bi-shield-check"></i> Cambiar contraseña</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    function manejarErrores(xhr, frm){
        $(frm).find('.is-invalid').removeClass('is-invalid');
        if (xhr.status===422) {
            const e = xhr.responseJSON.errors || {};
            for(const k in e) $(frm).find('[name="'+k+'"]').addClass('is-invalid').next('.invalid-feedback').text(e[k][0]);
        } else notify.err(xhr.responseJSON?.mensaje || 'Error.');
    }
    $('#frmDatos').on('submit', function(e){
        e.preventDefault();
        $.post("{{ route('perfil.actualizar') }}", $(this).serialize())
            .done(r => notify.ok(r.mensaje))
            .fail(xhr => manejarErrores(xhr, this));
    });
    $('#frmPwd').on('submit', function(e){
        e.preventDefault();
        $.post("{{ route('perfil.password') }}", $(this).serialize())
            .done(r => { notify.ok(r.mensaje); this.reset(); })
            .fail(xhr => manejarErrores(xhr, this));
    });
});
</script>
@endpush
