<?php

namespace Database\Factories;

use App\Enums\JourneyStatus;
use App\Models\IntendedParent;
use App\Models\Journey;
use App\Models\Surrogate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Journey>
 */
class JourneyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'surrogate_id' => Surrogate::factory(),
            'intended_parent_id' => IntendedParent::factory(),
            'status' => JourneyStatus::Proposed,
            'clinic' => fake()->randomElement(['Pacific Fertility', 'Bay IVF Center', 'Sunrise Reproductive']),
            'matched_on' => fake()->dateTimeBetween('-3 months', 'now'),
        ];
    }
}
