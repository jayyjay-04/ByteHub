<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [

        'title',

        'description',

        'venue',

        'event_date',

        'event_time',

        'poster',

        'max_participants',

        'registration_deadline',

        'registration_fee_deadline',

        'registration_required',

        'event_fee',

        'registration_status',

        'event_status',

        'created_by',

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
    | Event Evaluations
    |--------------------------------------------------------------------------
    */

    public function evaluations()
    {
        return $this->hasMany(

            EventEvaluation::class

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

        if (! $this->registration_required) {

            return $this->participantCount();
        }

        return

            $this->registeredCount()

            .'/'

            .$this->max_participants;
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
        $now = now();

        $eventStart = Carbon::parse(
            $this->event_date.' '.$this->event_time
        );

        /*
        |--------------------------------------------------------------------------
        | Determine Event Status
        |--------------------------------------------------------------------------
        */

        if ($now->lt($eventStart)) {

            $newStatus = 'upcoming';

        } elseif ($now->isSameDay($eventStart)) {

            $newStatus = 'present';

        } else {

            $newStatus = 'finished';

        }

        /*
        |--------------------------------------------------------------------------
        | Update Only If Changed
        |--------------------------------------------------------------------------
        */

        if ($this->event_status !== $newStatus) {

            $this->update([
                'event_status' => $newStatus,
            ]);

        }
    }

    /*
|--------------------------------------------------------------------------
| Event Certificates
|--------------------------------------------------------------------------
*/

    public function certificates()
    {
        return $this->hasMany(
            EventCertificate::class
        );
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

        if (! $this->registration_required) {

            if ($this->registration_status !== 'open') {

                $this->update([
                    'registration_status' => 'open',
                ]);
            }

            return;
        }

        $now = now();

        /*
        |--------------------------------------------------------------------------
        | Registration Deadline
        |--------------------------------------------------------------------------
        */

        $registrationDeadlinePassed =
            $this->registration_deadline
            && $now->greaterThan(
                Carbon::parse(
                    $this->registration_deadline
                )->endOfDay()
            );

        /*
        |--------------------------------------------------------------------------
        | Registration Fee Deadline
        |--------------------------------------------------------------------------
        */

        $registrationFeeDeadlinePassed =
            $this->event_fee !== null
            && (float) $this->event_fee > 0
            && $this->registration_fee_deadline
            && $now->greaterThan(
                Carbon::parse(
                    $this->registration_fee_deadline
                )->endOfDay()
            );

        /*
        |--------------------------------------------------------------------------
        | Maximum Participant Limit
        |--------------------------------------------------------------------------
        */

        $maximumParticipantsReached =
            $this->max_participants !== null
            && $this->registeredCount()
                >= $this->max_participants;

        /*
        |--------------------------------------------------------------------------
        | Automatically Close Registration
        |--------------------------------------------------------------------------
        */

        if (
            $registrationDeadlinePassed
            || $registrationFeeDeadlinePassed
            || $maximumParticipantsReached
        ) {

            if (
                $this->registration_status
                !== 'closed'
            ) {

                $this->update([
                    'registration_status' => 'closed',
                ]);
            }
        }
    }
}
