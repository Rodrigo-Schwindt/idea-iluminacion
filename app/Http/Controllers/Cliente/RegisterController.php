<?php

namespace App\Http\Controllers\Cliente;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nombre'        => 'required|string|max:255',
            'apellido'      => 'nullable|string|max:255',
            'email'         => 'required|string|email|max:255|unique:clientes',
            'telefono'      => 'nullable|string|max:255',
            'direccion'     => 'nullable|string|max:255',
            'codigo_postal' => 'nullable|string|max:255',
            'rol_id'        => 'nullable|string|max:255',
            'empresa'       => 'nullable|string|max:255',
            'usuario'       => 'required|string|max:255',
            'terminos'      => 'required|string|max:255',
            'novedades'     => 'nullable|string|max:255',
            'contrasena'    => 'required|string',
        ], [
            'nombre.required'     => 'Completá tu nombre.',
            'email.required'      => 'Completá tu email.',
            'email.email'         => 'El email no es válido.',
            'email.unique'        => 'Ya existe una cuenta con ese email.',
            'usuario.required'    => 'Completá un nombre de usuario.',
            'terminos.required'   => 'Tenés que aceptar los Términos y Condiciones.',
            'contrasena.required' => 'Completá una contraseña.',
        ]);

        try {
            $data = $request->all();
            $data['contrasena'] = Hash::make($request->contrasena);
            $data['terminos']   = $request->terminos ? 1 : 0;
            $data['novedades']  = $request->novedades ? 1 : 0;

            $cliente = Cliente::create($data);
            Auth::guard('cliente')->login($cliente);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());

            return back()
                ->withInput($request->except('contrasena'))
                ->withErrors(['registro' => 'No pudimos completar el registro. Intentá de nuevo en unos minutos.']);
        }

        return redirect()->route('cliente.mi-perfil');
    }
}