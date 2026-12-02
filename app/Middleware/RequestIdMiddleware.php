<?php

declare(strict_types=1);

namespace App\Middleware;

use Hyperf\Context\Context;
use Hyperf\Logger\LoggerFactory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

final class RequestIdMiddleware implements MiddlewareInterface
{
    public const HEADER = 'X-Request-ID';

    private LoggerInterface $logger;

    public function __construct(LoggerFactory $loggerFactory)
    {
        $this->logger = $loggerFactory->get('http');
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $requestId = $request->getHeaderLine(self::HEADER);
        if ($requestId === '') {
            $requestId = bin2hex(random_bytes(16));
        }

        Context::set(self::HEADER, $requestId);
        $request = $request->withHeader(self::HEADER, $requestId);

        $start = microtime(true);
        $response = $handler->handle($request);
        $durationMs = round((microtime(true) - $start) * 1000, 2);

        $this->logger->info('http_request', [
            'request_id' => $requestId,
            'method' => $request->getMethod(),
            'path' => $request->getUri()->getPath(),
            'status' => $response->getStatusCode(),
            'duration_ms' => $durationMs,
        ]);

        return $response->withHeader(self::HEADER, $requestId);
    }
}
