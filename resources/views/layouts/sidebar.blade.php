<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-circle"><i class="bi bi-bag-heart-fill"></i></div>
        <div class="brand-text">
            <div class="brand-name">{{ config('app.name') }}</div>
            <small class="text-light opacity-75">Sistema POS</small>
        </div>
    </div>

    <ul class="sidebar-menu">

        @permiso('ver_dashboard')
        <li>
            <a href="{{ route('dashboard') }}" data-tooltip="Dashboard"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> <span class="label">Dashboard</span>
            </a>
        </li>
        @endpermiso

        @permisoCualquiera('ver_usuarios','ver_roles','ver_permisos')
        <li class="menu-section" data-section="seguridad">
            <div class="menu-section-header">
                <span>Seguridad</span><i class="bi bi-chevron-down chevron"></i>
            </div>
            <ul class="menu-section-items">
                @permiso('ver_usuarios')
                <li><a href="{{ route('usuarios.listar') }}" data-tooltip="Usuarios"
                       class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> <span class="label">Usuarios</span></a></li>
                @endpermiso
                @permiso('ver_roles')
                <li><a href="{{ route('roles.listar') }}" data-tooltip="Roles"
                       class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock"></i> <span class="label">Roles</span></a></li>
                @endpermiso
                @permiso('ver_permisos')
                <li><a href="{{ route('permisos.listar') }}" data-tooltip="Permisos"
                       class="nav-link {{ request()->routeIs('permisos.*') ? 'active' : '' }}">
                    <i class="bi bi-key"></i> <span class="label">Permisos</span></a></li>
                @endpermiso
            </ul>
        </li>
        @endpermisoCualquiera

        @permiso('ver_personal')
        <li class="menu-section" data-section="personal">
            <div class="menu-section-header">
                <span>Personal</span><i class="bi bi-chevron-down chevron"></i>
            </div>
            <ul class="menu-section-items">
                <li><a href="{{ route('personal.listar') }}" data-tooltip="Personal"
                       class="nav-link {{ request()->routeIs('personal.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> <span class="label">Personal</span></a></li>
            </ul>
        </li>
        @endpermiso

        @permiso('ver_clientes')
        <li class="menu-section" data-section="clientes">
            <div class="menu-section-header">
                <span>Clientes</span><i class="bi bi-chevron-down chevron"></i>
            </div>
            <ul class="menu-section-items">
                <li><a href="{{ route('clientes.listar') }}" data-tooltip="Clientes"
                       class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                    <i class="bi bi-person-vcard"></i> <span class="label">Clientes</span></a></li>
            </ul>
        </li>
        @endpermiso

        @permisoCualquiera('ver_categorias','ver_productos','ver_metodos_pago')
        <li class="menu-section" data-section="productos">
            <div class="menu-section-header">
                <span>Productos</span><i class="bi bi-chevron-down chevron"></i>
            </div>
            <ul class="menu-section-items">
                @permiso('ver_categorias')
                <li><a href="{{ route('categorias.listar') }}" data-tooltip="Categorías"
                       class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> <span class="label">Categorías</span></a></li>
                @endpermiso
                @permiso('ver_productos')
                <li><a href="{{ route('productos.listar') }}" data-tooltip="Productos"
                       class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> <span class="label">Productos</span></a></li>
                @endpermiso
                @permiso('ver_metodos_pago')
                <li><a href="{{ route('metodos-pago.listar') }}" data-tooltip="Métodos de pago"
                       class="nav-link {{ request()->routeIs('metodos-pago.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i> <span class="label">Métodos de pago</span></a></li>
                @endpermiso
            </ul>
        </li>
        @endpermisoCualquiera

        @permisoCualquiera('ver_ventas','crear_ventas')
        <li class="menu-section" data-section="ventas">
            <div class="menu-section-header">
                <span>Ventas</span><i class="bi bi-chevron-down chevron"></i>
            </div>
            <ul class="menu-section-items">
                @permiso('crear_ventas')
                <li><a href="{{ route('ventas.nueva') }}" data-tooltip="Nueva venta"
                       class="nav-link {{ request()->routeIs('ventas.nueva') ? 'active' : '' }}">
                    <i class="bi bi-cart-plus"></i> <span class="label">Nueva venta</span></a></li>
                @endpermiso
                @permiso('ver_ventas')
                <li><a href="{{ route('ventas.listar') }}" data-tooltip="Historial"
                       class="nav-link {{ request()->routeIs('ventas.listar') || request()->routeIs('ventas.mostrar') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> <span class="label">Historial</span></a></li>
                @endpermiso
            </ul>
        </li>
        @endpermisoCualquiera

        @permiso('ver_caja')
        <li class="menu-section" data-section="caja">
            <div class="menu-section-header">
                <span>Caja</span><i class="bi bi-chevron-down chevron"></i>
            </div>
            <ul class="menu-section-items">
                <li><a href="{{ route('caja.index') }}" data-tooltip="Caja"
                       class="nav-link {{ request()->routeIs('caja.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i> <span class="label">Apertura / Cierre</span></a></li>
            </ul>
        </li>
        @endpermiso

        @permiso('ver_delivery')
        <li class="menu-section" data-section="delivery">
            <div class="menu-section-header">
                <span>Delivery</span><i class="bi bi-chevron-down chevron"></i>
            </div>
            <ul class="menu-section-items">
                <li><a href="{{ route('delivery.listar') }}" data-tooltip="Delivery"
                       class="nav-link {{ request()->routeIs('delivery.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> <span class="label">Delivery</span></a></li>
            </ul>
        </li>
        @endpermiso

        @permiso('ver_reportes')
        <li class="menu-section" data-section="reportes">
            <div class="menu-section-header">
                <span>Reportes</span><i class="bi bi-chevron-down chevron"></i>
            </div>
            <ul class="menu-section-items">
                <li><a href="{{ route('reportes.index') }}" data-tooltip="Reportes"
                       class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i> <span class="label">Reportes</span></a></li>
            </ul>
        </li>
        @endpermiso

        <li class="menu-section" data-section="config">
            <div class="menu-section-header">
                <span>Configuración</span><i class="bi bi-chevron-down chevron"></i>
            </div>
            <ul class="menu-section-items">
                <li><a href="{{ route('perfil.index') }}" data-tooltip="Mi perfil"
                       class="nav-link {{ request()->routeIs('perfil.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> <span class="label">Mi perfil</span></a></li>
            </ul>
        </li>
    </ul>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
