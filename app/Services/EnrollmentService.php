<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class EnrollmentService
{
    public function getStudentCourses(User $student): LengthAwarePaginator
    {
        return $student->enrolledCourses()
            ->with(['instructor:id,name,role,created_at'])
            ->withCount('lessons')
            ->latest()
            ->paginate(15);
    }

    public function enroll(User $student, Course $course): Enrollment
    {
        return Enrollment::firstOrCreate([
            'student_id' => $student->id,
            'course_id' => $course->id,
        ], [
            'enrolled_at' => now(),
        ]);
    }
}
