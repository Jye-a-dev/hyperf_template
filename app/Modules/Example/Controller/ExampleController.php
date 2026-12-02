<?php

declare(strict_types=1);

namespace App\Modules\Example\Controller;

use App\Modules\Example\Request\CreateExampleRequest;
use App\Modules\Example\Request\UpdateExampleRequest;
use App\Modules\Example\Service\ExampleService;
use App\Support\ApiResponse;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\DeleteMapping;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Annotation\PatchMapping;
use Hyperf\HttpServer\Annotation\PostMapping;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Hyperf\RateLimit\Annotation\RateLimit;
use OpenApi\Attributes as OA;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;

#[Controller(prefix: '/api/examples')]
#[RateLimit(create: 60, capacity: 60)]
final class ExampleController
{
    public function __construct(
        private readonly ExampleService $exampleService,
    ) {
    }

    #[GetMapping(path: '')]
    #[OA\Get(
        path: '/api/examples',
        summary: 'List all examples',
        tags: ['Examples'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of examples',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/ExampleDto'),
                        ),
                        new OA\Property(property: 'message', type: 'string', example: 'OK'),
                        new OA\Property(property: 'timestamp', type: 'string', format: 'date-time'),
                    ],
                ),
            ),
        ],
    )]
    public function index(ResponseInterface $response): PsrResponseInterface
    {
        return ApiResponse::success($response, $this->exampleService->list());
    }

    #[GetMapping(path: '/{id}')]
    #[OA\Get(
        path: '/api/examples/{id}',
        summary: 'Get example by ID',
        tags: ['Examples'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Example found'),
            new OA\Response(response: 404, description: 'Example not found'),
        ],
    )]
    public function show(string $id, ResponseInterface $response): PsrResponseInterface
    {
        return ApiResponse::success($response, $this->exampleService->findOrFail($id));
    }

    #[PostMapping(path: '')]
    #[OA\Post(
        path: '/api/examples',
        summary: 'Create a new example',
        tags: ['Examples'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/CreateExampleRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Example created'),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function store(CreateExampleRequest $request, ResponseInterface $response): PsrResponseInterface
    {
        /** @var array{title: string, description?: string|null} $validated */
        $validated = $request->validated();
        $item = $this->exampleService->create(
            title: $validated['title'],
            description: $validated['description'] ?? null,
        );

        return ApiResponse::success($response, $item, 'Created', 201);
    }

    #[PatchMapping(path: '/{id}')]
    #[OA\Patch(
        path: '/api/examples/{id}',
        summary: 'Update an example',
        tags: ['Examples'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateExampleRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Example updated'),
            new OA\Response(response: 404, description: 'Example not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function update(string $id, UpdateExampleRequest $request, ResponseInterface $response): PsrResponseInterface
    {
        /** @var array{title?: string, description?: string|null} $validated */
        $validated = $request->validated();
        $item = $this->exampleService->update(
            id: $id,
            title: $validated['title'] ?? null,
            description: $validated['description'] ?? null,
        );

        return ApiResponse::success($response, $item, 'Updated');
    }

    #[DeleteMapping(path: '/{id}')]
    #[OA\Delete(
        path: '/api/examples/{id}',
        summary: 'Delete an example',
        tags: ['Examples'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Example deleted'),
            new OA\Response(response: 404, description: 'Example not found'),
        ],
    )]
    public function destroy(string $id, ResponseInterface $response): PsrResponseInterface
    {
        $this->exampleService->delete($id);

        return ApiResponse::success($response, null, 'Deleted');
    }
}
