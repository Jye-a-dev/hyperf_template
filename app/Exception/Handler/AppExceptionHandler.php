<?php

declare(strict_types=1);

namespace App\Exception\Handler;

use DateTimeImmutable;
use DateTimeInterface;
use Hyperf\Context\Context;
use Hyperf\Contract\StdoutLoggerInterface;
use Hyperf\ExceptionHandler\ExceptionHandler;
use Hyperf\HttpMessage\Exception\HttpException;
use Hyperf\HttpMessage\Stream\SwooleStream;

use function Hyperf\Support\env;

use Hyperf\Validation\ValidationException;
use Psr\Http\Message\MessageInterface;
use Psr\Http\Message\ResponseInterface;
use Throwable;

final class AppExceptionHandler extends ExceptionHandler
{
    public function __construct(
        private readonly StdoutLoggerInterface $logger,
    ) {
    }

    public function handle(Throwable $throwable, ResponseInterface $response): MessageInterface
    {
        $this->stopPropagation();

        $statusCode = 500;
        $message = 'Internal Server Error';
        $data = null;

        if ($throwable instanceof ValidationException) {
            $statusCode = 422;
            $message = 'Validation failed';
            $data = $throwable->validator->errors()->getMessages();
        } elseif ($throwable instanceof HttpException) {
            $statusCode = $throwable->getStatusCode();
            $message = $throwable->getMessage() !== '' ? $throwable->getMessage() : 'HTTP Error';
        } elseif (env('APP_ENV', 'development') !== 'production') {
            $message = $throwable->getMessage();
        }

        if ($statusCode >= 500) {
            $this->logger->error(sprintf(
                '[%s] %s in %s:%d',
                (string) Context::get('X-Request-ID', 'unknown'),
                $throwable->getMessage(),
                $throwable->getFile(),
                $throwable->getLine(),
            ));
        }

        $payload = json_encode([
            'success' => false,
            'data' => $data,
            'message' => $message,
            'timestamp' => (new DateTimeImmutable())->format(DateTimeInterface::ATOM),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withStatus($statusCode)
            ->withBody(new SwooleStream($payload !== false ? $payload : '{"success":false}'));
    }

    public function isValid(Throwable $throwable): bool
    {
        return true;
    }
}
