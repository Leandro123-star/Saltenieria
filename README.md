# 🥟 Salteñería — Sistema POS

Sistema web completo para gestión de salteñería: ventas, caja, delivery, productos, clientes, reportes y seguridad por roles.

---

## 🛠️ Stack tecnológico

| Capa | Tecnología |
|---|---|
| Backend | **Laravel 12** + PHP 8.3 |
| Base de datos | **MySQL 8** |
| Frontend | Blade · Bootstrap 5 · jQuery · DataTables · SweetAlert2 · Bootstrap Icons |
| Exportación | **dompdf** (PDF) · **SimpleXLSXGen** (Excel) |
| Patrón | MVC clásico (sin Breeze, Jetstream, Livewire, Inertia, Vue ni React) |
| Comunicación | AJAX + modales Bootstrap |

> Todos los assets de frontend se sirven por CDN — no requiere build de Vite ni npm.

---

## 📦 Dependencias Composer

Las dependencias están en `composer.json`, por lo que `composer install` las trae automáticamente. Para referencia rápida:

| Paquete | Versión | Uso |
|---|---|---|
| `laravel/framework` | ^12.0 | Core del sistema |
| `barryvdh/laravel-dompdf` | ^3.1 | Generación de PDF (reportes) |
| `shuchkin/simplexlsxgen` | ^1.5 | Generación de archivos `.xlsx` (Excel) — ligero, sin PhpSpreadsheet |

### Si las dependencias no estuvieran instaladas

```powershell
# Reinstala todo lo de composer.json
composer install

# O instala manualmente las de exportación
composer require barryvdh/laravel-dompdf
composer require shuchkin/simplexlsxgen
```

---

## 🚀 Arranque rápido

### Requisitos
- PHP 8.3+ (con extensiones: `mbstring`, `pdo_mysql`, `gd`, `zip`)
- MySQL 8 (recomendado Laragon)
- Composer 2.x

### Instalación

```powershell
# 1. Instalar dependencias PHP (incluye dompdf y SimpleXLSXGen)
composer install

# 2. Crear la base de datos (si aún no existe)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS saltenieria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. Ejecutar migraciones + seeders (todo de un golpe)
php artisan migrate:fresh --seed

# 4. Arrancar el servidor
php artisan serve
```

Abrir en el navegador: **http://127.0.0.1:8000**

---

## 👥 Usuarios demo (para loguearse)

**Contraseña común para todos: `12345678`**
Puedes ingresar indistintamente con el **nombre de usuario** o el **correo**.

| Usuario | Email | Rol | Acceso |
|---|---|---|---|
| `admin` | admin@saltenieria.com | Administrador | Todos los módulos |
| `jorge` | jorge@saltenieria.com | Administrador | Todos los módulos |
| `carlos` | carlos@saltenieria.com | Cajero | Dashboard, Clientes, Productos, Ventas, Caja, Delivery |
| `laura` | laura@saltenieria.com | Cajero | Dashboard, Clientes, Productos, Ventas, Caja, Delivery |
| `pedro` | pedro@saltenieria.com | Repartidor | Dashboard, Delivery |
| `maria` | maria@saltenieria.com | Repartidor | Dashboard, Delivery |

### Qué ve cada rol al loguearse

- **Administrador** → todos los módulos del sidebar (acceso total).
- **Cajero** → Dashboard, Clientes, Productos, Ventas (POS + Historial), Caja, Delivery.
- **Repartidor** → Dashboard, Delivery (solo lo necesario para entregar pedidos).

> 💡 **Tip para probar:** loguéate primero con `pedro` (solo verás 3 entradas en el menú) y luego con `admin` (verás todas). Esto demuestra que el middleware `permiso:ver_X` y el sidebar dinámico funcionan correctamente.

---

## 🔐 Sistema de permisos

**14 permisos, uno por entrada del menú lateral.** Si el rol tiene acceso a una vista, puede operar todo dentro (crear/editar/eliminar). No hay granularidad CRUD por módulo.

| Módulo | Permiso |
|---|---|
| Dashboard | `ver_dashboard` |
| Seguridad | `ver_usuarios`, `ver_roles`, `ver_permisos` |
| Personal | `ver_personal` |
| Clientes | `ver_clientes` |
| Productos | `ver_categorias`, `ver_productos` |
| Pagos | `ver_metodos_pago` |
| Ventas | `crear_ventas` (POS), `ver_ventas` (historial + anular) |
| Caja | `ver_caja` |
| Delivery | `ver_delivery` |
| Reportes | `ver_reportes` |

### Roles predefinidos

- **Administrador** → 14 permisos (todo)
- **Cajero** → 7 permisos (Dashboard, Clientes, Productos, Ventas, Caja, Delivery)
- **Repartidor** → 2 permisos (Dashboard, Delivery)

