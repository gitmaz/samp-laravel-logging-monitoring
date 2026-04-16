# samp-laravel-logging-monitoring

Laravel 11 — **Design #10: Logging & Monitoring** with correlation IDs + Prometheus.

## Setup

```bash
cd maz/laravel/samp-laravel-logging-monitoring
composer install && cp .env.example .env && php artisan key:generate
```

## Run

```bash
php artisan serve --port=8000
```

## API Highlights

- `GET /health`
- `GET /api/v1/logs/search`
- `GET /api/v1/alerts`
- `POST /api/v1/test-error`
- `GET /metrics`
- Correlation IDs flow via `X-Correlation-Id`

## Test Matrix

| Scope | Command | Expected |
|---|---|---|
| Full suite | `composer test` | All tests pass |
| Deep parity (logging/alerts) | `vendor/bin/pest --filter="LoggingMonitoringTest"` | Correlation ID, alert trigger, and log search assertions pass |

## Notes

- `POST /api/v1/test-error` is used by tests to create controlled error events.
- Metrics endpoint is Prometheus-compatible text format.
