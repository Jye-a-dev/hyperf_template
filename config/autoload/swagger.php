<?php

declare(strict_types=1);

use function Hyperf\Support\env;

return [
    // Disabled because App\Controller\SwaggerController serves /docs, /docs-json, and /openapi.json on PORT.
    'enable' => false,
    'port' => 9500,
    'json_dir' => BASE_PATH . '/runtime/swagger',
    'html' => null,
    'url' => (string) env('SWAGGER_PATH', '/docs'),
    'auto_generate' => true,
    'scan' => [
        'paths' => [
            BASE_PATH . '/app',
        ],
    ],
    'processors' => [],
];
