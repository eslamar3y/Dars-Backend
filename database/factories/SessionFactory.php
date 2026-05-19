<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\Session;
use Illuminate\Database\Eloquent\Factories\Factory;

class SessionFactory extends Factory
{
    protected $model = Session::class;

    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'type' => fake()->randomElement(['video', 'assignment', 'exam']),
            'is_free_preview' => false,
            'order' => fake()->numberBetween(1, 20),
        ];
    }

    public function freePreview(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_free_preview' => true,
        ]);
    }
}
