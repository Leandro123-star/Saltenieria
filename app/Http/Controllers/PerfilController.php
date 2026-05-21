<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PerfilController extends Controller
{
    public function index()
    {
        $u = auth()->user()->load('personal','roles');
        return view('perfil.index', compact('u'));
    }

    public function actualizar(Request $request)
    {
        $u = auth()->user();
        $datos = $request->validate([
            'email'   => ['required', 'email', 'max:150', Rule::unique('usuarios', 'email')->ignore($u->id)->whereNull('eliminado_el')],
            'celular' => ['nullable', 'digits_between:7,15'],
        ], [
            'email.unique'           => 'Este correo ya está registrado.',
            'celular.digits_between' => 'El celular debe tener entre 7 y 15 dígitos.',
        ]);

        $u->email = $datos['email'];
        $u->save();

        if ($u->personal) {
            $u->personal->celular = $datos['celular'] ?? $u->personal->celular;
            $u->personal->save();
        }

        return $this->ok('Datos actualizados.');
    }

    public function cambiarPassword(Request $request)
    {
        $datos = $request->validate([
            'password_actual' => ['required'],
            'password_nuevo'  => ['required', 'string', 'min:6', 'max:60'],
            'password_confirm'=> ['required', 'same:password_nuevo'],
        ], [
            'password_confirm.same' => 'Las contraseñas no coinciden.',
            'password_nuevo.min'    => 'La nueva contraseña debe tener al menos 6 caracteres.',
        ]);

        $u = auth()->user();
        if (!Hash::check($datos['password_actual'], $u->password)) {
            return $this->fail('La contraseña actual es incorrecta.', 422);
        }

        $u->password = Hash::make($datos['password_nuevo']);
        $u->save();

        return $this->ok('Contraseña actualizada.');
    }
}
