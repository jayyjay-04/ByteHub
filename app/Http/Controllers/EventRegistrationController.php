<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventRegistrationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Member To Event
    |--------------------------------------------------------------------------
    */

    public function register(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        /*
        |--------------------------------------------------------------------------
        | Member Profile
        |--------------------------------------------------------------------------
        */

        $memberProfile = auth()->user()->memberProfile;

        if (! $memberProfile) {

            return back()->with(
                'error',
                'Membership profile not found.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Membership ID
        |--------------------------------------------------------------------------
        |
        | The membership ID is taken directly from the authenticated
        | member's profile. It does not need to be submitted by the
        | registration modal.
        |
        */

        if (! $memberProfile->membership_id) {

            return back()->with(
                'error',
                'Membership ID is not assigned yet.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Update Event Status
        |--------------------------------------------------------------------------
        */

        $event->updateEventStatus();

        $event->updateRegistrationStatus();

        /*
        |--------------------------------------------------------------------------
        | Check Registration Requirement
        |--------------------------------------------------------------------------
        */

        if (! $event->registration_required) {

            return back()->with(
                'error',
                'This event does not require pre-registration.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Check Registration Deadline
        |--------------------------------------------------------------------------
        */

        if (
            $event->registration_deadline
            &&
            now()->greaterThan(
                Carbon::parse(
                    $event->registration_deadline
                )->endOfDay()
            )
        ) {

            return back()->with(
                'error',
                'Registration deadline has passed.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Check Registration Status
        |--------------------------------------------------------------------------
        */

        if ($event->registration_status === 'closed') {

            return back()->with(
                'error',
                'Registration is already closed.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Check Finished Event
        |--------------------------------------------------------------------------
        */

        if ($event->event_status === 'finished') {

            return back()->with(
                'error',
                'This event has already finished.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Registration
        |--------------------------------------------------------------------------
        */

        $existing = EventRegistration::where(
            'event_id',
            $event->id
        )
            ->where(
                'user_id',
                auth()->id()
            )
            ->first();

        if ($existing) {

            if ($existing->status === 'registered') {

                return back()->with(
                    'error',
                    'You are already registered.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Restore Cancelled Registration
            |--------------------------------------------------------------------------
            |
            | Because event_id + user_id is unique in the database,
            | a cancelled registration cannot create another row.
            |
            */

            if ($existing->status === 'cancelled') {

                $existing->update([
                    'status' => 'registered',
                ]);

                $event->updateRegistrationStatus();

                return back()->with(
                    'success',
                    'Successfully registered.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Create Registration
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($event) {

            /*
            |--------------------------------------------------------------------------
            | Check Maximum Participants
            |--------------------------------------------------------------------------
            |
            | Only enforce the participant limit when one was provided.
            |
            */

            if ($event->max_participants !== null) {

                $registeredCount =
                    EventRegistration::where(
                        'event_id',
                        $event->id
                    )
                        ->where(
                            'status',
                            'registered'
                        )
                        ->count();

                if (
                    $registeredCount >=
                    $event->max_participants
                ) {

                    abort(
                        400,
                        'Event is already full.'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Create Event Registration
            |--------------------------------------------------------------------------
            */

            EventRegistration::create([

                'event_id' => $event->id,

                'user_id' => auth()->id(),

                'status' => 'registered',

            ]);

            /*
            |--------------------------------------------------------------------------
            | Update Registration Status
            |--------------------------------------------------------------------------
            |
            | This allows the event to automatically close if the
            | maximum participant limit has now been reached.
            |
            */

            $event->updateRegistrationStatus();
        });

        return back()->with(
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
        )
            ->where(
                'user_id',
                auth()->id()
            )
            ->firstOrFail();

        $registration->update([
            'status' => 'cancelled',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Recheck Registration Status
        |--------------------------------------------------------------------------
        |
        | If a participant cancelled and a slot becomes available,
        | the event status is checked again.
        |
        */

        $event = Event::findOrFail($eventId);

        $event->updateRegistrationStatus();

        return back()->with(
            'success',
            'Registration cancelled.'
        );
    }
}
