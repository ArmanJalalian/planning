<?php

namespace App\Http\Resources;

use App\Models\Employee;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class TicketScheduleResource extends JsonResource
{
    /**
     * @param  Collection<int, Employee>|null  $plannedEmployees
     */
    public function __construct(Ticket $ticket, private readonly ?Collection $plannedEmployees)
    {
        parent::__construct($ticket);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'location_id' => $this->location_id,
            'amount_requested' => $this->amount_requested,
            'bearers_shoulder' => $this->bearers_shoulder,
            'gender_preference' => $this->gender_preference,
            'datetime_start' => $this->datetime_start->toIso8601String(),
            'datetime_end' => $this->datetime_end->toIso8601String(),
            'is_plannable' => $this->plannedEmployees !== null,
            'planned_employees' => $this->plannedEmployees !== null
                ? PlannedEmployeeResource::collection($this->plannedEmployees)
                : null,
        ];
    }
}
