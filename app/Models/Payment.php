<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'payment_type',
        'amount',
        'method',
        'proof_url',
        'proof_file_name',
        'status',
        'verified_by',
        'verified_at',
        'rejection_note',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
