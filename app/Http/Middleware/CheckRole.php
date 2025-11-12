<?php
// app/Http/Middleware/CheckRole.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access this page.');
        }

        // Get the authenticated user's role
        $userRole = auth()->user()->role;

        // Check if user's role is in the allowed roles
        if (!in_array($userRole, $roles)) {
            // Log unauthorized access attempt (optional)
            \Log::warning('Unauthorized access attempt', [
                'user_id' => auth()->id(),
                'user_role' => $userRole,
                'required_roles' => $roles,
                'url' => $request->url()
            ]);

            // Return 403 Forbidden error
            abort(403, 'Unauthorized access. You do not have permission to view this page.');
        }

        // User has required role, proceed with request
        return $next($request);
    }
}
