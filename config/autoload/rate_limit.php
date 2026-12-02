<?php

declare(strict_types=1);

use function Hyperf\Support\env;

return [
    'create' => (int) env('RATE_LIMIT_MAX', 60),
    'consume' => 1,
    'capacity' => (int) env('RATE_LIMIT_MAX', 60),
    'limitCallback' => [],
    'waitTimeout' => 1,
];
