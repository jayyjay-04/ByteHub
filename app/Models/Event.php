<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'venue',
        'event_date',
        'event_time',
        'poster',
        'max_participants',
        'registration_deadline',
        'registration_status',
        'event_status',
        'created_by'
    ];

    /*
    |--------------------------------------------------------------------------
    | Creator Relationship
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Event Registrations
    |--------------------------------------------------------------------------
    */

    public function registrations()
    {
        return $this->hasMany(
            EventRegistration::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Event Attendance
    |--------------------------------------------------------------------------
    */

    public function attendances()
    {
        return $this->hasMany(
            Attendance::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Registered Participants Count
    |--------------------------------------------------------------------------
    */

    public function registeredCount()
    {
        return $this->registrations()
            ->where('status', 'registered')
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Participant Slots Display
    |--------------------------------------------------------------------------
    */

    public function participantSlots()
    {
        return $this->registeredCount() .
            '/' .
            $this->max_participants;
    }

    /*
    |--------------------------------------------------------------------------
    | Update Event Status
    |--------------------------------------------------------------------------
    */

    public function updateEventStatus()
    {
        $today = now()->toDateString();

        $newStatus = 'finished';

        if ($today < $this->event_date) {
            $newStatus = 'upcoming';

        } elseif ($today == $this->event_date) {
            $newStatus = 'present';
        }

        // Update only if changed
        if ($this->event_status !== $newStatus) {
            $this->update([
                'event_status' => $newStatus
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Update Registration Status
    |--------------------------------------------------------------------------
    */

    public function updateRegistrationStatus()
    {
        $newStatus = 'open';

        // Close if deadline has passed
        if (now()->greaterThan($this->registration_deadline)) {
            $newStatus = 'closed';
        }

        // Close if event is full
        if ($this->registeredCount() >= $this->max_participants) {
            $newStatus = 'closed';
        }

        // Update only if changed
        if ($this->registration_status !== $newStatus) {
            $this->update([
                'registration_status' => $newStatus
            ]);
        }
    }
}