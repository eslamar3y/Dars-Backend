<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Session;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@course.test',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
        ]);

        $instructor = User::factory()->create([
            'name' => 'Instructor Ahmed',
            'email' => 'instructor@course.test',
            'password' => bcrypt('12345678'),
            'role' => 'instructor',
        ]);

        $student = User::factory()->create([
            'name' => 'Student Ali',
            'email' => 'student@course.test',
            'password' => bcrypt('12345678'),
            'role' => 'student',
        ]);

        $course = Course::factory()->create([
            'instructor_id' => $instructor->id,
            'title' => 'Laravel from Zero to Hero',
            'description' => 'Complete Laravel course covering basics to advanced topics.',
            'price' => 99.99,
            'is_published' => true,
            'approved_at' => now(),
        ]);

        Course::factory()->create([
            'instructor_id' => $instructor->id,
            'title' => 'Vue.js Crash Course',
            'description' => 'Learn Vue.js quickly.',
            'price' => 49.99,
            'is_published' => true,
            'approved_at' => now(),
        ]);

        Course::factory()->create([
            'instructor_id' => $instructor->id,
            'title' => 'Free Introduction to PHP',
            'description' => 'Free course for beginners.',
            'price' => 0,
            'is_published' => true,
            'approved_at' => now(),
        ]);

        $lesson1 = Lesson::factory()->create([
            'course_id' => $course->id,
            'title' => 'Introduction to Laravel',
            'description' => 'What is Laravel and why use it.',
            'order' => 1,
        ]);

        $lesson2 = Lesson::factory()->create([
            'course_id' => $course->id,
            'title' => 'Routing & Controllers',
            'description' => 'Understanding routes and controllers.',
            'order' => 2,
        ]);

        Session::factory()->create([
            'lesson_id' => $lesson1->id,
            'title' => 'What is Laravel?',
            'type' => 'video',
            'is_free_preview' => true,
            'order' => 1,
        ]);

        Session::factory()->create([
            'lesson_id' => $lesson1->id,
            'title' => 'Installing Laravel',
            'type' => 'video',
            'order' => 2,
        ]);

        Session::factory()->create([
            'lesson_id' => $lesson2->id,
            'title' => 'Basic Routing',
            'type' => 'video',
            'order' => 1,
        ]);

        Session::factory()->create([
            'lesson_id' => $lesson2->id,
            'title' => 'Quiz: Routing Basics',
            'type' => 'exam',
            'order' => 2,
        ]);

        $student->enrollments()->create([
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);
    }
}
