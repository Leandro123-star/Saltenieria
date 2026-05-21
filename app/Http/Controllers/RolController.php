<?php

namespace App\Http\Controllers;

use App\Http\Requests\RolRequest;
use App\Models\Permiso;
use App\Models\Rol;

class RolController extends Controller
{
    public function listar()
    {
        $permisos = Permiso::activos()->orderBy('modulo')->orderBy('nombre')->get(['id','nombre','modulo']);
        $agrupados = $permisos->groupBy(fn($p) => $p->modulo ?: 'General');
        $vistas = Rol::vistasDisponibles();
        return view('roles.index', compact('agrupados', 'vistas', 'permisos'));
    }

    public function datatable()
    {
        $vistas = Rol::vistasDisponibles();
        $data = Rol::noEliminados()->withCount('permisos','usuarios')
            ->orderByDesc('id')->get()
            ->map(fn($r) => [
                'id' => $r->id,
                'nombre' => $r->nombre,
                'descripcion' => $r->descripcion,
                'vista_inicio' => $vistas[$r->vista_inicio][0] ?? $r->vista_inicio,
                'permisos_count' => $r->permisos_count,
                'usuarios_count' => $r->usuarios_count,
                'activo' => $r->activo,
            ]);
        return response()->json(['data' => $data]);
    }

    public function guardar(RolRequest $request)
    {
        $r = Rol::create([
            'nombre'       => $request->nombre,
            'descripcion'  => $request->descripcion,
            'vista_inicio' => $request->vista_inicio,
            'activo'       => 1,
        ]);
        $r->permisos()->sync($request->permisos ?? []);
        return $this->ok('Rol creado.');
    }

    public function mostrar(int $id)
    {
        return response()->json(Rol::with('permisos:id,nombre')->findOrFail($id));
    }

    public function editar(int $id)
    {
        $r = Rol::with('permisos:id,nombre')->findOrFail($id);
        return response()->json([
            'id'           => $r->id,
            'nombre'       => $r->nombre,
            'descripcion'  => $r->descripcion,
            'vista_inicio' => $r->vista_inicio,
            'permisos'     => $r->permisos->pluck('id'),
            'permisos_nombres' => $r->permisos->pluck('nombre'),
        ]);
    }

    public function actualizar(RolRequest $request, int $id)
    {
        $r = Rol::findOrFail($id);
        $r->update([
            'nombre'       => $request->nombre,
            'descripcion'  => $request->descripcion,
            'vista_inicio' => $request->vista_inicio,
        ]);
        $r->permisos()->sync($request->permisos ?? []);
        return $this->ok('Rol actualizado.');
    }

    public function cambiarEstado(int $id)
    {
        $r = Rol::noEliminados()->findOrFail($id);
        $r->activo = !$r->activo;
        $r->save();
        return $this->ok('Estado actualizado.');
    }

    public function eliminar(int $id)
    {
        $r = Rol::noEliminados()->findOrFail($id);
        if ($r->usuarios()->whereNull('eliminado_el')->exists()) {
            return $this->fail('No se puede eliminar: hay usuarios asignados a este rol.', 422);
        }
        $r->eliminarLogico();
        return $this->ok('Rol eliminado.');
    }
}
