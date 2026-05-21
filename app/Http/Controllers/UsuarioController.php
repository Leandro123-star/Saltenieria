<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function listar()
    {
        $roles = Rol::activos()->orderBy('nombre')->get(['id','nombre']);
        return view('usuarios.index', compact('roles'));
    }

    public function datatable()
    {
        $data = Usuario::noEliminados()
            ->with(['personal:id,nombres,apellidos', 'roles:id,nombre'])
            ->orderByDesc('id')->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'usuario' => $u->usuario,
                'email' => $u->email,
                'personal' => $u->personal?->nombre_completo,
                'roles' => $u->roles->pluck('nombre')->implode(', '),
                'ultimo_login' => $u->ultimo_login?->format('Y-m-d H:i'),
                'activo' => $u->activo,
            ]);
        return response()->json(['data' => $data]);
    }

    public function guardar(UsuarioRequest $request)
    {
        $datos = $request->validated();
        $u = Usuario::create([
            'personal_id' => $datos['personal_id'] ?? null,
            'usuario' => $datos['usuario'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
            'activo' => 1,
        ]);
        $u->roles()->sync($datos['roles'] ?? []);
        return $this->ok('Usuario creado.');
    }

    public function mostrar($id)
    {
        $u = Usuario::noEliminados()->with(['personal','roles'])->findOrFail($id);
        return response()->json($u);
    }

    public function editar($id)
    {
        $u = Usuario::noEliminados()->with('roles:id')->findOrFail($id);
        return response()->json([
            'id' => $u->id,
            'personal_id' => $u->personal_id,
            'usuario' => $u->usuario,
            'email' => $u->email,
            'roles' => $u->roles->pluck('id'),
        ]);
    }

    public function actualizar(UsuarioRequest $request, $id)
    {
        $u = Usuario::noEliminados()->findOrFail($id);
        $datos = $request->validated();
        $u->personal_id = $datos['personal_id'] ?? null;
        $u->usuario = $datos['usuario'];
        $u->email = $datos['email'];
        if (!empty($datos['password'])) {
            $u->password = Hash::make($datos['password']);
        }
        $u->save();
        $u->roles()->sync($datos['roles'] ?? []);
        return $this->ok('Usuario actualizado.');
    }

    public function cambiarEstado($id)
    {
        $u = Usuario::noEliminados()->findOrFail($id);
        if ($u->id === auth()->id()) {
            return $this->fail('No puede desactivar su propio usuario.', 422);
        }
        $u->activo = !$u->activo;
        $u->save();
        return $this->ok('Estado actualizado.');
    }

    public function eliminar($id)
    {
        if ((int)$id === (int)auth()->id()) {
            return $this->fail('No puede eliminar su propio usuario.', 422);
        }
        $u = Usuario::noEliminados()->findOrFail($id);
        $u->eliminarLogico();
        return $this->ok('Usuario eliminado.');
    }
}
