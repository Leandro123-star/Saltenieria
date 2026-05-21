<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeliveryController extends Controller
{
    public function listar()
    {
        $repartidores = Personal::activos()->orderBy('nombres')->get(['id','nombres','apellidos']);
        return view('delivery.index', compact('repartidores'));
    }

    public function datatable()
    {
        $data = Delivery::noEliminados()
            ->with(['venta:id,total','cliente:id,nombres,apellidos','repartidor:id,nombres,apellidos'])
            ->orderByDesc('id')->get()
            ->map(fn($d) => [
                'id' => $d->id,
                'venta_id' => $d->venta_id,
                'cliente' => $d->cliente?->nombre_completo,
                'direccion' => $d->direccion_entrega,
                'repartidor' => $d->repartidor?->nombre_completo,
                'costo_envio' => $d->costo_envio,
                'estado' => $d->estado,
                'fecha_salida' => $d->fecha_salida?->format('Y-m-d H:i'),
                'fecha_entrega' => $d->fecha_entrega?->format('Y-m-d H:i'),
            ]);
        return response()->json(['data' => $data]);
    }

    public function mostrar($id)
    {
        return response()->json(
            Delivery::with(['venta','cliente','repartidor'])->findOrFail($id)
        );
    }

    public function editar($id)
    {
        return response()->json(Delivery::findOrFail($id));
    }

    public function actualizar(Request $request, $id)
    {
        $datos = $request->validate([
            'personal_id'       => ['nullable', 'exists:personal,id'],
            'direccion_entrega' => ['required', 'string', 'max:255'],
            'referencia'        => ['nullable', 'string', 'max:255'],
            'costo_envio'       => ['required', 'numeric', 'min:0'],
        ]);

        $d = Delivery::noEliminados()->findOrFail($id);
        $d->update($datos);
        return $this->ok('Delivery actualizado.');
    }

    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => ['required', Rule::in(['pendiente','en_camino','entregado','cancelado'])],
        ]);

        $d = Delivery::noEliminados()->findOrFail($id);
        $d->estado = $request->estado;
        if ($request->estado === 'en_camino' && !$d->fecha_salida)  $d->fecha_salida = now();
        if ($request->estado === 'entregado' && !$d->fecha_entrega) $d->fecha_entrega = now();
        $d->save();

        return $this->ok('Estado del delivery actualizado.');
    }
}
