<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Hidden
    |--------------------------------------------------------------------------
    */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Role
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Customer profile
     */
    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

    /**
     * Delivery partner profile
     */
    public function deliveryPartner(): HasOne
    {
        return $this->hasOne(DeliveryPartner::class);
    }

    /**
     * Pharmacist profile
     */
    public function pharmacist(): HasOne
    {
        return $this->hasOne(Pharmacist::class);
    }

    /**
     * Lab staff profile
     */
    public function labStaff(): HasOne
    {
        return $this->hasOne(LabStaff::class);
    }

    /**
     * Admin profile
     */
    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class);
    }

    /**
     * Prescriptions
     */
    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    /**
     * Medicine orders
     */
    public function medicineOrders(): HasMany
    {
        return $this->hasMany(MedicineOrder::class);
    }

    /**
     * Carts
     */
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Blood test bookings
     */
    public function bloodTestBookings(): HasMany
    {
        return $this->hasMany(BloodTestBooking::class);
    }

    /**
     * Reminders
     */
    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Role Helper Methods
    |--------------------------------------------------------------------------
    */

    public function isCustomer(): bool
    {
        return $this->role?->name === 'customer';
    }

    public function isDeliveryPartner(): bool
    {
        return $this->role?->name === 'delivery_partner';
    }

    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    public function isPharmacist(): bool
    {
        return $this->role?->name === 'pharmacist';
    }

    public function isLabStaff(): bool
    {
        return $this->role?->name === 'lab_staff';
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helper Methods
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }
}