<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Supports multiple roles: middleware('role:admin,operator,farmer')
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        $userRole = strtolower(trim((string) ($request->user()->role ?? 'farmer')));
        $allowed = array_map(fn ($r) => strtolower(trim($r)), $roles);

        if (! in_array($userRole, $allowed, true)) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'You do not have permission to access that page.');
        }

        return $next($request);
    }
}
