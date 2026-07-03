<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckCliente
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        // Verificar si el usuario está autenticado
        if (!Auth::guard('cliente')->check()) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Debes iniciar sesión'], 401);
            }

            return redirect()->route('index');
        }


        // Continuar con la solicitud
        return $next($request);
    }
}
