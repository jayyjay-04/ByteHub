<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Member To Event
    |--------------------------------------------------------------------------
    */

    public function register($eventId)
    {
        $event = Event::findOrFail($eventId);

        /*
        |--------------------------------------------------------------------------
        | Registration Deadline Check
        |--------------------------------------------------------------------------
        */

        if (

            now()->greaterThan(

                $event->registration_deadline

            )

        ) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Registration deadline has passed.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Registration Closed Check
        |--------------------------------------------------------------------------
        */

        if ($event->registration_status === 'closed') {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Registration is already closed.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Finished Event Check
        |--------------------------------------------------------------------------
        */

        if (

            $event->event_status === 'finished'

        ) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'This event has already finished.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Duplicate Registration Check
        |--------------------------------------------------------------------------
        */

        $existing = EventRegistration::where(

            'event_id',
            $eventId

        )->where(

            'user_id',
            auth()->id()

        )->where(

            'status',
            'registered'

        )->first();

        if ($existing) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'You are already registered.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Maximum Participants Check
        |--------------------------------------------------------------------------
        */

        $registeredCount = EventRegistration::where(

            'event_id',
            $eventId

        )->where(

            'status',
            'registered'

        )->count();

        if (

            $registeredCount >=

            $event->max_participants

        ) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Event is already full.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Register Member
        |--------------------------------------------------------------------------
        */

        EventRegistration::create([

            'event_id' => $eventId,

            'user_id' => auth()->id(),

            'status' => 'registered'

        ]);

        /*
        |--------------------------------------------------------------------------
        | Auto Close Registration If Full
        |--------------------------------------------------------------------------
        */

        $event->checkParticipantLimit();

        return redirect()
            ->back()
            ->with(
                'success',
                'Successfully registered.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Cancel Registration
    |--------------------------------------------------------------------------
    */

    public function cancel($eventId)
    {
        $registration = EventRegistration::where(

            'event_id',
            $eventId

        )->where(

            'user_id',
            auth()->id()

        )->firstOrFail();

        $registration->update([

            'status' => 'cancelled'

        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Registration cancelled.'
            );
    }
}