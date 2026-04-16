# Features — Design #10: Logging & Monitoring (Laravel)

- Structured JSON logging via Laravel's `LOG_CHANNEL=stack` with context binding
- `CorrelationIdMiddleware` — propagates `X-Correlation-Id` on every request/response
- `LogBuffer` — circular in-memory store; `GET /api/v1/logs/search?level=error&keyword=foo`
- `AlertManager` — time-windowed error counter; `GET /api/v1/alerts`
- `MetricsMiddleware` — records per-request `prometheus/client_php` counters + histograms
- `GET /metrics` — Prometheus-compatible metrics endpoint
- `GET /api/v1/test-error` — forces a 500 to demo alert triggering
