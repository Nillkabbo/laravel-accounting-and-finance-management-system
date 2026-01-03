<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $allowed = config('security.allowed_ips') ?? [];

        if (!empty($allowed) && !in_array($request->ip(), $allowed, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Your IP is not allowed.',
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
