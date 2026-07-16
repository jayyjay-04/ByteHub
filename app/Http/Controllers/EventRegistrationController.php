<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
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

        $request->validate([

            'membership_id' => 'required',

        ]);

        $memberProfile = auth()->user()->memberProfile;

        if (! $memberProfile) {

            return back()->with(

                'error',

                'Membership profile not found.'

            );

        }

        if (

            $memberProfile->membership_id !=

            $request->membership_id

        ) {

            return back()->with(

                'error',

                'Invalid Membership ID.'

            );

        }

        $event->updateEventStatus();

        $event->updateRegistrationStatus();
        // Check registration deadline
        if (now()->greaterThan($event->registration_deadline)) {
            return back()->with(
                'error',
                'Registration deadline has passed.'
            );
        }

        // Check registration status
        if ($event->registration_status === 'closed') {
            return back()->with(
                'error',
                'Registration is already closed.'
            );
        }

        // Check finished event
        if ($event->event_status === 'finished') {
            return back()->with(
                'error',
                'This event has already finished.'
            );
        }

        // Prevent duplicate registration
        $existing = EventRegistration::where('event_id', $eventId)
            ->where('user_id', auth()->id())
            ->where('status', 'registered')
            ->first();

        if ($existing) {
            return back()->with(
                'error',
                'You are already registered.'
            );
        }

        DB::transaction(function () use ($event, $eventId) {

            $registeredCount = EventRegistration::where('event_id', $eventId)
                ->where('status', 'registered')
                ->count();

            // Check participant limit again inside transaction
            if ($registeredCount >= $event->max_participants) {
                abort(400, 'Event is already full.');
            }

            EventRegistration::create([
                'event_id' => $eventId,
                'user_id' => auth()->id(),
                'status' => 'registered',
            ]);

            // Auto update registration status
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
        $registration = EventRegistration::where('event_id', $eventId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $registration->update([
            'status' => 'cancelled',
        ]);

        // Recheck registration status if slot opens again
        $event = Event::findOrFail($eventId);
        $event->updateRegistrationStatus();

        return back()->with(
            'success',
            'Registration cancelled.'
        );
    }
}
