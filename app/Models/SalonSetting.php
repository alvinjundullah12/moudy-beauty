<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonSetting extends Model
{
    protected $fillable = [
        'salon_name',
        'slogan',
        'sub_slogan',
        'about_story',
        'vision',
        'missions',
        'address',
        'maps_url',
        'whatsapp_number',
        'email',
        'weekday_hours',
        'sunday_hours',
        'instagram_handle',
        'tiktok_handle',
        'bank_name',
        'bank_account',
        'bank_holder',
        'default_dp_amount',
        'late_tolerance_minutes',
        'auto_reminder_enabled',
        'reminder_hours_before',
        'reminder_template',
    ];

    protected $casts = [
        'missions' => 'array',
        'auto_reminder_enabled' => 'boolean',
    ];
}