---

## 📦 Datos demo cargados

Al ejecutar `php artisan migrate:fresh --seed`:

| Tabla | Registros |
|---|---|
| Personal | 7 (admin + 6 demo) |
| Usuarios | 6 (admin + 5 demo) |
| Clientes | 12 |
| Categorías | 3 (Salteñas, Bebidas, Combos) |
| Productos | 6 |
| Métodos de pago | 3 (Efectivo, QR, Transferencia) |
| Cajas | 2 cerradas con movimientos |
| Movimientos caja | ≈29 |
| Ventas | 25 distribuidas en los últimos 3 días |
| Detalles de venta | ≈58 |
| Pagos | ≈30 |
| Deliveries | ≈4 (mezcla pendiente / en camino / entregado) |

---

## 🗄️ Estructura de base de datos

16 tablas con auditoría personalizada (sin `created_at`/`updated_at`/`deleted_at` de Laravel).

Cada tabla principal tiene:
- `activo` (boolean)
- `creado_por` + `creado_el`
- `modificado_por` + `modificado_el`
- `eliminado_por` + `eliminado_el` (eliminado lógico)

### Tablas

1. **personal** — empleados, repartidores, cocineros
2. **usuarios** — credenciales de login (vinculadas a personal)
3. **roles** — perfiles de acceso
4. **permisos** — capacidades por vista
5. **usuario_rol** — pivot usuarios ↔ roles
6. **rol_permiso** — pivot roles ↔ permisos
7. **clientes** — directorio de clientes
8. **categorias** — categorías de productos
9. **productos** — catálogo (precio, stock diario, disponibilidad)
10. **metodos_pago** — efectivo, QR, transferencia
11. **cajas** — apertura/cierre por usuario
12. **movimientos_caja** — ingresos/egresos
13. **ventas** — encabezado de venta
14. **detalle_venta** — líneas de productos vendidos
15. **pagos** — uno o varios métodos por venta (split)
16. **delivery** — entregas a domicilio

---

## 📂 Módulos del sistema

### 🏠 Dashboard
KPIs del día: ventas totales, tickets, clientes, estado de caja, top productos, ventas por método de pago, últimas ventas.

### 🛡️ Seguridad
- **Usuarios** — CRUD con vinculación a personal y asignación de roles
- **Roles** — CRUD con asignación de permisos agrupada por módulo (con toggle "marcar todo el módulo")
- **Permisos** — CRUD (uso interno, normalmente no se modifica)

### 👤 Personal, Clientes
CRUD completos con DataTables, modales, validaciones AJAX y SweetAlert2.

### 📦 Productos
- **Categorías** — CRUD simple
- **Productos** — CRUD con categoría, precio, stock diario, flag disponible
- **Métodos de pago** — CRUD simple

### 💵 Ventas (POS)
- **Nueva venta** (`/ventas/nueva`) — interfaz tipo POS:
  - Grilla de productos filtrable por categoría y búsqueda en vivo
  - Carrito dinámico (agregar, modificar cantidad, eliminar)
  - Cliente opcional (búsqueda AJAX)
  - Tipos: local · para_llevar · delivery (con dirección)
  - Descuento manual
  - Pagos múltiples (split por método)
  - Validación de stock + caja abierta obligatoria
  - Al guardar: registra venta, detalle, pagos, descuenta stock, mueve caja y crea delivery si aplica
- **Historial** — DataTable con filtros (fechas, estado), ver detalle, ticket imprimible, anular (devuelve stock)

### 🏦 Caja
- Abrir / cerrar caja por usuario
- Una sola caja abierta a la vez por usuario
- Registrar ingresos y egresos manuales
- Historial completo de cajas
- Movimientos por caja con badge en tiempo real

### 🚚 Delivery
- Listado con repartidor, dirección, costo de envío
- Cambio de estado inline: pendiente → en_camino → entregado → cancelado
- Fechas de salida/entrega se setean automáticamente
- Edición de dirección/repartidor/costo

### 📊 Reportes
- Reporte de ventas (filtros: fecha, estado, usuario, cliente)
- Productos más vendidos
- Reporte de cajas
- Reporte de delivery
- Todos imprimibles vía `window.print()`

### 👨 Mi perfil
- Ver datos del usuario y roles
- Actualizar email y celular
- Cambiar contraseña (requiere actual)

---

## 🎨 UI / UX

- **Sidebar colapsable** — botón ☰ alterna entre expandido (260px) y mini (72px solo iconos con tooltips). Estado persistente en `localStorage`.
- **Secciones del menú expandibles** — cada grupo (Seguridad, Productos, Ventas...) se contrae/expande. Estado persistente.
- **Responsive** — en mobile el sidebar se oculta con overlay; tap fuera lo cierra.
- **Botones de acciones** separados, con sombra y hover-lift.
- **DataTables** en español con responsive.
- **SweetAlert2** para confirmaciones y notificaciones.

