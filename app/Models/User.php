<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Existing Relationships
    |--------------------------------------------------------------------------
    */

    public function memberProfile()
    {
        return $this->hasOne(MemberProfile::class);
    }

    public function emergencyContact()
    {
        return $this->hasOne(EmergencyContact::class);
    }

    public function payment()
    {
        return $this->hasOne(MembershipPayment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Event Relationships
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | Events Created By User (Admin/Officer)
    |--------------------------------------------------------------------------
    */

    public function createdEvents()
    {
        return $this->hasMany(
            Event::class,
            'created_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Events Registered By User
    |--------------------------------------------------------------------------
    */

    public function eventRegistrations()
    {
        return $this->hasMany(
            EventRegistration::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Attendance Records
    |--------------------------------------------------------------------------
    */

    public function attendances()
    {
        return $this->hasMany(
            Attendance::class
        );
    }
}