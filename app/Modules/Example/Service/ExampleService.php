<?php

declare(strict_types=1);

namespace App\Modules\Example\Service;

use App\Modules\Example\Dto\ExampleDto;
use DateTimeImmutable;
use DateTimeInterface;
use Hyperf\HttpMessage\Exception\NotFoundHttpException;

final class ExampleService
{
    /**
     * @var array<int|string, ExampleDto>
     */
    private array $items = [];

    private int $sequence = 1;

    public function __construct()
    {
        $now = (new DateTimeImmutable())->format(DateTimeInterface::ATOM);
        $this->items['1'] = new ExampleDto(
            id: '1',
            title: 'Starter Example',
            description: 'Default seeded example item',
            createdAt: $now,
            updatedAt: $now,
        );
        $this->sequence = 2;
    }

    /**
     * @return list<ExampleDto>
     */
    public function list(): array
    {
        return array_values($this->items);
    }

    public function findOrFail(string $id): ExampleDto
    {
        if (! isset($this->items[$id])) {
            throw new NotFoundHttpException(sprintf('Example [%s] not found.', $id));
        }

        return $this->items[$id];
    }

    public function create(string $title, ?string $description = null): ExampleDto
    {
        $id = (string) $this->sequence++;
        $now = (new DateTimeImmutable())->format(DateTimeInterface::ATOM);

        $dto = new ExampleDto(
            id: $id,
            title: $title,
            description: $description,
            createdAt: $now,
            updatedAt: $now,
        );

        $this->items[$id] = $dto;

        return $dto;
    }

    public function update(string $id, ?string $title = null, ?string $description = null): ExampleDto
    {
        $existing = $this->findOrFail($id);
        $now = (new DateTimeImmutable())->format(DateTimeInterface::ATOM);

        $updated = new ExampleDto(
            id: $existing->id,
            title: $title ?? $existing->title,
            description: $description ?? $existing->description,
            createdAt: $existing->createdAt,
            updatedAt: $now,
        );

        $this->items[$id] = $updated;

        return $updated;
    }

    public function delete(string $id): void
    {
        $this->findOrFail($id);
        unset($this->items[$id]);
    }
}
