<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificarPropietario
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para acceder a esta página.');
        }

        $user = Auth::user();
        
        if ($user->codTipoUsuarioF != 5) {
            return $this->redirectByUserType($user);
        }

        return $next($request);
    }

    private function redirectByUserType($user)
    {
        switch ($user->codTipoUsuarioF) {
            case 1:
                return redirect()->route('cliente')->with('error', 'Acceso restringido. Donde trató de ingresar no esta permitido para usted.');
            case 3:
                return redirect()->route('encargado')->with('error', 'Acceso restringido. Donde trató de ingresar no esta permitido para usted.');
            default:
                return redirect()->route('login')->with('error', 'No tienes permiso para acceder a esta sección.');
        }
    }
}