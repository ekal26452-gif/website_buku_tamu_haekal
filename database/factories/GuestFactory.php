<?php

namespace Database\Factories;

use App\Models\Guest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Guest>
 */
class GuestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'organization' => fake()->optional(0.7)->company(),
            'phone' => fake()->optional(0.6)->phoneNumber(),
            'purpose' => fake()->sentence(6),
            'host_name' => fake()->optional(0.5)->name(),
            'check_in_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'check_out_at' => null,
            'status' => Guest::STATUS_CHECKED_IN,
        ];
    }

    /**
     * Indicate that the guest is still visiting.
     */
    public function checkedIn(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Guest::STATUS_CHECKED_IN,
            'check_out_at' => null,
        ]);
    }

    /**
     * Indicate that the guest has already checked out.
     */
    public function checkedOut(): static
    {
        return $this->state(function (array $attributes): array {
            $checkInAt = Carbon::parse($attributes['check_in_at'] ?? now());

            return [
                'status' => Guest::STATUS_CHECKED_OUT,
                'check_out_at' => $checkInAt->copy()->addHours(fake()->numberBetween(1, 4)),
            ];
        });
    }
}
