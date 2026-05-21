<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MetodoPagoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'nombre' => ['required', 'string', 'max:80', Rule::unique('metodos_pago', 'nombre')->ignore($id)],
        ];
    }

    public function messages(): array
    {
        return ['nombre.unique' => 'Ya existe un método de pago con ese nombre.'];
    }
}
