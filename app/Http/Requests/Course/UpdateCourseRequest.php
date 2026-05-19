<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateCourseRequest',
    properties: [
        new OA\Property(property: 'title', type: 'string', description: 'Course title'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'thumbnail', type: 'string', format: 'binary', nullable: true),
        new OA\Property(property: 'price', type: 'number', format: 'float', nullable: true),
        new OA\Property(property: 'is_published', type: 'boolean', nullable: true),
    ]
)]
class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
