<?php

namespace App\Http\Controllers;

use App\Http\Requests\PersonalRequest;
use App\Models\Personal;
use Illuminate\Http\Request;

class PersonalController extends Controller
{
    public function listar()
    {
        return view('personal.index');
    }

    public function buscar(Request $request)
    {
        $cols = ['id', 'nombres', 'apellidos', 'ci', 'celular', 'cargo'];

        // Lookup directo por ID (para precargar autocompletes al editar)
        if ($request->filled('id')) {
            $personal = Personal::noEliminados()->where('id', $request->id)->get($cols);
            return response()->json($personal);
        }

        $q = trim((string) $request->q);
        $personal = Personal::activos()
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('nombres', 'like', "%$q%")
                      ->orWhere('apellidos', 'like', "%$q%")
                      ->orWhere('ci', 'like', "%$q%")
                      ->orWhere('celular', 'like', "%$q%")
                      ->orWhere('cargo', 'like', "%$q%");
                });
            })
            ->orderBy('nombres')
            ->limit(20)
            ->get($cols);
        return response()->json($personal);
    }

    public function datatable()
    {
        $data = Personal::noEliminados()
            ->select(['id','nombres','apellidos','ci','celular','correo','cargo','activo'])
            ->orderByDesc('id')->get();
        return response()->json(['data' => $data]);
    }

    public function guardar(PersonalRequest $request)
    {
        $p = Personal::create($request->validated() + ['activo' => 1]);
        return $this->ok('Personal registrado.', ['personal' => $p]);
    }

    public function mostrar(int $id)
    {
        return response()->json(Personal::noEliminados()->findOrFail($id));
    }

    public function editar(int $id)
    {
        return response()->json(Personal::noEliminados()->findOrFail($id));
    }

    public function actualizar(PersonalRequest $request, int $id)
    {
        $p = Personal::noEliminados()->findOrFail($id);
        $p->update($request->validated());
        return $this->ok('Personal actualizado.');
    }

    public function cambiarEstado(int $id)
    {
        $p = Personal::noEliminados()->findOrFail($id);
        $p->activo = !$p->activo;
        $p->save();
        return $this->ok('Estado actualizado.');
    }

    public function eliminar(int $id)
    {
        $p = Personal::noEliminados()->findOrFail($id);
        if ($p->usuarios()->whereNull('eliminado_el')->exists()) {
            return $this->fail('No se puede eliminar: hay usuarios vinculados a este personal.', 422);
        }
        $p->eliminarLogico();
        return $this->ok('Personal eliminado.');
    }
}
