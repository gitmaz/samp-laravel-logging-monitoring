<?php

use App\Observability\AlertManager;
use App\Observability\LogBuffer;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Prometheus\CollectorRegistry;
use Prometheus\RenderTextFormat;

Route::get('/health', fn () => response()->json(['ok' => true]));

Route::get('/api/v1/logs/search', function (LogBuffer $buffer) {
    $correlationId = request()->query('correlationId', '');
    $logs = $buffer->search(
        level:   request()->query('level', ''),
        keyword: request()->query('keyword', ''),
        correlationId: $correlationId,
        limit:   (int) request()->query('limit', 50),
    );
    return response()->json(['logs' => $logs, 'count' => count($logs)]);
});

Route::get('/api/v1/alerts', function (AlertManager $alerts) {
    return response()->json([
        'alert' => [
            'active' => $alerts->isAlertFiring(),
        ],
    ]);
});

Route::post('/api/v1/test-error', function (Request $request, LogBuffer $buffer, AlertManager $alerts) {
    $correlationId = $request->header('X-Correlation-Id') ?: $request->header('x-correlation-id');

    $buffer->push([
        'level'         => 'error',
        'message'       => 'Test error endpoint',
        'correlationId' => $correlationId,
        'ts'            => now()->toISOString(),
    ]);
    $alerts->record();

    abort(500, 'Test error endpoint');
});

Route::get('/metrics', function (CollectorRegistry $registry) {
    $renderer = new RenderTextFormat();
    return response($renderer->render($registry->getMetricFamilySamples()))
        ->header('Content-Type', RenderTextFormat::MIME_TYPE);
});
