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

    private function fetchAllAvailableEmployees(Ticket $ticket): Collection
    {
        return Employee::availableForLocation($ticket)->dateTimeAvailability($ticket)->genderPreference($ticket)->get();
    }

    private function atLeastOneDriversLicense(Collection $employees): bool
    {
        return $employees->some(
            fn ($employee) => DriversLicense::tryFrom($employee->drivers_license_type) !== null
        );
    }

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

    private function meanExperience(Collection $employees): ?float
    {
        return $employees->avg(fn (Employee $e) => $e->experience ?? 0);
    }
}
