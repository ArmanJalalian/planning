<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\EmployeeAvailability;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<EmployeeAvailability>
 */
class EmployeeAvailabilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => Str::random(24),
            'employee_id' => Employee::factory(),
            'location_id' => Str::random(24),
            'start_date' => now()->subHour(),
            'end_date' => now()->addHours(8),
        ];
    }

    public function coveringTicket(\App\Models\Ticket $ticket): static
    {
        return $this->state([
            'location_id' => $ticket->location_id,
            'start_date' => $ticket->datetime_start->copy()->subHour(),
            'end_date' => $ticket->datetime_end->copy()->addHour(),
        ]);
    }
}