---

## 📝 Convenciones del proyecto

### Controladores (métodos en español)
```php
listar()           // GET listado
guardar()          // POST crear
mostrar($id)       // GET ver
editar($id)        // GET datos para editar
actualizar($id)    // POST actualizar
cambiarEstado($id) // POST toggle activo
eliminar($id)      // POST eliminar lógico
```

### Rutas (URLs en español)
```php
Route::get ('/clientes',                    [..., 'listar']);
Route::post('/clientes/guardar',            [..., 'guardar']);
Route::get ('/clientes/mostrar/{id}',       [..., 'mostrar']);
Route::post('/clientes/actualizar/{id}',    [..., 'actualizar']);
Route::post('/clientes/cambiar-estado/{id}',[..., 'cambiarEstado']);
Route::post('/clientes/eliminar/{id}',      [..., 'eliminar']);
```

### Eliminado lógico
- **Nunca** se borra físicamente.
- Al eliminar: `activo = 0`, `eliminado_por = user_id`, `eliminado_el = now()`.
- Listados filtran `WHERE eliminado_el IS NULL` mediante el scope `noEliminados()`.

### Trait `Auditable`
Aplicado a todos los modelos principales. Aporta:
- Auto-completa `creado_por/el` al crear
- Auto-completa `modificado_por/el` al actualizar
- Scopes `noEliminados()` y `activos()`
- Método `eliminarLogico()`

### FormRequests
Validaciones por modelo (`ClienteRequest`, `PersonalRequest`, etc.) con mensajes en español.

---

## 🧰 Comandos útiles

```powershell
# Resetear todo (borra DB y vuelve a poblar)
php artisan migrate:fresh --seed

# Re-seed sin migrar
php artisan db:seed

# Ejecutar un seeder específico
php artisan db:seed --class=VentasDemoSeeder

# Limpiar caches
php artisan view:clear
php artisan config:clear
php artisan route:clear

# Ver todas las rutas
php artisan route:list

# Tinker (REPL)
php artisan tinker

# Arrancar servidor
php artisan serve
```

---

## 📁 Estructura de archivos clave

```
saltenieria/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # 15 controllers (CRUDs + POS + Caja + Delivery + Reportes)
│   │   ├── Middleware/
│   │   │   ├── VerificarPermiso.php   # 'permiso:ver_X'
│   │   │   └── UsuarioActivo.php      # bloquea usuarios inactivos
│   │   └── Requests/          # 7 FormRequests con validación en español
│   ├── Models/                # 13 modelos Eloquent con relaciones
│   ├── Providers/
│   │   └── AppServiceProvider.php   # registra @permiso y @permisoCualquiera
│   └── Traits/
│       └── Auditable.php      # auditoría + eliminado lógico
├── database/
│   ├── migrations/            # 16 tablas
│   └── seeders/               # núcleo + demo
│       ├── PermisosSeeder.php
│       ├── RolesSeeder.php
│       ├── UsuariosSeeder.php          # admin
│       ├── MetodosPagoSeeder.php
│       ├── CatalogoSeeder.php
│       ├── PersonalDemoSeeder.php      # 6 empleados
│       ├── UsuariosDemoSeeder.php      # 5 logins demo
│       ├── ClientesDemoSeeder.php      # 12 clientes
│       ├── CajasDemoSeeder.php         # 2 cajas cerradas
│       └── VentasDemoSeeder.php        # 25 ventas con detalle/pagos/delivery
├── resources/views/
│   ├── auth/login.blade.php
│   ├── layouts/
│   │   ├── app.blade.php       # layout principal
│   │   ├── sidebar.blade.php   # menú colapsable
│   │   └── navbar.blade.php    # navbar superior
│   ├── dashboard.blade.php
│   ├── clientes/    personal/    usuarios/    roles/    permisos/
│   ├── categorias/  productos/   metodos_pago/
│   └── ventas/      caja/        delivery/    reportes/    perfil/
├── public/css/app.css
└── routes/web.php             # 102+ rutas en español
```

---

## 🔄 Reglas del proyecto (importantes)

✅ **SÍ usar:**
- Blade · Bootstrap · jQuery · DataTables · SweetAlert2 · AJAX
- Métodos en español: `listar`, `guardar`, `mostrar`, `editar`, `actualizar`, `cambiarEstado`, `eliminar`
- FormRequests con mensajes en español
- Eliminado lógico

❌ **NO usar:**
- Breeze, Jetstream, Livewire, Inertia, Vue, React
- `store`, `update`, `destroy` (nombres en inglés de Laravel)
- `created_at`, `updated_at`, `deleted_at` (timestamps automáticos)
- Eliminado físico de registros

