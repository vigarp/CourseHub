<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'author' => fake()->name(),
            'content' => fake()->paragraphs(3, true),
            'image' => null,
            'status' => 'Terbit',
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'Draft']);
    }
}
