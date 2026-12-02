<?php

declare(strict_types=1);

namespace App\Modules\Example\Request;

use Hyperf\Validation\Request\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'CreateExampleRequest',
    required: ['title'],
    properties: [
        new OA\Property(property: 'title', type: 'string', maxLength: 120, example: 'New Example'),
        new OA\Property(property: 'description', type: 'string', maxLength: 500, nullable: true, example: 'Details'),
    ],
)]
final class CreateExampleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:1|max:120',
            'description' => 'nullable|string|max:500',
        ];
    }
}
