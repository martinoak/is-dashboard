<?php

namespace Database\Factories;

use App\Enums\AppointmentType;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(AppointmentType::cases());

        return [
            'title' => $type->label(),
            'type' => $type,
            'starts_at' => fake()->dateTimeBetween('now', '+1 week')->setTime(fake()->numberBetween(9, 16), 0),
            'duration_minutes' => fake()->randomElement([30, 45, 60]),
            'location' => 'Video call',
        ];
    }
}
