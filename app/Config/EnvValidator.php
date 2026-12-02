<?php

declare(strict_types=1);

namespace App\Config;

use RuntimeException;

final class EnvValidator
{
    /**
     * @var list<string>
     */
    private const REQUIRED_VARS = [
        'APP_ENV',
        'APP_URL',
        'PORT',
        'API_PREFIX',
        'SWAGGER_PATH',
        'CORS_ORIGIN',
    ];

    public static function validate(): void
    {
        $missing = [];
        foreach (self::REQUIRED_VARS as $key) {
            $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
            if ($value === false || $value === '') {
                $missing[] = $key;
            }
        }

        if ($missing !== []) {
            throw new RuntimeException(
                sprintf('Missing required environment variables: %s', implode(', ', $missing)),
            );
        }

        $port = (int) ($_ENV['PORT'] ?? $_SERVER['PORT'] ?? getenv('PORT'));
        if ($port < 1 || $port > 65535) {
            throw new RuntimeException(sprintf('Invalid PORT value: %d. Must be between 1 and 65535.', $port));
        }
    }
}
