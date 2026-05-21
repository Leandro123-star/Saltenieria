<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function mostrar()
    {
        if (Auth::check()) {
            return redirect()->to($this->urlDestinoTrasLogin(Auth::user()));
        }
        return view('auth.login');
    }

    public function ingresar(Request $request)
    {
        $datos = $request->validate([
            'usuario'  => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [], [
            'usuario'  => 'usuario / correo',
            'password' => 'contraseña',
        ]);

        $login = $datos['usuario'];
        $campo = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'usuario';

        $usuario = Usuario::where($campo, $login)->whereNull('eliminado_el')->first();

        if (!$usuario || !$usuario->activo) {
            throw ValidationException::withMessages([
                'usuario' => 'Las credenciales son incorrectas o el usuario está inactivo.',
            ]);
        }

        // NOTA: sesión por pestaña — no se admite "recordar sesión"
        if (!Auth::attempt([$campo => $login, 'password' => $datos['password'], 'activo' => 1], false)) {
            throw ValidationException::withMessages([
                'usuario' => 'Las credenciales son incorrectas.',
            ]);
        }

        $request->session()->regenerate();

        // Anclar la sesión a esta pestaña: generar un UUID nuevo cada login
        // y marcar la próxima respuesta como "post-login" para que el JS lo guarde en sessionStorage.
        $request->session()->put('tab_id', (string) Str::uuid());
        $request->session()->put('just_logged_in', true);

        $usuario->ultimo_login = now();
        $usuario->saveQuietly();

        return redirect()->intended($this->urlDestinoTrasLogin($usuario));
    }

    public function salir(Request $request)
    {
        return $this->cerrarSesion($request);
    }

    /**
     * Salida forzada (GET) — usada cuando el JS detecta que la pestaña no es la
     * misma donde se inició sesión, o la sesión vino de otro tab.
     */
    public function forzarSalida(Request $request)
    {
        $this->cerrarSesion($request);
        return redirect()->route('login')->withErrors([
            'usuario' => 'Inicie sesión nuevamente en esta pestaña.'
        ]);
    }

    protected function cerrarSesion(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    protected function urlDestinoTrasLogin(Usuario $usuario): string
    {
        $rol = $usuario->roles()->where('roles.activo', 1)->orderBy('id')->first();
        $vistas = Rol::vistasDisponibles();

        if ($rol && isset($vistas[$rol->vista_inicio])) {
            $ruta = $rol->vista_inicio;
            [, $permRequerido] = $vistas[$ruta];
            if (Route::has($ruta) && (is_null($permRequerido) || $usuario->tienePermiso($permRequerido))) {
                return route($ruta);
            }
        }

        foreach ($vistas as $ruta => [, $permRequerido]) {
            if (!Route::has($ruta)) continue;
            if (is_null($permRequerido) || $usuario->tienePermiso($permRequerido)) {
                return route($ruta);
            }
        }

        return route('perfil.index');
    }
}
