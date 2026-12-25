<?php

return [
    'business_timezone' => env('YODAMEN_TIMEZONE', 'Asia/Manila'),

    'authentication' => [
        'session_minutes' => (int) env('YODAMEN_SESSION_MINUTES', 360),
        'max_failed_attempts' => (int) env('YODAMEN_MAX_FAILED_ATTEMPTS', 5),
        'lock_minutes' => (int) env('YODAMEN_LOCK_MINUTES', 15),
        'minimum_access_code_length' => (int) env('YODAMEN_MIN_ACCESS_CODE_LENGTH', 6),
    ],

    'attendance' => [
        // Time Out up to this many minutes past the scheduled shift end is not overtime.
        // Past the grace period, overtime counts in full from the shift end
        // (e.g. 40 minutes past = 40 minutes OT). Early Time In never counts.
        'ot_grace_minutes' => (int) env('YODAMEN_OT_GRACE_MINUTES', 15),
    ],
];
