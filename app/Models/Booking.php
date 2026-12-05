<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'customer_name',
        'customer_phone',
        'service_type',
        'booking_date',
        'slot_time',
        'guest_count',
        'design_reference_id',
        'custom_design_preview',
        'event_location',
        'travel_area',
        'travel_fee',
        'notes',
        'total_price',
        'dp_amount',
        'status',
        'reschedule_requested_date',
        'reschedule_requested_slot',
        'reschedule_reason',
        'reschedule_status',
        'reminder_channel',
        'reminder_sent_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function designReference()
    {
        return $this->belongsTo(DesignReference::class);
    }

    public function details()
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function testimonial()
    {
        return $this->hasOne(Testimonial::class);
    }
}
