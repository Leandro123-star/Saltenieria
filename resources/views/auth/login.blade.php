<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --naranja: #ea580c;
            --naranja-dark: #c2410c;
            --naranja-soft: #fff7ed;
            --carbon: #1f2937;
        }
        * { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #1f2937;
            background: #f9fafb;
            overflow: hidden;
        }

        /* ===== Contenedor split ===== */
        .login-shell {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        /* ===== Lado izquierdo: branding ===== */
        .login-branding {
            position: relative;
            background: linear-gradient(135deg, #c2410c 0%, #ea580c 45%, #f97316 100%);
            color: #fff;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        .login-branding::before {
            content: ''; position: absolute; top: -120px; right: -80px;
            width: 360px; height: 360px; border-radius: 50%;
            background: rgba(255,255,255,.10);
        }
        .login-branding::after {
            content: ''; position: absolute; bottom: -100px; left: -80px;
            width: 280px; height: 280px; border-radius: 50%;
            background: rgba(0,0,0,.10);
        }
        .brand-top { display: flex; align-items: center; gap: 14px; position: relative; z-index: 2; }
        .brand-logo {
            width: 56px; height: 56px; border-radius: 16px;
            background: rgba(255,255,255,.2);
            backdrop-filter: blur(6px);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px;
            box-shadow: 0 8px 24px rgba(0,0,0,.15);
        }
        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px; font-weight: 700; line-height: 1;
            margin: 0;
        }
        .brand-subtitle { opacity: .8; font-size: 13px; letter-spacing: .5px; text-transform: uppercase; }

        .branding-hero {
            position: relative; z-index: 2;
            display: flex; flex-direction: column; gap: 22px;
            margin: auto 0;
            animation: slideUp .7s ease-out both;
        }
        .branding-hero h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 42px;
            line-height: 1.1;
            margin: 0;
            max-width: 460px;
        }
        .branding-hero p { font-size: 16px; opacity: .9; max-width: 420px; }

        .branding-features {
            display: grid; gap: 12px; margin-top: 8px;
        }
        .feature-item {
            display: flex; align-items: center; gap: 12px;
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(6px);
            border-radius: 14px;
            padding: 12px 16px;
            transition: transform .2s, background .2s;
        }
        .feature-item:hover { transform: translateX(4px); background: rgba(255,255,255,.15); }
        .feature-item i {
            font-size: 20px;
            width: 36px; height: 36px;
            background: rgba(255,255,255,.18);
            border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .feature-item span { font-size: 14px; font-weight: 500; }

        .brand-footer {
            position: relative; z-index: 2;
            opacity: .75; font-size: 12px;
        }

        /* ===== Lado derecho: formulario ===== */
        .login-form-shell {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
            background: #fff;
            overflow-y: auto;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            animation: fadeIn .6s ease-out both;
        }
        .login-card h3 {
            font-size: 28px; font-weight: 700; color: var(--carbon);
            margin-bottom: 6px;
            font-family: 'Playfair Display', serif;
        }
        .login-card .subtitle {
            color: #6b7280; font-size: 14px; margin-bottom: 28px;
        }

        /* Errores con shake */
        .login-error {
            background: #fef2f2; border: 1px solid #fecaca;
            color: #991b1b; padding: 10px 14px;
            border-radius: 10px; font-size: 13px;
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 18px;
            animation: shake .35s ease both;
        }
        .login-error i { font-size: 16px; }

        .form-floating-icon {
            position: relative;
            margin-bottom: 16px;
        }
        .form-floating-icon .icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; font-size: 18px;
            pointer-events: none;
            transition: color .15s;
        }
        .form-floating-icon input {
            width: 100%;
            padding: 14px 14px 14px 44px;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            background: #fafafa;
            transition: border-color .15s, background .15s, box-shadow .15s;
        }
        .form-floating-icon input:focus {
            outline: none;
            border-color: var(--naranja);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(234,88,12,.12);
        }
        .form-floating-icon input:focus ~ .icon { color: var(--naranja); }
        .form-floating-icon .toggle-pwd {
            position: absolute; right: 10px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: #9ca3af; cursor: pointer;
            padding: 6px 10px; border-radius: 8px;
        }
        .form-floating-icon .toggle-pwd:hover { color: var(--carbon); background: #f3f4f6; }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--naranja) 0%, #f97316 100%);
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            letter-spacing: .3px;
            cursor: pointer;
            transition: transform .1s, box-shadow .2s, opacity .15s;
            box-shadow: 0 4px 14px rgba(234,88,12,.35);
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 22px rgba(234,88,12,.45); }
        .btn-login:active { transform: translateY(0); }
        .btn-login:disabled { opacity: .7; cursor: wait; }

        .login-footer-small {
            margin-top: 24px;
            text-align: center;
            color: #9ca3af; font-size: 12px;
        }

        /* ===== Animaciones ===== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-8px); }
            40% { transform: translateX(8px); }
            60% { transform: translateX(-6px); }
            80% { transform: translateX(6px); }
        }

        /* ===== Responsive ===== */
        @media (max-width: 992px) {
            .login-shell { grid-template-columns: 1fr; }
            .login-branding {
                padding: 28px;
                min-height: 240px;
            }
            .branding-hero h2 { font-size: 26px; }
            .branding-features { display: none; }
            .login-form-shell { padding: 28px 20px; }
            body { overflow: auto; }
        }
    </style>
