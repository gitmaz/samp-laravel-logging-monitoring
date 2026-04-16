<?php

namespace App\Observability;

/**
 * Circular in-memory buffer for recent log entries.
 */
class LogBuffer
{
    private static array $buffer = [];
    private static int   $limit = 500;

    public function __construct()
    {
        self::$limit = (int) config('observability.log_in_memory_limit', 500);
    }

    public function push(array $entry): void
    {
        self::$buffer[] = $entry;
        if (count(self::$buffer) > self::$limit) {
            array_shift(self::$buffer);
        }
    }

    public static function _clear(): void
    {
        self::$buffer = [];
    }

    public function search(string $level = '', string $keyword = '', string $correlationId = '', int $limit = 50): array
    {
        $results = array_filter(self::$buffer, function (array $e) use ($level, $keyword, $correlationId) {
            if ($level && ($e['level'] ?? '') !== $level) return false;
            if ($correlationId && ($e['correlationId'] ?? '') !== $correlationId) return false;
            if ($keyword && ! str_contains((string) ($e['message'] ?? ''), $keyword)) return false;
            return true;
        });

        return array_slice(array_values($results), -$limit);
    }
}
