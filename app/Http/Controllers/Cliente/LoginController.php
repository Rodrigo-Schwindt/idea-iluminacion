<?php

namespace App\Http\Controllers\Cliente;

use App\Models\Cliente;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'         => 'required|email',
            'contrasena'    => 'required',
        ]);

        $credentials = [
            'email'     => $request->email,
            'password'  => $request->contrasena
        ];

        $cliente = Cliente::where('email', $request->email,)->first();

        if ($cliente) {
            if ($cliente->status == 0) {
                return back()->withErrors([
                    'email' => 'Las credenciales no coinciden con nuestros registros o usuario eliminado.',
                ])->onlyInput('email');
            }
        }

        if (Auth::guard('cliente')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('cliente.mi-perfil'));
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('cliente')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }
}
