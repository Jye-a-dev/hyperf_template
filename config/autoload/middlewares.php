<?php

declare(strict_types=1);

use App\Middleware\CorsMiddleware;
use App\Middleware\RequestIdMiddleware;
use App\Middleware\SecurityHeadersMiddleware;
use Hyperf\Validation\Middleware\ValidationMiddleware;

return [
    'http' => [
        RequestIdMiddleware::class,
        CorsMiddleware::class,
        SecurityHeadersMiddleware::class,
        ValidationMiddleware::class,
    ],
];
