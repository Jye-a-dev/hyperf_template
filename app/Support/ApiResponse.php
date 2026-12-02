<?php

declare(strict_types=1);

namespace App\Support;

use DateTimeImmutable;
use DateTimeInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;

final class ApiResponse
{
    public static function success(
        ResponseInterface $response,
        mixed $data = null,
        string $message = 'OK',
        int $statusCode = 200,
    ): PsrResponseInterface {
        return $response->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
            'timestamp' => (new DateTimeImmutable())->format(DateTimeInterface::ATOM),
        ])->withStatus($statusCode);
    }

    public static function error(
        ResponseInterface $response,
        string $message = 'Error',
        int $statusCode = 400,
        mixed $data = null,
    ): PsrResponseInterface {
        return $response->json([
            'success' => false,
            'data' => $data,
            'message' => $message,
            'timestamp' => (new DateTimeImmutable())->format(DateTimeInterface::ATOM),
        ])->withStatus($statusCode);
    }
}
