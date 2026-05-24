<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BlockSuspiciousIPs
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();

        if (! Schema::hasTable('failed_login_logs')) {
            return $next($request);
        }

        $failedAttempts = DB::table('failed_login_logs')
            ->where('ip_address', $ip)
            ->where('created_at', '>=', now()->subHours(24))
            ->count();

        if ($failedAttempts >= 10) {
            abort(403, 'Your IP has been blocked due to suspicious activity. Please try again later.');
        }

        return $next($request);
    }
}
