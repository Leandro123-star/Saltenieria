<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermisoRequest;
use App\Models\Permiso;

class PermisoController extends Controller
{
    public function listar()
    {
        return view('permisos.index');
    }

    public function datatable()
    {
        $data = Permiso::noEliminados()->orderBy('modulo')->orderBy('nombre')->get();
        return response()->json(['data' => $data]);
    }

    public function guardar(PermisoRequest $request)
    {
        Permiso::create($request->validated() + ['activo' => 1]);
        return $this->ok('Permiso creado.');
    }

    public function mostrar($id)  { return response()->json(Permiso::findOrFail($id)); }
    public function editar($id)   { return response()->json(Permiso::findOrFail($id)); }

    public function actualizar(PermisoRequest $request, $id)
    {
        $p = Permiso::noEliminados()->findOrFail($id);
        $p->update($request->validated());
        return $this->ok('Permiso actualizado.');
    }

    public function cambiarEstado($id)
    {
        $p = Permiso::noEliminados()->findOrFail($id);
        $p->activo = !$p->activo;
        $p->save();
        return $this->ok('Estado actualizado.');
    }

    public function eliminar($id)
    {
        $p = Permiso::noEliminados()->findOrFail($id);
        $p->eliminarLogico();
        return $this->ok('Permiso eliminado.');
    }
}
