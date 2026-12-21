<?php

namespace Database\Factories;

use App\Enums\ParentStage;
use App\Models\IntendedParent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IntendedParent>
 */
class IntendedParentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'partner_name' => fake()->optional(0.7)->firstName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'city' => fake()->city(),
            'country' => fake()->country(),
            'embryos_ready' => fake()->boolean(),
            'stage' => ParentStage::Inquiry,
            'bio' => fake()->paragraph(),
        ];
    }

    public function stage(ParentStage $stage): static
    {
        return $this->state(fn (array $attributes) => [
            'stage' => $stage,
        ]);
    }

    /**
     * Give the parents a portal account with a matching name and email.
     */
    public function withPortalAccount(): static
    {
        return $this->afterCreating(function (IntendedParent $parent): void {
            $user = User::factory()->parent()->create([
                'name' => $parent->fullName(),
                'email' => $parent->email,
                'phone' => $parent->phone,
            ]);

            $parent->user()->associate($user)->save();
        });
    }
}
