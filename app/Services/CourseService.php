<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class CourseService
{
    public function listPublished(array $filters): LengthAwarePaginator
    {
        return Course::query()
            ->published()
            ->with(['instructor:id,name,role,created_at', 'lessons'])
            ->withCount('enrollments')
            ->search($filters['search'] ?? null)
            ->filterByPrice($filters['min_price'] ?? null, $filters['max_price'] ?? null)
            ->when(isset($filters['sort']), fn($q) =>
                $q->orderBy($filters['sort'], $filters['direction'] ?? 'asc')
            , fn($q) => $q->latest())
            ->paginate(15);
    }

    public function createForInstructor(User $instructor, array $data): Course
    {
        $data['instructor_id'] = $instructor->id;
        $data['slug'] = Str::slug($data['title']);
        $data['is_published'] = false;

        $data = $this->handleThumbnail($data);

        return Course::create($data);
    }

    public function update(Course $course, array $data): Course
    {
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        $data = $this->handleThumbnail($data, $course);

        $course->update($data);
        return $course->fresh();
    }

    public function approve(Course $course): Course
    {
        $course->update(['approved_at' => now()]);
        return $course->fresh();
    }

    private function handleThumbnail(array $data, ?Course $course = null): array
    {
        if (!isset($data['thumbnail']) || !($data['thumbnail'] instanceof UploadedFile)) {
            return $data;
        }

        if ($course && $course->thumbnail) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($course->thumbnail);
        }

        $data['thumbnail'] = $data['thumbnail']->store('thumbnails', 'public');

        return $data;
    }
}
