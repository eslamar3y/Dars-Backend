<?php

use App\Models\Course;
use App\Models\User;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('student cannot access paid course lessons without enrollment', function () {
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->create(['price' => 50]);

    $token = auth()->login($student);

    $this->withToken($token)
        ->getJson("/api/courses/{$course->id}/lessons")
        ->assertForbidden();
});

test('enrolled student can access course content', function () {
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->create(['price' => 50]);

    $student->enrollments()->create(['course_id' => $course->id, 'enrolled_at' => now()]);

    $token = auth()->login($student);

    $this->withToken($token)
        ->getJson("/api/courses/{$course->id}/lessons")
        ->assertOk();
});

test('instructor can create course', function () {
    $instructor = User::factory()->create(['role' => 'instructor']);
    $token = auth()->login($instructor);

    $this->withToken($token)
        ->postJson('/api/instructor/courses', [
            'title' => 'Laravel Mastery',
            'description' => 'Full Laravel course',
            'price' => 99.99,
        ])
        ->assertCreated()
        ->assertJsonPath('data.title', 'Laravel Mastery');
});

test('unauthenticated user cannot access admin routes', function () {
    $this->getJson('/api/admin/users')
        ->assertUnauthorized();
});

test('student role cannot access instructor routes', function () {
    $student = User::factory()->create(['role' => 'student']);
    $token = auth()->login($student);

    $this->withToken($token)
        ->postJson('/api/instructor/courses', ['title' => 'Test'])
        ->assertForbidden();
});
