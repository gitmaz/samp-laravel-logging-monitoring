<?php

namespace App\Observability;

/**
 * Simple time-windowed error counter for alerting.
 */
class AlertManager
{
    private static array $errors = [];

    public function record(): void
    {
        self::$errors[] = microtime(true);
    }

    public function currentCount(): int
    {
        $window     = (int) config('observability.alert_window_sec', 60);
        $threshold  = microtime(true) - $window;
        self::$errors = array_filter(self::$errors, fn ($t) => $t >= $threshold);

        return count(self::$errors);
    }

    public function isAlertFiring(): bool
    {
        return $this->currentCount() >= (int) config('observability.alert_error_threshold', 10);
    }

    public static function _clear(): void
    {
        self::$errors = [];
    }
}
