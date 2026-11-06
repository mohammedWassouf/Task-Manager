<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::whereDoesntHave('profile')->inRandomOrder()->first()->id ?? User::factory(),
            'phone' => fake()->phoneNumber(),
            'adress' => fake()->address(),
            'date_of_birth' => fake()->date('Y-m-d'),
            'bio' => fake()->sentence(),
            'image' => fake()->imageUrl()
        ];
    }
}
