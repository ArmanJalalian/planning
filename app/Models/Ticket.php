<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'location_id',
        'amount_requested',
        'bearers_shoulder',
        'gender_preference',
        'datetime_start',
        'datetime_end',
    ];

    protected function casts(): array
    {
        return [
            'amount_requested' => 'integer',
            'bearers_shoulder' => 'boolean',
            'datetime_start' => 'datetime',
            'datetime_end' => 'datetime',
        ];
    }
}
