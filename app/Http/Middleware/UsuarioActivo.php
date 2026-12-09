<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Cierra la sesión de un usuario inactivo (user.isactive = 0), por ejemplo un instructor
 * inactivado mientras tenía la sesión abierta.
 */
class UsuarioActivo
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if ($user && (string) $user->isactive === '0') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            if ($request->ajax() || $request->expectsJson()) {
                return response('Tu usuario está inactivo.', 401);
            }
            return redirect('/login')->withErrors(array('login' => 'Tu usuario está inactivo. Comunícate con el administrador.'));
        }
        return $next($request);
    }
}
