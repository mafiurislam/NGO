<?php

$dbPath = env('DB_DATABASE');
if (!$dbPath) {
    $dbPath = database_path('database.sqlite');
} elseif (!preg_match('/^(\/|[A-Za-z]:[\\\\\/])/', $dbPath)) {
    $dbPath = base_path($dbPath);
}

return [
    'default' => env('DB_CONNECTION', 'sqlite'),
    'connections' => [
        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => $dbPath,
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
            'busy_timeout' => 5000,
            'journal_mode' => env('DB_JOURNAL_MODE', 'DELETE'),
            'synchronous' => 'NORMAL',
        ],
    ],
    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],
];
