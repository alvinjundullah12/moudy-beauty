<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleSlot extends Model
{
    protected $fillable = [
        'date',
        'slot_time',
        'service_type',
        'status',
        'event_title',
        'event_location',
        'block_reason',
        'booking_id',
    ];
}
