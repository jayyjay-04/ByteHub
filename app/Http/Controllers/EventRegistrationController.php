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

    public function register(
        Request $request,
        $eventId
    ) {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Member Profile
        |--------------------------------------------------------------------------
        */

        $memberProfile =
            $user->memberProfile;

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
        */

        if (! $memberProfile->membership_id) {

            return back()->with(
                'error',
                'Membership ID is not assigned yet.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Find Event
        |--------------------------------------------------------------------------
        */

        $event =
            Event::findOrFail(
                $eventId
            );

        /*
        |--------------------------------------------------------------------------
        | Refresh Event Status
        |--------------------------------------------------------------------------
        */

        $event->updateEventStatus();

        $event->updateRegistrationStatus();

        $event->refresh();

        /*
        |--------------------------------------------------------------------------
        | Registration Required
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
        | Registration Deadline
        |--------------------------------------------------------------------------
        */

        if (
            $event->registration_deadline &&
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
        | Registration Status
        |--------------------------------------------------------------------------
        */

        if (
            $event->registration_status ===
            'closed'
        ) {

            return back()->with(
                'error',
                'Registration is already closed.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Finished Event
        |--------------------------------------------------------------------------
        */

        if (
            $event->event_status ===
            'finished'
        ) {

            return back()->with(
                'error',
                'This event has already finished.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Safe Registration Transaction
        |--------------------------------------------------------------------------
        |
        | The event row is locked while the registration is processed.
        |
        | This prevents two requests from registering the same user at
        | exactly the same time and also helps prevent the participant
        | limit from being exceeded by simultaneous registrations.
        |
        */

        $result =
            DB::transaction(
                function () use (
                    $event,
                    $user
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | Lock Event Row
                    |--------------------------------------------------------------------------
                    */

                    $lockedEvent =
                        Event::whereKey(
                            $event->id
                        )
                            ->lockForUpdate()
                            ->firstOrFail();

                    /*
                    |--------------------------------------------------------------------------
                    | Refresh Event Status Inside Lock
                    |--------------------------------------------------------------------------
                    */

                    $lockedEvent
                        ->updateEventStatus();

                    $lockedEvent
                        ->updateRegistrationStatus();

                    $lockedEvent
                        ->refresh();

                    /*
                    |--------------------------------------------------------------------------
                    | Recheck Event State
                    |--------------------------------------------------------------------------
                    |
                    | These checks are repeated inside the transaction because
                    | the event state could have changed after the first check.
                    |
                    */

                    if (
                        ! $lockedEvent
                            ->registration_required
                    ) {

                        return 'not_required';
                    }

                    if (
                        $lockedEvent
                            ->registration_deadline &&
                        now()->greaterThan(
                            Carbon::parse(
                                $lockedEvent
                                    ->registration_deadline
                            )->endOfDay()
                        )
                    ) {

                        return 'deadline_passed';
                    }

                    if (
                        $lockedEvent
                            ->event_status ===
                        'finished'
                    ) {

                        return 'finished';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Existing Registration
                    |--------------------------------------------------------------------------
                    */

                    $existing =
                        EventRegistration::where(
                            'event_id',
                            $lockedEvent->id
                        )
                            ->where(
                                'user_id',
                                $user->id
                            )
                            ->first();

                    /*
                    |--------------------------------------------------------------------------
                    | Already Registered
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $existing &&
                        $existing->status ===
                        'registered'
                    ) {

                        return 'already_registered';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Maximum Participants
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $lockedEvent
                            ->max_participants !== null
                    ) {

                        $registeredCount =
                            EventRegistration::where(
                                'event_id',
                                $lockedEvent->id
                            )
                                ->where(
                                    'status',
                                    'registered'
                                )
                                ->count();

                        if (
                            $registeredCount >=
                            $lockedEvent
                                ->max_participants
                        ) {

                            $lockedEvent
                                ->updateRegistrationStatus();

                            return 'full';
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Restore Cancelled Registration
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $existing &&
                        $existing->status ===
                        'cancelled'
                    ) {

                        $existing->update([
                            'status' => 'registered',
                        ]);

                        $lockedEvent
                            ->updateRegistrationStatus();

                        return 'registered';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Create Registration
                    |--------------------------------------------------------------------------
                    |
                    | firstOrCreate provides an additional layer of protection
                    | against duplicate event_id + user_id records.
                    |
                    */

                    $registration =
                        EventRegistration::firstOrCreate(
                            [
                                'event_id' => $lockedEvent->id,

                                'user_id' => $user->id,
                            ],
                            [
                                'status' => 'registered',
                            ]
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | Existing Row Found By firstOrCreate
                    |--------------------------------------------------------------------------
                    */

                    if (
                        ! $registration
                            ->wasRecentlyCreated
                    ) {

                        if (
                            $registration->status ===
                            'cancelled'
                        ) {

                            $registration->update([
                                'status' => 'registered',
                            ]);

                        } else {

                            return 'already_registered';
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Update Event Registration Status
                    |--------------------------------------------------------------------------
                    */

                    $lockedEvent
                        ->updateRegistrationStatus();

                    return 'registered';
                }
            );

        /*
        |--------------------------------------------------------------------------
        | Transaction Result
        |--------------------------------------------------------------------------
        */

        switch ($result) {

            case 'already_registered':

                return back()->with(
                    'error',
                    'You are already registered.'
                );

            case 'full':

                return back()->with(
                    'error',
                    'Event is already full.'
                );

            case 'deadline_passed':

                return back()->with(
                    'error',
                    'Registration deadline has passed.'
                );

            case 'finished':

                return back()->with(
                    'error',
                    'This event has already finished.'
                );

            case 'not_required':

                return back()->with(
                    'error',
                    'This event does not require pre-registration.'
                );

            case 'registered':

                return back()->with(
                    'success',
                    'Successfully registered.'
                );

            default:

                return back()->with(
                    'error',
                    'Unable to process your registration.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Cancel Registration
    |--------------------------------------------------------------------------
    */

    public function cancel(
        $eventId
    ) {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Safe Cancellation Transaction
        |--------------------------------------------------------------------------
        */

        $result =
            DB::transaction(
                function () use (
                    $eventId,
                    $user
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | Lock Event
                    |--------------------------------------------------------------------------
                    */

                    $event =
                        Event::whereKey(
                            $eventId
                        )
                            ->lockForUpdate()
                            ->firstOrFail();

                    /*
                    |--------------------------------------------------------------------------
                    | Find Registration
                    |--------------------------------------------------------------------------
                    */

                    $registration =
                        EventRegistration::where(
                            'event_id',
                            $event->id
                        )
                            ->where(
                                'user_id',
                                $user->id
                            )
                            ->first();

                    /*
                    |--------------------------------------------------------------------------
                    | No Registration
                    |--------------------------------------------------------------------------
                    */

                    if (! $registration) {

                        return 'not_found';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Already Cancelled
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $registration->status ===
                        'cancelled'
                    ) {

                        return 'already_cancelled';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Cancel Registration
                    |--------------------------------------------------------------------------
                    */

                    $registration->update([
                        'status' => 'cancelled',
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Recheck Available Slots
                    |--------------------------------------------------------------------------
                    */

                    $event
                        ->updateRegistrationStatus();

                    return 'cancelled';
                }
            );

        /*
        |--------------------------------------------------------------------------
        | Cancellation Result
        |--------------------------------------------------------------------------
        */

        switch ($result) {

            case 'cancelled':

                return back()->with(
                    'success',
                    'Registration cancelled.'
                );

            case 'already_cancelled':

                return back()->with(
                    'error',
                    'Your registration is already cancelled.'
                );

            case 'not_found':

                return back()->with(
                    'error',
                    'Registration not found.'
                );

            default:

                return back()->with(
                    'error',
                    'Unable to cancel registration.'
                );
        }
    }
}
