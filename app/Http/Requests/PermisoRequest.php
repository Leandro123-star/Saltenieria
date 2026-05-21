<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PermisoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'nombre'      => ['required', 'string', 'max:100', 'regex:/^[a-z0-9_]+$/', Rule::unique('permisos', 'nombre')->ignore($id)->whereNull('eliminado_el')],
            'modulo'      => ['nullable', 'string', 'max:80'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.unique' => 'Ya existe un permiso con ese nombre.',
            'nombre.regex'  => 'El nombre solo debe contener letras minúsculas, números y guiones bajos.',
        ];
    }
}
