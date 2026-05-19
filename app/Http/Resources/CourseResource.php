<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $isEnrolled = $user?->isStudent() && $user->isEnrolledIn($this->resource);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'thumbnail' => $this->thumbnail
                ? asset("storage/{$this->thumbnail}")
                : null,
            'price' => $this->price,
            'is_free' => $this->isFree(),
            'is_published' => $this->is_published,
            'approved_at' => $this->approved_at?->toIso8601String(),
            'instructor' => new UserResource($this->whenLoaded('instructor')),
            'lessons_count' => $this->whenLoaded('lessons', fn() => $this->lessons->count()),
            'enrollments_count' => $this->when(
                isset($this->enrollments_count),
                $this->enrollments_count
            ),
            'is_enrolled' => $isEnrolled,
            'lessons' => LessonResource::collection($this->whenLoaded('lessons')),
            'created_at' => $this->created_at->toDateString(),
        ];
    }
}
