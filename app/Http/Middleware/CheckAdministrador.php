<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdministrador
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->tipo === 'administrador') {
            return $next($request);
        }

        return redirect()->route('admin.index')
            ->with('error', 'Acesso restrito. Apenas administradores podem acessar esta área.');
    }
}
