<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  ...$roles  One or more roles (e.g. 'admin', 'user')
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 1. Must be logged in
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'You must be logged in to access this page.');
        }

        // 2. Check if user's role is in allowed list
        if (!in_array(Auth::user()->role, $roles, true)) {
            // Optional: Log unauthorized access
            \Illuminate\Support\Facades\Log::warning('Unauthorized role access', [
                'user_id' => Auth::id(),
                'user_role' => Auth::user()->role,
                'required_roles' => $roles,
                'url' => $request->fullUrl(),
            ]);

            // For API
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            // For Web
            abort(403, 'Access denied. You do not have permission.');
        }

        return $next($request);
    }
}