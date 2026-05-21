<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');
        $esCrear = is_null($id);

        return [
            'personal_id' => ['nullable', 'exists:personal,id'],
            'usuario'     => ['required', 'string', 'max:60', Rule::unique('usuarios', 'usuario')->ignore($id)->whereNull('eliminado_el')],
            'email'       => ['required', 'email', 'max:150', Rule::unique('usuarios', 'email')->ignore($id)->whereNull('eliminado_el')],
            'password'    => [$esCrear ? 'required' : 'nullable', 'string', 'min:6', 'max:60'],
            'password_confirmation' => [$esCrear ? 'required' : 'nullable', 'same:password'],
            'roles'       => ['array'],
            'roles.*'     => ['integer', 'exists:roles,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario.unique'  => 'Ya existe un usuario con este nombre.',
            'email.unique'    => 'Ya existe un usuario con este correo.',
            'email.email'     => 'Ingrese un correo válido.',
            'password.min'    => 'La contraseña debe tener al menos 6 caracteres.',
            'password_confirmation.same' => 'Las contraseñas no coinciden.',
        ];
    }
}
