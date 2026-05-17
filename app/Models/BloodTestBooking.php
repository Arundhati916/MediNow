<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BloodTestBooking extends Model
{
    protected $fillable = [
        'user_id',
        'blood_test_id',
        'lab_staff_id',
        'booking_date',
        'time_slot',
        'status',
    ];

    protected $casts = [
        'booking_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bloodTest(): BelongsTo
    {
        return $this->belongsTo(BloodTest::class);
    }

    public function labStaff(): BelongsTo
    {
        return $this->belongsTo(LabStaff::class);
    }

    public function report(): HasOne
    {
        return $this->hasOne(Report::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isBooked(): bool
    {
        return $this->status === 'booked';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}