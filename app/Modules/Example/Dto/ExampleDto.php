<?php

declare(strict_types=1);

namespace App\Modules\Example\Dto;

use JsonSerializable;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ExampleDto',
    title: 'Example',
    required: ['id', 'title', 'createdAt', 'updatedAt'],
)]
final readonly class ExampleDto implements JsonSerializable
{
    public function __construct(
        #[OA\Property(type: 'string', example: '1')]
        public string $id,
        #[OA\Property(type: 'string', example: 'Sample Item')]
        public string $title,
        #[OA\Property(type: 'string', nullable: true, example: 'Optional description')]
        public ?string $description,
        #[OA\Property(type: 'string', format: 'date-time')]
        public string $createdAt,
        #[OA\Property(type: 'string', format: 'date-time')]
        public string $updatedAt,
    ) {
    }

    /**
     * @return array<string, string|null>
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
