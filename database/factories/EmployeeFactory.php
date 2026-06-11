<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => Str::random(24),
            'gender' => fake()->randomElement(['male', 'female']),
            'country_id' => null,
            'height' => fake()->numberBetween(155, 205),
            'drivers_license_type' => fake()->randomElement(['B', 'BE', 'A', 'AM', null]),
            'location_id' => Str::random(24),
            'experience' => fake()->numberBetween(0, 500),
        ];
    }

    public function male(): static
    {
        return $this->state(['gender' => 'male']);
    }

    public function female(): static
    {
        return $this->state(['gender' => 'female']);
    }

    public function withExperience(int $experience): static
    {
        return $this->state(['experience' => $experience]);
    }

    public function highExperience(): static
    {
        return $this->state(['experience' => fake()->numberBetween(201, 1500)]);
    }

    public function lowExperience(): static
    {
        return $this->state(['experience' => fake()->numberBetween(0, 200)]);
    }
}
