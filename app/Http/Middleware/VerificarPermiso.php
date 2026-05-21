<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarPermiso
{
    public function handle(Request $request, Closure $next, string $permiso): Response
    {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['ok' => false, 'mensaje' => 'No autenticado'], 401);
            }
            return redirect()->route('login');
        }

        if (!$user->activo) {
            auth()->logout();
            return redirect()->route('login')->withErrors(['usuario' => 'Su cuenta está inactiva.']);
        }

        if (!$user->tienePermiso($permiso)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['ok' => false, 'mensaje' => 'No tiene permisos para esta acción'], 403);
            }
            abort(403, 'No tiene permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}
