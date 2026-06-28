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

        'registration_required',

        'event_fee',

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

            ->where(

                'status',

                'registered'

            )

            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Total Participants Count
    |--------------------------------------------------------------------------
    */

    public function participantCount()
    {
        /*
        |--------------------------------------------------------------------------
        | Pre Registration Event
        |--------------------------------------------------------------------------
        */

        if ($this->registration_required) {

            return $this->registrations()

                ->count();
        }

        /*
        |--------------------------------------------------------------------------
        | Open Attendance Event
        |--------------------------------------------------------------------------
        */

        return $this->attendances()

            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Participant Slots Display
    |--------------------------------------------------------------------------
    */

    public function participantSlots()
    {
        /*
        |--------------------------------------------------------------------------
        | Open Attendance Event
        |--------------------------------------------------------------------------
        */

        if (!$this->registration_required) {

            return $this->participantCount();
        }

        return

            $this->registeredCount()

            . '/'

            . $this->max_participants;
    }

    /*
    |--------------------------------------------------------------------------
    | Check If Event Is Free
    |--------------------------------------------------------------------------
    */

    public function isFreeEvent()
    {
        return is_null(

            $this->event_fee

        );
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

        if (

            $today < $this->event_date

        ) {

            $newStatus = 'upcoming';

        }

        elseif (

            $today == $this->event_date

        ) {

            $newStatus = 'present';

        }

        /*
        |--------------------------------------------------------------------------
        | Update Only If Changed
        |--------------------------------------------------------------------------
        */

        if (

            $this->event_status !== $newStatus

        ) {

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
        /*
        |--------------------------------------------------------------------------
        | Open Attendance Event
        |--------------------------------------------------------------------------
        */

        if (!$this->registration_required) {

            $this->update([

                'registration_status' => 'open'

            ]);

            return;
        }

        $newStatus = 'open';

        /*
        |--------------------------------------------------------------------------
        | Close If Deadline Passed
        |--------------------------------------------------------------------------
        */

        if (

            now()->greaterThan(

                $this->registration_deadline

            )

        ) {

            $newStatus = 'closed';

        }

        /*
        |--------------------------------------------------------------------------
        | Close If Participant Limit Reached
        |--------------------------------------------------------------------------
        */

        if (

            $this->registeredCount()

            >=

            $this->max_participants

        ) {

            $newStatus = 'closed';

        }

        /*
        |--------------------------------------------------------------------------
        | Update Only If Changed
        |--------------------------------------------------------------------------
        */

        if (

            $this->registration_status !== $newStatus

        ) {

            $this->update([

                'registration_status' => $newStatus

            ]);
        }
    }
}