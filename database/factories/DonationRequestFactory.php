<?php

namespace Database\Factories;

use App\Models\DonationRequest;
use App\Models\Foundation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DonationRequest>
 */
class DonationRequestFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = DonationRequest::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $target = $this->faker->numberBetween(1000, 100000);
        $donated = $this->faker->numberBetween(0, $target);

        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            'target_amount' => $target,
            'donated_amount' => $donated,
            'remaining_amount' => $target - $donated,
            'status' => 'Active',
            'image_path' => 'cases/default.jpg',
            'category' => $this->faker->randomElement(['medical', 'social', 'education', 'other']),
            'urgency' => $this->faker->randomElement(['Low', 'Medium', 'High']),
            'location' => $this->faker->city(),
            'foundation_id' => Foundation::factory(),
        ];
    }
}
