<?php

namespace App\Http\Requests\Session;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateSessionRequest',
    properties: [
        new OA\Property(property: 'title', type: 'string'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'type', type: 'string', enum: ['video', 'assignment', 'exam']),
        new OA\Property(property: 'is_free_preview', type: 'boolean', nullable: true),
        new OA\Property(property: 'order', type: 'integer', nullable: true),
        new OA\Property(property: 'video_file', type: 'string', format: 'binary', nullable: true),
        new OA\Property(property: 'instructions', type: 'string', nullable: true),
        new OA\Property(property: 'due_days', type: 'integer', nullable: true),
        new OA\Property(property: 'questions', type: 'string', nullable: true, description: 'JSON string'),
        new OA\Property(property: 'pass_score', type: 'integer', nullable: true),
    ]
)]
class UpdateSessionRequest extends FormRequest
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
            'type' => ['sometimes', 'string', 'in:video,assignment,exam'],
            'is_free_preview' => ['sometimes', 'boolean'],
            'order' => ['sometimes', 'integer', 'min:0'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,mov,avi', 'max:512000'],
            'instructions' => ['nullable', 'string'],
            'due_days' => ['nullable', 'integer', 'min:1'],
            'questions' => ['nullable', 'json'],
            'pass_score' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }
}
