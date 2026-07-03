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
        try {
            $request->validate([
                'nombre'        => 'required|string|max:255',
                'apellido'      => 'string|max:255',
                'email'         => 'required|string|email|max:255|unique:clientes',
                'telefono'      => 'string|max:255',
                'direccion'     => 'string|max:255',
                'codigo_postal' => 'string|max:255',
                'rol_id'        => 'string|max:255',
                'empresa'       => 'string|max:255',
                'usuario'       => 'required|string|max:255',
                'terminos'      => 'required|string|max:255',
                'novedades'     => 'string|max:255',
                'contrasena'    => 'required|string',
            ]);

            $data = $request->all();
            $data['contrasena'] = Hash::make($request->contrasena);
            $data['terminos']   = $request->terminos ? 1 : 0;
            $data['novedades']  = $request->novedades ? 1 : 0;

            $cliente = Cliente::create($data);
            Auth::guard('cliente')->login($cliente);
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
        }

        return redirect()->route('cliente.mi-perfil');
    }
}