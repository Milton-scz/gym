<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificarCliente
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para acceder a esta página.');
        }

        $user = Auth::user();
        if ($user->codTipoUsuarioF != 1) {
            return $this->redirectByUserType($user);
        }

        return $next($request);
    }

    private function redirectByUserType($user)
    {
        switch ($user->codTipoUsuarioF) {
            case 3: 
                return redirect()->route('encargado')->with('error', 'Acceso restringido. Donde trataste de ingresar es solo para clientes.');
            case 5: 
                return redirect()->route('propietario')->with('error', 'Acceso restringido. Donde trataste de ingresar es solo para clientes.');
            default:
                return redirect()->route('login')->with('error', 'No tienes permiso para acceder a esta sección.');
        }
    }
}