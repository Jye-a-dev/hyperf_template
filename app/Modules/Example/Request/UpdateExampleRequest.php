<?php

declare(strict_types=1);

namespace App\Modules\Example\Request;

use Hyperf\Validation\Request\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateExampleRequest',
    properties: [
        new OA\Property(property: 'title', type: 'string', maxLength: 120, example: 'Updated Example'),
        new OA\Property(property: 'description', type: 'string', maxLength: 500, nullable: true, example: 'Updated details'),
    ],
)]
final class UpdateExampleRequest extends FormRequest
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
            'title' => 'sometimes|required|string|min:1|max:120',
            'description' => 'sometimes|nullable|string|max:500',
        ];
    }
}
