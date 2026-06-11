<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Ticket;
use App\Services\EmployeeEligibilityService;
use Inertia\Inertia;
use Inertia\Response;

class ScheduleController extends Controller
{
    public function __construct(private readonly EmployeeEligibilityService $eligibilityServiceMine) {}

    public function index(): Response
    {
        $tickets = Ticket::all();

        $schedule = $tickets->map(function (Ticket $ticket): array {
            $planned = $this->eligibilityServiceMine->plan($ticket);

            return [
                'id' => $ticket->id,
                'location_id' => $ticket->location_id,
                'amount_requested' => $ticket->amount_requested,
                'bearers_shoulder' => $ticket->bearers_shoulder,
                'gender_preference' => $ticket->gender_preference,
                'datetime_start' => $ticket->datetime_start->toIso8601String(),
                'datetime_end' => $ticket->datetime_end->toIso8601String(),
                'is_plannable' => $planned !== null,
                'planned_employees' => $planned?->map(fn (Employee $e) => [
                    'id' => $e->id,
                    'gender' => $e->gender,
                    'height' => $e->height,
                    'experience' => $e->experience,
                    'drivers_license_type' => $e->drivers_license_type,
                ])->values(),
            ];
        });

        return Inertia::render('Schedule/Index', [
            'schedule' => $schedule,
        ]);
    }
}
