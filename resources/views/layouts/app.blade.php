<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="tab-id" content="{{ session('tab_id', '') }}">
    <meta name="just-logged-in" content="{{ session()->pull('just_logged_in', false) ? '1' : '0' }}">
    <meta name="logout-forzado-url" content="{{ route('logout.forzado') }}">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<div class="wrapper">
    @include('layouts.sidebar')

    <div class="contenido-principal">
        @include('layouts.navbar')

        <main class="contenido py-3 px-3 px-md-4">
            @yield('contenido')
        </main>

        <footer class="footer text-center small text-muted py-2">
            &copy; {{ date('Y') }} {{ config('app.name') }} · Todos los derechos reservados
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ========== SESIÓN POR PESTAÑA (tab-bound) ==========
    // Si esta pestaña no es donde se inició la sesión → forzar logout.
    (function () {
        const tabId      = document.querySelector('meta[name="tab-id"]')?.content || '';
        const justLogged = document.querySelector('meta[name="just-logged-in"]')?.content === '1';
        const logoutUrl  = document.querySelector('meta[name="logout-forzado-url"]')?.content;
        if (!tabId) return;

        const stored = sessionStorage.getItem('app_tab_id');

        if (justLogged) {
            // Primera carga tras login: anclar la sesión a esta pestaña
            sessionStorage.setItem('app_tab_id', tabId);
        } else if (stored !== tabId) {
            // Otra pestaña / sessionStorage perdido / pestaña reabierta → cerrar sesión
            window.location.replace(logoutUrl);
        }
    })();

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // ========== FILTROS DE INPUT POR data-tipo ==========
    // Uso: <input data-tipo="numero|decimal|letra|alfanumerico|usuario">
    $(document).on('input', 'input[data-tipo]', function () {
        const tipo = ($(this).data('tipo') || '').toString();
        let v = this.value;
        const ini = this.selectionStart;
        switch (tipo) {
            case 'numero':
                v = v.replace(/[^0-9]/g, '');
                break;
            case 'decimal':
                v = v.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
                break;
            case 'letra':
                v = v.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s\.\']/g, '');
                break;
            case 'alfanumerico':
                v = v.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.\-]/g, '');
                break;
            case 'usuario':
                v = v.replace(/[^a-zA-Z0-9._-]/g, '').toLowerCase();
                break;
        }
        if (this.value !== v) {
            this.value = v;
            try { this.setSelectionRange(ini - 1, ini - 1); } catch(e) {}
        }
    });
    // Bloquear pegado de contenido no válido (paste)
    $(document).on('paste', 'input[data-tipo]', function (e) {
        const tipo = $(this).data('tipo');
        const txt = (e.originalEvent.clipboardData || window.clipboardData).getData('text');
        const valido = ({
            numero:       /^[0-9]+$/,
            decimal:      /^[0-9]+(\.[0-9]+)?$/,
            letra:        /^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s\.\']+$/,
            alfanumerico: /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.\-]+$/,
            usuario:      /^[a-zA-Z0-9._-]+$/,
        })[tipo];
        if (valido && !valido.test(txt)) {
            e.preventDefault();
            notify.warn('El contenido pegado no es válido para este campo.');
        }
    });

    window.notify = {
        ok:   (m) => Swal.fire({icon:'success', title:'Éxito', text:m, timer:2000, showConfirmButton:false}),
        err:  (m) => Swal.fire({icon:'error',   title:'Error',  text:m}),
        warn: (m) => Swal.fire({icon:'warning', title:'Atención', text:m}),
        confirm: (m, t='¿Está seguro?') => Swal.fire({
            icon:'question', title:t, text:m,
            showCancelButton:true, confirmButtonText:'Sí, continuar', cancelButtonText:'Cancelar',
            confirmButtonColor:'#ea580c'
        })
    };

    window.dtSpanish = {
        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
    };

    // ====== SIDEBAR: colapsable (desktop) y mostrar/ocultar (mobile) ======
    const $sb = $('#sidebar');
    const $overlay = $('#sidebarOverlay');
    const esMobile = () => window.innerWidth < 768;

    // Restaurar estado del sidebar al cargar (desktop)
    if (!esMobile() && localStorage.getItem('sidebarColapsado') === '1') {
        $sb.addClass('colapsado');
    }

    // Restaurar secciones cerradas
    try {
        const cerradas = JSON.parse(localStorage.getItem('seccionesCerradas') || '[]');
        cerradas.forEach(id => $(`.menu-section[data-section="${id}"]`).addClass('cerrada'));
    } catch(e) {}

    // Botón toggle
    $('#btnSidebar').on('click', function () {
        if (esMobile()) {
            $sb.toggleClass('mostrar');
            $overlay.toggleClass('activo', $sb.hasClass('mostrar'));
        } else {
            $sb.toggleClass('colapsado');
            localStorage.setItem('sidebarColapsado', $sb.hasClass('colapsado') ? '1' : '0');
        }
    });

    // Click en overlay cierra el sidebar (mobile)
    $overlay.on('click', function () {
        $sb.removeClass('mostrar');
        $(this).removeClass('activo');
    });

    // Toggle de cada sección
    $(document).on('click', '.menu-section-header', function () {
        // En modo mini de desktop no permitimos colapsar secciones (no se ven)
        if (!esMobile() && $sb.hasClass('colapsado')) return;

        const $section = $(this).closest('.menu-section');
        $section.toggleClass('cerrada');

        const id = $section.data('section');
        if (!id) return;
        try {
            const cerradas = JSON.parse(localStorage.getItem('seccionesCerradas') || '[]');
            const idx = cerradas.indexOf(id);
            if ($section.hasClass('cerrada') && idx < 0) cerradas.push(id);
            if (!$section.hasClass('cerrada') && idx >= 0) cerradas.splice(idx, 1);
            localStorage.setItem('seccionesCerradas', JSON.stringify(cerradas));
        } catch(e) {}
    });

    // Al cambiar tamaño de ventana, ajustar
    let resizeTimer;
    $(window).on('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            if (esMobile()) {
                $sb.removeClass('colapsado');
            } else {
                $sb.removeClass('mostrar');
                $overlay.removeClass('activo');
                if (localStorage.getItem('sidebarColapsado') === '1') $sb.addClass('colapsado');
            }
        }, 120);
    });
</script>
@stack('scripts')
</body>
</html>
