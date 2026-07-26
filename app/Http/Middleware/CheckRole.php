<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Siguraduhing naka-login ang user
        if (! $request->user()) {
            return redirect('login');
        }

        // 2. Tiyakin kung ang role ng user ay kabilang sa mga pinapayagang roles
        if (! in_array($request->user()->role, $roles)) {
            // Kung walang permiso, ibabalik sa dashboard na may warning
            return redirect('/dashboard')->with('error', 'Wala kang pahintulot na i-access ang pahinang ito.');
        }

        return $next($request);
    }
}
