<?php

namespace App\Http\Requests\Session;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreSessionRequest',
    properties: [
        new OA\Property(property: 'title', type: 'string'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'type', type: 'string', enum: ['video', 'assignment', 'exam']),
        new OA\Property(property: 'is_free_preview', type: 'boolean', nullable: true),
        new OA\Property(property: 'order', type: 'integer', nullable: true),
        new OA\Property(property: 'video_file', type: 'string', format: 'binary', nullable: true, description: 'Required for video type'),
        new OA\Property(property: 'instructions', type: 'string', nullable: true, description: 'Required for assignment type'),
        new OA\Property(property: 'due_days', type: 'integer', nullable: true),
        new OA\Property(property: 'questions', type: 'string', nullable: true, description: 'JSON string - required for exam type'),
        new OA\Property(property: 'pass_score', type: 'integer', nullable: true),
    ]
)]
class StoreSessionRequest extends FormRequest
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
            'type' => ['required', 'string', 'in:video,assignment,exam'],
            'is_free_preview' => ['sometimes', 'boolean'],
            'order' => ['sometimes', 'integer', 'min:0'],
            'video_file' => ['required_if:type,video', 'nullable', 'file', 'mimes:mp4,mov,avi', 'max:512000'],
            'instructions' => ['required_if:type,assignment', 'nullable', 'string'],
            'due_days' => ['nullable', 'integer', 'min:1'],
            'questions' => ['required_if:type,exam', 'nullable', 'json'],
            'pass_score' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }
}
