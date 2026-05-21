<nav class="navbar navbar-light bg-white border-bottom navbar-superior px-3 px-md-4">
    <button class="btn" id="btnSidebar" title="Mostrar / ocultar menú">
        <i class="bi bi-list fs-4"></i>
    </button>
    <div class="d-none d-md-block fw-semibold text-secondary ms-2">@yield('titulo', 'Inicio')</div>

    <div class="ms-auto d-flex align-items-center gap-3">
        @php $u = auth()->user(); @endphp
        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <span class="avatar-circle">{{ strtoupper(substr($u->usuario, 0, 1)) }}</span>
                <span class="d-none d-sm-inline">{{ $u->personal?->nombre_completo ?? $u->usuario }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li><span class="dropdown-item-text small text-muted">{{ $u->email }}</span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('perfil.index') }}"><i class="bi bi-person me-2"></i> Mi perfil</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Cerrar sesión</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
