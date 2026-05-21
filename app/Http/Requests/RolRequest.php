<?php

namespace App\Http\Requests;

use App\Models\Rol;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RolRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');
        $vistas = array_keys(Rol::vistasDisponibles());

        return [
            'nombre'        => ['required', 'string', 'max:80', Rule::unique('roles', 'nombre')->ignore($id)->whereNull('eliminado_el')],
            'descripcion'   => ['nullable', 'string', 'max:255'],
            'vista_inicio'  => ['required', 'string', Rule::in($vistas)],
            'permisos'      => ['array'],
            'permisos.*'    => ['integer', 'exists:permisos,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.unique'      => 'Ya existe un rol con ese nombre.',
            'vista_inicio.in'    => 'La vista de inicio seleccionada no es válida.',
            'vista_inicio.required' => 'Seleccione la vista de inicio del rol.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $vista = $this->input('vista_inicio');
            $vistas = \App\Models\Rol::vistasDisponibles();
            if (!isset($vistas[$vista])) return;

            [, $permisoRequerido] = $vistas[$vista];
            if ($permisoRequerido === null) return; // perfil

            $permisosIds = (array) $this->input('permisos', []);
            $tienePermiso = \App\Models\Permiso::whereIn('id', $permisosIds)
                ->where('nombre', $permisoRequerido)
                ->exists();

            if (!$tienePermiso) {
                $v->errors()->add('vista_inicio',
                    "El rol debe tener el permiso «{$permisoRequerido}» asignado para usar esta vista de inicio.");
            }
        });
    }
}
