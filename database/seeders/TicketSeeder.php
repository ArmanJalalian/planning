<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = json_decode(file_get_contents(base_path('data/tickets_fixed_dates.json')), true);

        $rows = array_map(function (array $ticket): array {
            $genderPreference = $ticket['gender_preference'] ?? null;

            return [
                'id' => $ticket['id'],
                'location_id' => $ticket['location_id'],
                'amount_requested' => $ticket['amount_requested'],
                'bearers_shoulder' => $ticket['bearers_shoulder'],
                'gender_preference' => $genderPreference === '' ? null : $genderPreference,
                'datetime_start' => Carbon::parse($ticket['datetime_start']),
                'datetime_end' => Carbon::parse($ticket['datetime_end']),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $tickets);

        DB::table('tickets')->upsert($rows, ['id']);
    }
}