</head>
<body>

<div class="login-shell">

    <!-- Lado izquierdo: branding -->
    <aside class="login-branding">
        <div class="brand-top">
            <div class="brand-logo"><i class="bi bi-bag-heart-fill"></i></div>
            <div>
                <h1 class="brand-title">{{ config('app.name') }}</h1>
                <span class="brand-subtitle">Sistema POS</span>
            </div>
        </div>

        <div class="branding-hero">
            <h2>Las mejores salteñas, ahora con la mejor gestión.</h2>
            <p>Administra ventas, caja, delivery y reportes desde un solo lugar.</p>
            <div class="branding-features">
                <div class="feature-item"><i class="bi bi-lightning-charge-fill"></i> <span>POS rápido y simple</span></div>
                <div class="feature-item"><i class="bi bi-cash-stack"></i> <span>Control de caja en tiempo real</span></div>
                <div class="feature-item"><i class="bi bi-truck"></i> <span>Seguimiento de delivery</span></div>
                <div class="feature-item"><i class="bi bi-graph-up-arrow"></i> <span>Reportes claros y al instante</span></div>
            </div>
        </div>

        <div class="brand-footer">
            &copy; {{ date('Y') }} {{ config('app.name') }} — Todos los derechos reservados
        </div>
    </aside>

    <!-- Lado derecho: formulario -->
    <main class="login-form-shell">
        <div class="login-card">
            <h3>Bienvenido de nuevo</h3>
            <p class="subtitle">Ingresa tus credenciales para acceder al sistema.</p>

            @if ($errors->any())
                <div class="login-error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.ingresar') }}" autocomplete="off" id="loginForm">
                @csrf

                <div class="form-floating-icon">
                    <i class="bi bi-person icon"></i>
                    <input type="text" name="usuario" id="usuario"
                           value="{{ old('usuario') }}"
                           placeholder="Usuario o correo electrónico"
                           autofocus required
                           autocomplete="username">
                </div>

                <div class="form-floating-icon">
                    <i class="bi bi-lock icon"></i>
                    <input type="password" name="password" id="password"
                           placeholder="Contraseña"
                           required
                           autocomplete="current-password">
                    <button type="button" class="toggle-pwd" id="togglePwd" tabindex="-1" aria-label="Mostrar contraseña">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <button class="btn-login" id="btnIngresar" type="submit">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Ingresar</span>
                </button>
            </form>

            <div class="login-footer-small">
                Si olvidaste tu contraseña, comunícate con el administrador.
            </div>
        </div>
    </main>
</div>

<script>
    // Toggle ver/ocultar contraseña
    document.getElementById('togglePwd').addEventListener('click', function () {
        const inp = document.getElementById('password');
        const icon = this.querySelector('i');
        if (inp.type === 'password') { inp.type = 'text'; icon.className = 'bi bi-eye-slash'; }
        else { inp.type = 'password'; icon.className = 'bi bi-eye'; }
    });

    // Estado "cargando" al enviar
    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn = document.getElementById('btnIngresar');
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-arrow-clockwise" style="animation: spin .8s linear infinite; display:inline-block;"></i> <span>Ingresando…</span>';
    });
</script>
<style>
    @keyframes spin { from { transform: rotate(0); } to { transform: rotate(360deg); } }
</style>
</body>
</html>
