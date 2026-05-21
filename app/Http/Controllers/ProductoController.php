<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function listar()
    {
        $categorias = Categoria::activos()->orderBy('nombre')->get(['id','nombre']);
        return view('productos.index', compact('categorias'));
    }

    public function datatable()
    {
        $data = Producto::noEliminados()->with('categoria:id,nombre')
            ->orderByDesc('id')->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'nombre' => $p->nombre,
                'categoria' => $p->categoria?->nombre,
                'precio_venta' => $p->precio_venta,
                'stock_diario' => $p->stock_diario,
                'disponible' => $p->disponible,
                'activo' => $p->activo,
            ]);
        return response()->json(['data' => $data]);
    }

    public function buscar(Request $request)
    {
        $q = trim((string)$request->q);
        $productos = Producto::activos()->where('disponible', 1)
            ->when($q !== '', fn($qq) => $qq->where('nombre', 'like', "%$q%"))
            ->limit(50)
            ->get(['id','nombre','precio_venta','stock_diario']);
        return response()->json($productos);
    }

    public function guardar(ProductoRequest $request)
    {
        Producto::create($request->validated() + ['activo' => 1, 'disponible' => $request->boolean('disponible', true)]);
        return $this->ok('Producto creado.');
    }

    public function mostrar($id)
    {
        return response()->json(Producto::with('categoria')->findOrFail($id));
    }

    public function editar($id)
    {
        return response()->json(Producto::findOrFail($id));
    }

    public function actualizar(ProductoRequest $request, $id)
    {
        $p = Producto::noEliminados()->findOrFail($id);
        $p->update($request->validated() + ['disponible' => $request->boolean('disponible', true)]);
        return $this->ok('Producto actualizado.');
    }

    public function cambiarEstado($id)
    {
        $p = Producto::noEliminados()->findOrFail($id);
        $p->activo = !$p->activo;
        $p->save();
        return $this->ok('Estado actualizado.');
    }

    public function eliminar($id)
    {
        $p = Producto::noEliminados()->findOrFail($id);
        $p->eliminarLogico();
        return $this->ok('Producto eliminado.');
    }
}
