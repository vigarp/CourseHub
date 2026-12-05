<?php

namespace Database\Factories;

use App\Models\CompanyProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompanyProfile>
 */
class CompanyProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'tagline' => fake()->sentence(4),
            'about' => fake()->paragraph(),
            'vision' => fake()->sentence(),
            'mission' => fake()->sentence(),
            'address' => fake()->address(),
            'phone' => '081234567890',
            'email' => fake()->safeEmail(),
            'image' => null,
        ];
    }
}
