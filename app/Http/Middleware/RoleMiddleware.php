<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Check if user is logged in AND if their role matches the requirement
        if (!$request->user() || $request->user()->role !== $role) {
            // Redirect with an error message if they don't have the right role
            return redirect('/')->with('error', 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}