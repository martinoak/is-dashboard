<?php

namespace Database\Factories;

use App\Enums\SurrogateStage;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Surrogate>
 */
class SurrogateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstNameFemale(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'date_of_birth' => fake()->dateTimeBetween('-38 years', '-22 years'),
            'city' => fake()->city(),
            'state' => fake()->stateAbbr(),
            'bmi' => fake()->randomFloat(1, 19, 31),
            'previous_births' => fake()->numberBetween(1, 4),
            'stage' => SurrogateStage::Applied,
            'bio' => fake()->paragraph(),
        ];
    }

    public function stage(SurrogateStage $stage): static
    {
        return $this->state(fn (array $attributes) => [
            'stage' => $stage,
        ]);
    }

    /**
     * Give the surrogate a portal account with a matching name and email.
     */
    public function withPortalAccount(): static
    {
        return $this->afterCreating(function (Surrogate $surrogate): void {
            $user = User::factory()->surrogate()->create([
                'name' => $surrogate->fullName(),
                'email' => $surrogate->email,
                'phone' => $surrogate->phone,
            ]);

            $surrogate->user()->associate($user)->save();
        });
    }
}
