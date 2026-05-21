<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\MetodoPagoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));
Route::get('/login',  [LoginController::class, 'mostrar'])->name('login');
Route::post('/login', [LoginController::class, 'ingresar'])->name('login.ingresar');
Route::post('/logout', [LoginController::class, 'salir'])->name('logout');
Route::get('/logout-forzado', [LoginController::class, 'forzarSalida'])->name('logout.forzado');

Route::middleware(['auth', 'activo'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permiso:ver_dashboard')->name('dashboard');

    // Perfil — disponible para todo usuario autenticado
    Route::prefix('perfil')->name('perfil.')->group(function () {
        Route::get('/',            [PerfilController::class, 'index'])->name('index');
        Route::post('/actualizar', [PerfilController::class, 'actualizar'])->name('actualizar');
        Route::post('/password',   [PerfilController::class, 'cambiarPassword'])->name('password');
    });

    // Endpoint de búsqueda de personal: accesible para autocompletes desde
    // otros módulos (ej. creación de usuarios). Solo requiere autenticación.
    Route::get('/personal/buscar', [PersonalController::class, 'buscar'])->name('personal.buscar');

    Route::prefix('personal')->name('personal.')->middleware('permiso:ver_personal')->group(function () {
        Route::get('/',                     [PersonalController::class, 'listar'])->name('listar');
        Route::get('/datatable',            [PersonalController::class, 'datatable'])->name('datatable');
        Route::post('/guardar',             [PersonalController::class, 'guardar'])->name('guardar');
        Route::get('/mostrar/{id}',         [PersonalController::class, 'mostrar'])->name('mostrar');
        Route::get('/editar/{id}',          [PersonalController::class, 'editar'])->name('editar');
        Route::post('/actualizar/{id}',     [PersonalController::class, 'actualizar'])->name('actualizar');
        Route::post('/cambiar-estado/{id}', [PersonalController::class, 'cambiarEstado'])->name('cambiar-estado');
        Route::post('/eliminar/{id}',       [PersonalController::class, 'eliminar'])->name('eliminar');
    });

    Route::prefix('usuarios')->name('usuarios.')->middleware('permiso:ver_usuarios')->group(function () {
        Route::get('/',                     [UsuarioController::class, 'listar'])->name('listar');
        Route::get('/datatable',            [UsuarioController::class, 'datatable'])->name('datatable');
        Route::post('/guardar',             [UsuarioController::class, 'guardar'])->name('guardar');
        Route::get('/mostrar/{id}',         [UsuarioController::class, 'mostrar'])->name('mostrar');
        Route::get('/editar/{id}',          [UsuarioController::class, 'editar'])->name('editar');
        Route::post('/actualizar/{id}',     [UsuarioController::class, 'actualizar'])->name('actualizar');
        Route::post('/cambiar-estado/{id}', [UsuarioController::class, 'cambiarEstado'])->name('cambiar-estado');
        Route::post('/eliminar/{id}',       [UsuarioController::class, 'eliminar'])->name('eliminar');
    });

    Route::prefix('roles')->name('roles.')->middleware('permiso:ver_roles')->group(function () {
        Route::get('/',                     [RolController::class, 'listar'])->name('listar');
        Route::get('/datatable',            [RolController::class, 'datatable'])->name('datatable');
        Route::post('/guardar',             [RolController::class, 'guardar'])->name('guardar');
        Route::get('/mostrar/{id}',         [RolController::class, 'mostrar'])->name('mostrar');
        Route::get('/editar/{id}',          [RolController::class, 'editar'])->name('editar');
        Route::post('/actualizar/{id}',     [RolController::class, 'actualizar'])->name('actualizar');
        Route::post('/cambiar-estado/{id}', [RolController::class, 'cambiarEstado'])->name('cambiar-estado');
        Route::post('/eliminar/{id}',       [RolController::class, 'eliminar'])->name('eliminar');
    });

    Route::prefix('permisos')->name('permisos.')->middleware('permiso:ver_permisos')->group(function () {
        Route::get('/',                     [PermisoController::class, 'listar'])->name('listar');
        Route::get('/datatable',            [PermisoController::class, 'datatable'])->name('datatable');
        Route::post('/guardar',             [PermisoController::class, 'guardar'])->name('guardar');
        Route::get('/mostrar/{id}',         [PermisoController::class, 'mostrar'])->name('mostrar');
        Route::get('/editar/{id}',          [PermisoController::class, 'editar'])->name('editar');
        Route::post('/actualizar/{id}',     [PermisoController::class, 'actualizar'])->name('actualizar');
        Route::post('/cambiar-estado/{id}', [PermisoController::class, 'cambiarEstado'])->name('cambiar-estado');
        Route::post('/eliminar/{id}',       [PermisoController::class, 'eliminar'])->name('eliminar');
    });

    Route::prefix('clientes')->name('clientes.')->middleware('permiso:ver_clientes')->group(function () {
        Route::get('/',                     [ClienteController::class, 'listar'])->name('listar');
        Route::get('/datatable',            [ClienteController::class, 'datatable'])->name('datatable');
        Route::get('/buscar',               [ClienteController::class, 'buscar'])->name('buscar');
        Route::post('/guardar',             [ClienteController::class, 'guardar'])->name('guardar');
        Route::get('/mostrar/{id}',         [ClienteController::class, 'mostrar'])->name('mostrar');
        Route::get('/editar/{id}',          [ClienteController::class, 'editar'])->name('editar');
        Route::post('/actualizar/{id}',     [ClienteController::class, 'actualizar'])->name('actualizar');
        Route::post('/cambiar-estado/{id}', [ClienteController::class, 'cambiarEstado'])->name('cambiar-estado');
        Route::post('/eliminar/{id}',       [ClienteController::class, 'eliminar'])->name('eliminar');
    });

    Route::prefix('categorias')->name('categorias.')->middleware('permiso:ver_categorias')->group(function () {
        Route::get('/',                     [CategoriaController::class, 'listar'])->name('listar');
        Route::get('/datatable',            [CategoriaController::class, 'datatable'])->name('datatable');
        Route::post('/guardar',             [CategoriaController::class, 'guardar'])->name('guardar');
        Route::get('/mostrar/{id}',         [CategoriaController::class, 'mostrar'])->name('mostrar');
        Route::get('/editar/{id}',          [CategoriaController::class, 'editar'])->name('editar');
        Route::post('/actualizar/{id}',     [CategoriaController::class, 'actualizar'])->name('actualizar');
        Route::post('/cambiar-estado/{id}', [CategoriaController::class, 'cambiarEstado'])->name('cambiar-estado');
        Route::post('/eliminar/{id}',       [CategoriaController::class, 'eliminar'])->name('eliminar');
    });

    Route::prefix('productos')->name('productos.')->middleware('permiso:ver_productos')->group(function () {
        Route::get('/',                     [ProductoController::class, 'listar'])->name('listar');
        Route::get('/datatable',            [ProductoController::class, 'datatable'])->name('datatable');
        Route::get('/buscar',               [ProductoController::class, 'buscar'])->name('buscar');
        Route::post('/guardar',             [ProductoController::class, 'guardar'])->name('guardar');
        Route::get('/mostrar/{id}',         [ProductoController::class, 'mostrar'])->name('mostrar');
        Route::get('/editar/{id}',          [ProductoController::class, 'editar'])->name('editar');
        Route::post('/actualizar/{id}',     [ProductoController::class, 'actualizar'])->name('actualizar');
        Route::post('/cambiar-estado/{id}', [ProductoController::class, 'cambiarEstado'])->name('cambiar-estado');
        Route::post('/eliminar/{id}',       [ProductoController::class, 'eliminar'])->name('eliminar');
    });

    Route::prefix('metodos-pago')->name('metodos-pago.')->middleware('permiso:ver_metodos_pago')->group(function () {
        Route::get('/',                     [MetodoPagoController::class, 'listar'])->name('listar');
        Route::get('/datatable',            [MetodoPagoController::class, 'datatable'])->name('datatable');
        Route::post('/guardar',             [MetodoPagoController::class, 'guardar'])->name('guardar');
        Route::get('/mostrar/{id}',         [MetodoPagoController::class, 'mostrar'])->name('mostrar');
        Route::get('/editar/{id}',          [MetodoPagoController::class, 'editar'])->name('editar');
        Route::post('/actualizar/{id}',     [MetodoPagoController::class, 'actualizar'])->name('actualizar');
        Route::post('/cambiar-estado/{id}', [MetodoPagoController::class, 'cambiarEstado'])->name('cambiar-estado');
        Route::post('/eliminar/{id}',       [MetodoPagoController::class, 'eliminar'])->name('eliminar');
    });

    // Ventas: "Nueva venta" e "Historial" son dos entradas distintas en el menú
    Route::prefix('ventas')->name('ventas.')->group(function () {
        Route::get('/',             [VentaController::class, 'listar'])->middleware('permiso:ver_ventas')->name('listar');
        Route::get('/datatable',    [VentaController::class, 'datatable'])->middleware('permiso:ver_ventas')->name('datatable');
        Route::get('/mostrar/{id}', [VentaController::class, 'mostrar'])->middleware('permiso:ver_ventas')->name('mostrar');
        Route::get('/ticket/{id}',  [VentaController::class, 'ticket'])->middleware('permiso:ver_ventas')->name('ticket');
        Route::post('/anular/{id}', [VentaController::class, 'anular'])->middleware('permiso:ver_ventas')->name('anular');

        Route::get('/nueva',        [VentaController::class, 'nueva'])->middleware('permiso:crear_ventas')->name('nueva');
        Route::post('/guardar',     [VentaController::class, 'guardar'])->middleware('permiso:crear_ventas')->name('guardar');
    });

    Route::prefix('caja')->name('caja.')->middleware('permiso:ver_caja')->group(function () {
        Route::get('/',                 [CajaController::class, 'index'])->name('index');
        Route::get('/datatable',        [CajaController::class, 'datatable'])->name('datatable');
        Route::post('/abrir',           [CajaController::class, 'abrir'])->name('abrir');
        Route::post('/cerrar/{id}',     [CajaController::class, 'cerrar'])->name('cerrar');
        Route::post('/movimiento/{id}', [CajaController::class, 'movimiento'])->name('movimiento');
        Route::get('/movimientos/{id}', [CajaController::class, 'movimientos'])->name('movimientos');
        Route::get('/mostrar/{id}',     [CajaController::class, 'mostrar'])->name('mostrar');
    });

    Route::prefix('delivery')->name('delivery.')->middleware('permiso:ver_delivery')->group(function () {
        Route::get('/',                     [DeliveryController::class, 'listar'])->name('listar');
        Route::get('/datatable',            [DeliveryController::class, 'datatable'])->name('datatable');
        Route::get('/mostrar/{id}',         [DeliveryController::class, 'mostrar'])->name('mostrar');
        Route::get('/editar/{id}',          [DeliveryController::class, 'editar'])->name('editar');
        Route::post('/actualizar/{id}',     [DeliveryController::class, 'actualizar'])->name('actualizar');
        Route::post('/cambiar-estado/{id}', [DeliveryController::class, 'cambiarEstado'])->name('cambiar-estado');
    });

    Route::prefix('reportes')->name('reportes.')->middleware('permiso:ver_reportes')->group(function () {
        Route::get('/', [ReporteController::class, 'index'])->name('index');

        // Ventas
        Route::get('/ventas',       [ReporteController::class, 'ventas'])->name('ventas');
        Route::get('/ventas/pdf',   [ReporteController::class, 'ventasPdf'])->name('ventas.pdf');
        Route::get('/ventas/excel', [ReporteController::class, 'ventasExcel'])->name('ventas.excel');

        // Productos
        Route::get('/productos',       [ReporteController::class, 'productos'])->name('productos');
        Route::get('/productos/pdf',   [ReporteController::class, 'productosPdf'])->name('productos.pdf');
        Route::get('/productos/excel', [ReporteController::class, 'productosExcel'])->name('productos.excel');

        // Caja
        Route::get('/caja',       [ReporteController::class, 'caja'])->name('caja');
        Route::get('/caja/pdf',   [ReporteController::class, 'cajaPdf'])->name('caja.pdf');
        Route::get('/caja/excel', [ReporteController::class, 'cajaExcel'])->name('caja.excel');

        // Delivery
        Route::get('/delivery',       [ReporteController::class, 'delivery'])->name('delivery');
        Route::get('/delivery/pdf',   [ReporteController::class, 'deliveryPdf'])->name('delivery.pdf');
        Route::get('/delivery/excel', [ReporteController::class, 'deliveryExcel'])->name('delivery.excel');
    });
});
