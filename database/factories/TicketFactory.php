<?php

namespace Database\Factories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('now', '+30 days');
        $end = (clone $start)->modify('+4 hours');

        return [
            'id' => Str::random(24),
            'location_id' => Str::random(24),
            'amount_requested' => fake()->numberBetween(1, 4),
            'bearers_shoulder' => false,
            'gender_preference' => null,
            'datetime_start' => $start,
            'datetime_end' => $end,
        ];
    }

    public function bearers(): static
    {
        return $this->state([
            'amount_requested' => 6,
            'bearers_shoulder' => true,
        ]);
    }

    public function prefersMale(): static
    {
        return $this->state(['gender_preference' => 'male']);
    }

    public function prefersFemale(): static
    {
        return $this->state(['gender_preference' => 'female']);
    }
}
