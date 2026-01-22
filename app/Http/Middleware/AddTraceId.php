<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;

class AddTraceId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $traceId = $request->header('X-Trace-ID');

        if (!$traceId) {
            // Generate a ULID-like trace ID (using Str::ulid() or UUID)
            // Spec formatted example: "ulid_01HR..."
            $traceId = 'ulid_' . (string) Str::ulid();
            $request->headers->set('X-Trace-ID', $traceId);
        }

        $response = $next($request);

        // Add Trace ID to response header if not present (Laravel might not automatically persist request headers to response)
        // Note: The ApiResponse trait also reads from request header.
        $response->headers->set('X-Trace-ID', $traceId);

        return $response;
    }
}
