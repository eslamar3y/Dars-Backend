<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreCourseRequest',
    properties: [
        new OA\Property(property: 'title', type: 'string', description: 'Course title'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'thumbnail', type: 'string', format: 'binary', nullable: true, description: 'Course thumbnail image'),
        new OA\Property(property: 'price', type: 'number', format: 'float', nullable: true, description: 'Course price (defaults to 0 for free)'),
    ]
)]
class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
