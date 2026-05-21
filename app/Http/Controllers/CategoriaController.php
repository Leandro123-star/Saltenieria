<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function listar() { return view('categorias.index'); }

    public function datatable()
    {
        $data = Categoria::noEliminados()->withCount(['productos' => fn($q) => $q->whereNull('eliminado_el')])
            ->orderByDesc('id')->get();
        return response()->json(['data' => $data]);
    }

    public function guardar(CategoriaRequest $request)
    {
        Categoria::create($request->validated() + ['activo' => 1]);
        return $this->ok('Categoría creada.');
    }

    public function mostrar($id)  { return response()->json(Categoria::findOrFail($id)); }
    public function editar($id)   { return response()->json(Categoria::findOrFail($id)); }

    public function actualizar(CategoriaRequest $request, $id)
    {
        $c = Categoria::noEliminados()->findOrFail($id);
        $c->update($request->validated());
        return $this->ok('Categoría actualizada.');
    }

    public function cambiarEstado($id)
    {
        $c = Categoria::noEliminados()->findOrFail($id);
        $c->activo = !$c->activo;
        $c->save();
        return $this->ok('Estado actualizado.');
    }

    public function eliminar($id)
    {
        $c = Categoria::noEliminados()->findOrFail($id);
        if ($c->productos()->whereNull('eliminado_el')->exists()) {
            return $this->fail('No se puede eliminar: hay productos asociados.', 422);
        }
        $c->eliminarLogico();
        return $this->ok('Categoría eliminada.');
    }
}
