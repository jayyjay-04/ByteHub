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
    | Registrations Relationship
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
    | Attendance Relationship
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

        ->where(
            'status',
            'registered'
        )

        ->count();
}

/*
|--------------------------------------------------------------------------
| Registration Slot Display
|--------------------------------------------------------------------------
*/

public function participantSlots()
{
    return

        $this->registeredCount()

        . '/'

        . $this->max_participants;
}

    /*
    |--------------------------------------------------------------------------
    | Auto Event Status
    |--------------------------------------------------------------------------
    */

    public function updateEventStatus()
    {
        $today = now()->toDateString();

        if ($today < $this->event_date) {

            $this->update([

                'event_status' => 'upcoming'

            ]);

        }

        elseif ($today == $this->event_date) {

            $this->update([

                'event_status' => 'present'

            ]);

        }

        else {

            $this->update([

                'event_status' => 'finished'

            ]);

        }
    }

    /*
    |--------------------------------------------------------------------------
    | Auto Registration Status
    |--------------------------------------------------------------------------
    */

    public function updateRegistrationStatus()
    {
        if (

            now()->greaterThan(
                $this->registration_deadline
            )

        ) {

            $this->update([

                'registration_status' => 'closed'

            ]);

        }

        else {

            $this->update([

                'registration_status' => 'open'

            ]);

        }
    }
}