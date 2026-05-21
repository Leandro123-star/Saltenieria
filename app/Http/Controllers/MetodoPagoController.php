<?php

namespace App\Http\Controllers;

use App\Http\Requests\MetodoPagoRequest;
use App\Models\MetodoPago;

class MetodoPagoController extends Controller
{
    public function listar() { return view('metodos_pago.index'); }

    public function datatable()
    {
        return response()->json(['data' => MetodoPago::orderBy('nombre')->get()]);
    }

    public function guardar(MetodoPagoRequest $request)
    {
        MetodoPago::create($request->validated() + ['activo' => 1]);
        return $this->ok('Método de pago creado.');
    }

    public function mostrar($id) { return response()->json(MetodoPago::findOrFail($id)); }
    public function editar($id)  { return response()->json(MetodoPago::findOrFail($id)); }

    public function actualizar(MetodoPagoRequest $request, $id)
    {
        MetodoPago::findOrFail($id)->update($request->validated());
        return $this->ok('Método de pago actualizado.');
    }

    public function cambiarEstado($id)
    {
        $m = MetodoPago::findOrFail($id);
        $m->activo = !$m->activo;
        $m->save();
        return $this->ok('Estado actualizado.');
    }

    public function eliminar($id)
    {
        $m = MetodoPago::findOrFail($id);
        if ($m->pagos()->exists()) {
            return $this->fail('No se puede eliminar: hay pagos registrados con este método.', 422);
        }
        $m->delete();
        return $this->ok('Método de pago eliminado.');
    }
}
