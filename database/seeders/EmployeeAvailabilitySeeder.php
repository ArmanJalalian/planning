<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EmployeeAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $availability = json_decode(file_get_contents(base_path('data/employee_availability.json')), true);

        $rows = array_map(fn (array $record): array => [
            'id' => $record['id'],
            'employee_id' => $record['employee_id'],
            'location_id' => $record['location_id'],
            'start_date' => Carbon::parse($record['start_date']),
            'end_date' => Carbon::parse($record['end_date']),
            'created_at' => now(),
            'updated_at' => now(),
        ], $availability);

        DB::table('employees_availability')->upsert($rows, ['id']);
    }
}
