<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Session;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProgressService
{
    public function completeSession(User $student, Session $session): void
    {
        DB::table('student_session_progress')->updateOrInsert(
            [
                'student_id' => $student->id,
                'session_id' => $session->id,
            ],
            [
                'completed_at' => now(),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function getCourseProgress(User $student, Course $course): array
    {
        $totalSessions = $course->lessons()
            ->withCount('sessions')
            ->get()
            ->sum('sessions_count');

        $completedSessions = DB::table('student_session_progress')
            ->join('course_sessions', 'student_session_progress.session_id', '=', 'course_sessions.id')
            ->join('lessons', 'course_sessions.lesson_id', '=', 'lessons.id')
            ->where('lessons.course_id', $course->id)
            ->where('student_session_progress.student_id', $student->id)
            ->whereNotNull('completed_at')
            ->count();

        $percentage = $totalSessions > 0
            ? round(($completedSessions / $totalSessions) * 100)
            : 0;

        return [
            'completed' => $completedSessions,
            'total' => $totalSessions,
            'percentage' => $percentage,
        ];
    }
}
