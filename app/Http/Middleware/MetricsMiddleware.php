<?php

namespace App\Http\Middleware;

use App\Observability\AlertManager;
use Closure;
use Illuminate\Http\Request;
use Prometheus\CollectorRegistry;
use Symfony\Component\HttpFoundation\Response;

class MetricsMiddleware
{
    public function __construct(
        private readonly CollectorRegistry $registry,
        private readonly AlertManager      $alerts,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $start    = microtime(true);
        $response = $next($request);
        $duration = (microtime(true) - $start) * 1000;
        $status   = $response->getStatusCode();
        $route    = $request->route()?->uri() ?? 'unknown';

        try {
            $this->registry->getOrRegisterCounter('app', 'request_total', 'Total HTTP requests', ['method', 'route', 'status'])
                ->inc([$request->method(), $route, (string) $status]);

            $this->registry->getOrRegisterHistogram('app', 'request_duration_ms', 'Request duration ms', ['method', 'route', 'status'], [5, 10, 25, 50, 100, 200, 500, 1000])
                ->observe($duration, [$request->method(), $route, (string) $status]);

            if ($status >= 500) {
                $this->registry->getOrRegisterCounter('app', 'error_total', 'Total errors', ['route'])
                    ->inc([$route]);
                $this->alerts->record();
            }
        } catch (\Throwable) {
            // never break the request
        }

        return $response;
    }
}
