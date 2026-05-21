<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function listar()
    {
        return view('clientes.index');
    }

    public function datatable(Request $request)
    {
        $clientes = Cliente::noEliminados()
            ->select(['id','nombres','apellidos','celular','nit','razon_social','direccion','activo'])
            ->orderByDesc('id')
            ->get();

        return response()->json(['data' => $clientes]);
    }

    public function buscar(Request $request)
    {
        $q = trim((string)$request->q);
        $clientes = Cliente::activos()
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('nombres', 'like', "%$q%")
                      ->orWhere('apellidos', 'like', "%$q%")
                      ->orWhere('celular', 'like', "%$q%")
                      ->orWhere('nit', 'like', "%$q%");
                });
            })
            ->limit(20)
            ->get(['id','nombres','apellidos','celular','nit']);
        return response()->json($clientes);
    }

    public function guardar(ClienteRequest $request)
    {
        $cliente = Cliente::create($request->validated() + ['activo' => 1]);
        return $this->ok('Cliente registrado correctamente.', ['cliente' => $cliente]);
    }

    public function mostrar($id)
    {
        $cliente = Cliente::noEliminados()->findOrFail($id);
        return response()->json($cliente);
    }

    public function editar($id)
    {
        $cliente = Cliente::noEliminados()->findOrFail($id);
        return response()->json($cliente);
    }

    public function actualizar(ClienteRequest $request, $id)
    {
        $cliente = Cliente::noEliminados()->findOrFail($id);
        $cliente->update($request->validated());
        return $this->ok('Cliente actualizado correctamente.');
    }

    public function cambiarEstado($id)
    {
        $cliente = Cliente::noEliminados()->findOrFail($id);
        $cliente->activo = !$cliente->activo;
        $cliente->save();
        return $this->ok('Estado actualizado.');
    }

    public function eliminar($id)
    {
        $cliente = Cliente::noEliminados()->findOrFail($id);
        $cliente->eliminarLogico();
        return $this->ok('Cliente eliminado.');
    }
}
