<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequierePermiso
{
    public function handle(Request $request, Closure $next, string ...$permisos): Response
    {
        $usuario = $request->user();

        foreach ($permisos as $permiso) {
            if ($usuario !== null && $usuario->tienePermiso($permiso)) {
                return $next($request);
            }
        }

        return redirect()->route('habitaciones.index')
            ->with('error', 'No tienes permiso para realizar esta acción.');
    }
}
