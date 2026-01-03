<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class AuditMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Schema::hasTable('audit_logs')) {
            return $next($request);
        }

        $response = $next($request);

        AuditLog::create([
            'user_id' => Auth::id() ?: null,
            'action' => sprintf('%s %s', $request->method(), $request->path()),
            'model_type' => null,
            'model_id' => null,
            'old_values' => null,
            'new_values' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return $response;
    }
}
