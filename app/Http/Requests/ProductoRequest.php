<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'categoria_id'  => ['required', 'exists:categorias,id'],
            'nombre'        => ['required', 'string', 'max:150'],
            'descripcion'   => ['nullable', 'string', 'max:255'],
            'precio_venta'  => ['required', 'numeric', 'min:0'],
            'stock_diario'  => ['required', 'integer', 'min:0'],
            'disponible'    => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.required' => 'Seleccione una categoría.',
            'precio_venta.numeric'  => 'El precio debe ser numérico.',
            'precio_venta.min'      => 'El precio debe ser mayor o igual a 0.',
            'stock_diario.integer'  => 'El stock debe ser entero.',
        ];
    }
}
