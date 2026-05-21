<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'nombres'      => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\']+$/u'],
            'apellidos'    => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s\.\']+$/u'],
            'celular'      => ['nullable', 'digits_between:7,15'],
            'nit'          => ['nullable', 'string', 'max:30'],
            'razon_social' => ['nullable', 'string', 'max:150'],
            'direccion'    => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.regex'   => 'El nombre solo debe contener letras y espacios.',
            'apellidos.regex' => 'El apellido solo debe contener letras y espacios.',
            'celular.digits_between' => 'El celular debe tener entre 7 y 15 dígitos.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nombres' => 'nombres', 'apellidos' => 'apellidos',
            'celular' => 'celular', 'nit' => 'NIT',
            'razon_social' => 'razón social', 'direccion' => 'dirección',
        ];
    }
}
