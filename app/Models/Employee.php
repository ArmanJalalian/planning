<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'gender',
        'country_id',
        'height',
        'drivers_license_type',
        'location_id',
        'experience',
    ];

    protected function casts(): array
    {
        return [
            'country_id' => 'integer',
            'height' => 'integer',
            'experience' => 'integer',
        ];
    }

    public function availability(): HasMany
    {
        return $this->hasMany(EmployeeAvailability::class);
    }

    public function scopeAvailableForLocation($query, Ticket $ticket): void
    {
        $query->where('location_id', $ticket->location_id);
    }

    public function scopeDateTimeAvailability($query, Ticket $ticket): void
    {
        $query->whereHas('availability', function ($q) use ($ticket) {
            $q->where('start_date', '<=', $ticket->datetime_start)
                ->where('end_date', '>=', $ticket->datetime_end);
        });
    }

    public function scopeGenderPreference($query, Ticket $ticket): void
    {
        if (! $ticket->gender_preference) {
            return;
        }

        $query->where('gender', $ticket->gender_preference);
    }
}
