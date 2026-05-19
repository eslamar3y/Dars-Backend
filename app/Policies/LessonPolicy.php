<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;

class LessonPolicy
{
    public function view(User $user, Lesson $lesson): bool
    {
        return $user->isAdmin() || $lesson->course->instructor_id === $user->id;
    }

    public function update(User $user, Lesson $lesson): bool
    {
        return $user->isAdmin() || $lesson->course->instructor_id === $user->id;
    }

    public function delete(User $user, Lesson $lesson): bool
    {
        return $user->isAdmin() || $lesson->course->instructor_id === $user->id;
    }
}
