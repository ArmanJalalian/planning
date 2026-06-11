<?php

namespace App\Services;

use App\Enums\DriversLicense;
use App\Enums\Experience;
use App\Enums\Height;
use App\Models\Employee;
use App\Models\Ticket;
use Illuminate\Support\Collection;

class EmployeeEligibilityService
{
    /**
     * Build a list of employees to assign to the given ticket.
     *
     * Returns null if there aren't enough available employees, none of them
     * hold a driver's license, or no valid selection can be found.
     */
    public function plan(Ticket $ticket): ?Collection
    {
        $availableEmployees = $this->fetchAllAvailableEmployees($ticket);

        if ($availableEmployees->count() < $ticket->amount_requested) {
            return null;
        }

        if (! $this->atLeastOneDriversLicense($availableEmployees)) {
            return null;
        }

        if ($ticket->bearers_shoulder) {
            return $this->selectBearers($availableEmployees);
        }

        return $this->selectEmployees($availableEmployees, $ticket->amount_requested);
    }

    /**
     * Fetch employees available for the ticket's location, date/time, and gender preference.
     */
    private function fetchAllAvailableEmployees(Ticket $ticket): Collection
    {
        return Employee::availableForLocation($ticket)->dateTimeAvailability($ticket)->genderPreference($ticket)->get();
    }

    /**
     * Determine whether at least one of the given employees holds a valid driver's license.
     */
    private function atLeastOneDriversLicense(Collection $employees): bool
    {
        return $employees->some(
            fn ($employee) => DriversLicense::tryFrom($employee->drivers_license_type) !== null
        );
    }

    /**
     * Select a group of 6 bearers (sorted by height) whose heights fit within the
     * allowed row/cross-row differences and whose mean experience meets the minimum.
     *
     * Returns null if no valid window of 6 employees can be found.
     */
    private function selectBearers(Collection $employees): ?Collection
    {
        $sortedEmployeesOnHeight = $employees
            ->filter(fn (Employee $e) => $e->height !== null)
            ->sortBy('height')
            ->values();

        for ($i = 0; $i <= $sortedEmployeesOnHeight->count() - 6; $i++) {
            $window = $sortedEmployeesOnHeight->slice($i, 6)->values();

            if (! $this->hasValidBearerHeights($window)) {
                continue;
            }

            if ($this->meanExperience($window) < Experience::MINIMUM_MEAN_EXPERIENCE->value) {
                continue;
            }

            return $window;
        }

        return null;
    }

    /**
     * Check that a group of 6 employees can be paired into rows of 2 with each
     * row's height difference within the allowed limit, and that consecutive
     * row averages don't differ by more than the allowed limit.
     */
    private function hasValidBearerHeights(Collection $employees): bool
    {
        $rows = $employees->chunk(2)->values();

        foreach ($rows as $row) {
            $row = $row->values();
            if (abs($row->get(0)->height - $row->get(1)->height) > Height::MAX_HEIGHT_DIFF_WITHIN_ROW->value) {
                return false;
            }
        }

        $rowAverages = $rows->map(fn (Collection $row) => $row->avg('height'));

        for ($i = 0; $i < $rowAverages->count() - 1; $i++) {
            if (abs($rowAverages->get($i) - $rowAverages->get($i + 1)) > Height::MAX_HEIGHT_DIFF_BETWEEN_ROWS->value) {
                return false;
            }
        }

        return true;
    }

    /**
     * Select the requested number of employees by interleaving high-experience
     * and low-experience employees, ensuring the resulting group's mean
     * experience meets the minimum requirement.
     *
     * Returns null if no valid selection meets the minimum mean experience.
     */
    private function selectEmployees(Collection $employees, int $amount): ?Collection
    {
        $employeesWithHighExperience = $employees
            ->filter(fn ($employee) => $employee->experience > Experience::HIGH_EXPERIENCE_THRESHOLD->value)
            ->sortByDesc('experience')
            ->values();

        $employeesWithLowExperience = $employees
            ->filter(fn ($employee) => $employee->experience < Experience::MINIMUM_MEAN_EXPERIENCE->value)
            ->sortBy('experience')
            ->values();

        $selectedEmployees = $this->interleave($employeesWithHighExperience, $employeesWithLowExperience)->take($amount);

        if ($this->meanExperience($selectedEmployees) < Experience::MINIMUM_MEAN_EXPERIENCE->value) {
            return null;
        }

        return $selectedEmployees;
    }

    /**
     * Merge two collections by alternating elements, taking one from $high
     * then one from $low at each position until both are exhausted.
     */
    private function interleave(Collection $high, Collection $low): Collection
    {
        $result = collect();
        $maxLength = max($high->count(), $low->count());

        for ($i = 0; $i < $maxLength; $i++) {
            if ($high->has($i)) {
                $result->push($high->get($i));
            }
            if ($low->has($i)) {
                $result->push($low->get($i));
            }
        }

        return $result;
    }

    /**
     * Calculate the average experience of the given employees, treating
     * null experience values as 0.
     */
    private function meanExperience(Collection $employees): ?float
    {
        return $employees->avg(fn (Employee $e) => $e->experience ?? 0);
    }
}
