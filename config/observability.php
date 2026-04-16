<?php

return [
    'log_in_memory_limit'    => (int) env('LOG_IN_MEMORY_LIMIT', 500),
    'log_to_file'            => filter_var(env('LOG_TO_FILE', false), FILTER_VALIDATE_BOOLEAN),
    'log_file_path'          => env('LOG_FILE_PATH', storage_path('logs/app.jsonl')),
    'alert_error_threshold'  => (int) env('ALERT_ERROR_THRESHOLD', 10),
    'alert_window_sec'       => (int) env('ALERT_WINDOW_SEC', 60),
];
