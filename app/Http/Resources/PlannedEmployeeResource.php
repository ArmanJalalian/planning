<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlannedEmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'gender' => $this->gender,
            'height' => $this->height,
            'experience' => $this->experience,
            'drivers_license_type' => $this->drivers_license_type,
        ];
    }
}
