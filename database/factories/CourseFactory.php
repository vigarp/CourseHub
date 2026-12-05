<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'instructor' => fake()->name(),
            'duration' => '20 Jam (4 Minggu)',
            'image' => 'course-laravel.svg',
            'price' => 250000,
            'category' => 'Web Development',
            'description' => fake()->paragraph(),
        ];
    }
}
