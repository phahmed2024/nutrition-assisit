<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HasRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $routeRole): Response
    {

       $userRole = $request->user()->role;

        // Compare with the required role
        if ($userRole !== $routeRole) {
            abort(403, 'Forbidden');
        }

        return $next($request);
    }
}
