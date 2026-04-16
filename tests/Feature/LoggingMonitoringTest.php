<?php

use App\Observability\AlertManager;
use App\Observability\LogBuffer;

beforeEach(function () {
    LogBuffer::_clear();
    AlertManager::_clear();
});

it('echoes x-correlation-id header', function () {
    $corr = 'corr-1';

    $res = $this->withHeader('x-correlation-id', $corr)->getJson('/health');
    $res->assertOk();
    $res->assertJson(['ok' => true]);
    $res->assertHeader('X-Correlation-Id', $corr);
});

it('records error, triggers alert, and searchable logs by correlation id', function () {
    config([
        'observability.alert_error_threshold' => 1,
        'observability.alert_window_sec' => 60,
    ]);

    $corr = 'corr-err-1';

    $errRes = $this->withHeader('x-correlation-id', $corr)->post('/api/v1/test-error');
    $errRes->assertStatus(500);

    $alertRes = $this->getJson('/api/v1/alerts');
    $alertRes->assertOk();
    $alertRes->assertJsonPath('alert.active', true);

    $searchUrl = '/api/v1/logs/search?correlationId=' . rawurlencode($corr) . '&level=error';
    $searchRes = $this->withHeader('x-correlation-id', $corr)->getJson($searchUrl);
    $searchRes->assertOk();
    $searchRes->assertJsonPath('count', 1); // with test-error we record exactly one error
});

