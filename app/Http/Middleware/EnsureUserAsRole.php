<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserAsRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, String $role): Response
    {
        if($request->user()->roles()->where('libelle', $role)->exists())
        return $next($request);
        abort(403 ,"Accès interdit. Vous n\'avez pas les permissions nécessaires.");
    }
}
