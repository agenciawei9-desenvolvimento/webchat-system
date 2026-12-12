<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->attributes->get('adminUser');
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Acesso restrito ao administrador.');
        }
        return $next($request);
    }
}
