<?php

namespace Database\Factories;

use App\Models\Foundation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Foundation>
 */
class FoundationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'type' => $this->faker->randomElement(['medical', 'social', 'educational', 'other']),
            'phone' => $this->faker->phoneNumber(),
            'location' => $this->faker->city(),
            'is_verified' => true,
            'user_id' => User::factory(),
        ];
    }
}
