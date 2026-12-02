<?php

declare(strict_types=1);

namespace App\Controller;

use App\Support\ApiResponse;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Hyperf\RateLimit\Annotation\RateLimit;

use function Hyperf\Support\env;

use OpenApi\Attributes as OA;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;

#[Controller(prefix: '/api/health')]
#[RateLimit(create: 60, capacity: 60)]
final class HealthController
{
    #[GetMapping(path: '')]
    #[OA\Get(
        path: '/api/health',
        summary: 'Health check endpoint',
        tags: ['System'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Service is healthy',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'status', type: 'string', example: 'ok'),
                                new OA\Property(property: 'env', type: 'string', example: 'development'),
                                new OA\Property(property: 'php', type: 'string', example: '8.3.0'),
                            ],
                        ),
                        new OA\Property(property: 'message', type: 'string', example: 'Service is healthy'),
                        new OA\Property(property: 'timestamp', type: 'string', format: 'date-time'),
                    ],
                ),
            ),
        ],
    )]
    public function index(ResponseInterface $response): PsrResponseInterface
    {
        return ApiResponse::success($response, [
            'status' => 'ok',
            'env' => (string) env('APP_ENV', 'development'),
            'php' => PHP_VERSION,
        ], 'Service is healthy');
    }
}
