<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = json_decode(file_get_contents(base_path('data/employees.json')), true);

        $rows = array_map(function (array $employee): array {
            $licenseType = $employee['drivers_license_type'] ?? null;

            return [
                'id' => $employee['id'],
                'gender' => $employee['gender'],
                'country_id' => $employee['country_id'] ?? null,
                'height' => $employee['height'] ?? null,
                'drivers_license_type' => $licenseType === '' ? null : $licenseType,
                'location_id' => $employee['location_id'],
                'experience' => $employee['experience'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $employees);

        DB::table('employees')->upsert($rows, ['id']);
    }
}
