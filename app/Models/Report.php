<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'blood_test_booking_id',
        'uploaded_by',
        'report_file',
        'status',
        'is_paid',
        'uploaded_at',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'is_paid' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function booking(): BelongsTo
    {
        return $this->belongsTo(BloodTestBooking::class, 'blood_test_booking_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(LabStaff::class, 'uploaded_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isUnlocked(): bool
    {
        return $this->status === 'unlocked';
    }

    public function isLocked(): bool
    {
        return !$this->is_paid;
    }
}