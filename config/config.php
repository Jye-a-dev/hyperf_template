<?php

declare(strict_types=1);

use Hyperf\Contract\StdoutLoggerInterface;

use function Hyperf\Support\env;

use Psr\Log\LogLevel;

return [
    'app_name' => env('APP_NAME', 'hyperf-api'),
    'app_env' => env('APP_ENV', 'development'),
    'scan_cacheable' => env('SCAN_CACHEABLE', false),
    StdoutLoggerInterface::class => [
        'log_level' => [
            LogLevel::ALERT,
            LogLevel::CRITICAL,
            LogLevel::DEBUG,
            LogLevel::EMERGENCY,
            LogLevel::ERROR,
            LogLevel::INFO,
            LogLevel::NOTICE,
            LogLevel::WARNING,
        ],
    ],
];
