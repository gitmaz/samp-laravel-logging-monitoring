<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CorrelationIdMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $incoming      = $request->header('X-Correlation-Id');
        $correlationId = (is_string($incoming) && trim($incoming) !== '') ? trim($incoming) : (string) Str::uuid();

        $request->merge(['_correlationId' => $correlationId]);
        $request->headers->set('X-Correlation-Id', $correlationId);

        $response = $next($request);
        $response->headers->set('X-Correlation-Id', $correlationId);

        return $response;
    }
}
