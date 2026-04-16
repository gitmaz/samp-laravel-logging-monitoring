# Developer Notes - Laravel Logging & Monitoring

## Core Snippets

```php
// app/Http/Middleware/CorrelationIdMiddleware.php
$correlationId = (is_string($incoming) && trim($incoming) !== '') ? trim($incoming) : (string) Str::uuid();
$response->headers->set('X-Correlation-Id', $correlationId);
```

```php
// app/Observability/LogBuffer.php
self::$buffer[] = $entry;
if (count(self::$buffer) > self::$limit) {
    array_shift(self::$buffer);
}
```

```php
// app/Observability/AlertManager.php
self::$errors = array_filter(self::$errors, fn ($t) => $t >= (microtime(true) - $window));
return count(self::$errors) >= $threshold;
```

## Why It Matters

- Correlation IDs make request-level tracing consistent across logs.
- In-memory log buffer enables fast search without external infra.
- Windowed alerting demonstrates threshold-based SRE behavior.

## Test Mapping

- `LoggingMonitoringTest` verifies header propagation.
- `LoggingMonitoringTest` verifies error-triggered alert and log search.
