<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();

        $canAccess = $this->is_free_preview
            || ($user?->isAdmin())
            || ($user?->isInstructor() && $this->lesson->course->instructor_id === $user->id)
            || ($user?->isStudent() && $user->isEnrolledIn($this->lesson->course));

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type->value,
            'is_free_preview' => $this->is_free_preview,
            'order' => $this->order,
            'content' => $this->when($canAccess, fn() => $this->buildContent()),
            'locked' => !$canAccess,
        ];
    }

    private function buildContent(): ?array
    {
        return match ($this->type->value) {
            'video' => $this->video
                ? ['url' => asset("storage/{$this->video->file_path}"), 'duration' => $this->video->duration_seconds]
                : null,
            'assignment' => $this->assignment
                ? ['instructions' => $this->assignment->instructions, 'due_days' => $this->assignment->due_days]
                : null,
            'exam' => $this->exam
                ? ['questions' => $this->exam->questions, 'pass_score' => $this->exam->pass_score]
                : null,
            default => null,
        };
    }
}
