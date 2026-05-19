<?php

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Session;
use App\Models\User;
use Illuminate\Support\Facades\DB;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('student can mark session as completed', function () {
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->create(['price' => 0]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    $session = Session::factory()->create(['lesson_id' => $lesson->id]);

    $student->enrollments()->create(['course_id' => $course->id, 'enrolled_at' => now()]);

    $token = auth()->login($student);

    $this->withToken($token)
        ->postJson("/api/courses/{$course->id}/sessions/{$session->id}/complete")
        ->assertOk()
        ->assertJsonPath('message', 'Session marked as completed.');

    $this->assertDatabaseHas('student_session_progress', [
        'student_id' => $student->id,
        'session_id' => $session->id,
    ]);
});

test('student can view course progress', function () {
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->create(['price' => 0]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    $session1 = Session::factory()->create(['lesson_id' => $lesson->id]);
    $session2 = Session::factory()->create(['lesson_id' => $lesson->id]);

    $student->enrollments()->create(['course_id' => $course->id, 'enrolled_at' => now()]);

    DB::table('student_session_progress')->insert([
        'student_id' => $student->id,
        'session_id' => $session1->id,
        'completed_at' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $token = auth()->login($student);

    $this->withToken($token)
        ->getJson("/api/courses/{$course->id}/progress")
        ->assertOk()
        ->assertJson([
            'completed' => 1,
            'total' => 2,
            'percentage' => 50,
        ]);
});
