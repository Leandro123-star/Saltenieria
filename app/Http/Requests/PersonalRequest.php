<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PersonalRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'nombres'   => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\']+$/u'],
            'apellidos' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\']+$/u'],
            'ci'        => ['nullable', 'digits_between:5,15', Rule::unique('personal', 'ci')->ignore($id)->whereNull('eliminado_el')],
            'celular'   => ['nullable', 'digits_between:7,15'],
            'correo'    => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'cargo'     => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.regex'          => 'El nombre solo debe contener letras.',
            'apellidos.regex'        => 'El apellido solo debe contener letras.',
            'ci.unique'              => 'Ya existe un personal con este CI.',
            'ci.digits_between'      => 'El CI debe tener entre 5 y 15 dígitos.',
            'celular.digits_between' => 'El celular debe tener entre 7 y 15 dígitos.',
            'correo.email'           => 'Ingrese un correo válido.',
        ];
    }
}
