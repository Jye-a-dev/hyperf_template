<?php

declare(strict_types=1);

namespace App\Middleware;

use Hyperf\HttpMessage\Stream\SwooleStream;

use function Hyperf\Support\env;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

final class CorsMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $origin = (string) env('CORS_ORIGIN', '*');

        if ($request->getMethod() === 'OPTIONS') {
            $response = new \Hyperf\HttpMessage\Server\Response();

            return $this->withCorsHeaders($response, $origin)
                ->withStatus(204)
                ->withBody(new SwooleStream(''));
        }

        $response = $handler->handle($request);

        return $this->withCorsHeaders($response, $origin);
    }

    private function withCorsHeaders(ResponseInterface $response, string $origin): ResponseInterface
    {
        return $response
            ->withHeader('Access-Control-Allow-Origin', $origin)
            ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS')
            ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Request-ID')
            ->withHeader('Access-Control-Expose-Headers', 'X-Request-ID')
            ->withHeader('Access-Control-Max-Age', '86400');
    }
}
