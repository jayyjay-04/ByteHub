<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventEvaluation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventEvaluationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Evaluation Form
    |--------------------------------------------------------------------------
    */

    public function create(
        Event $event
    ): View|RedirectResponse {

        /*
        |--------------------------------------------------------------------------
        | Refresh Event Status
        |--------------------------------------------------------------------------
        */

        $event->updateEventStatus();

        $event->refresh();

        /*
        |--------------------------------------------------------------------------
        | Finished Events Only
        |--------------------------------------------------------------------------
        */

        if (
            $event->event_status
            !== 'finished'
        ) {

            return redirect()
                ->route(
                    'member.events.index',
                    [
                        'status' => $event->event_status,
                    ]
                )
                ->with(
                    'error',
                    'Evaluation is only available after the event has finished.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Attendance Required
        |--------------------------------------------------------------------------
        */

        $attendance =
            Attendance::where(
                'event_id',
                $event->id
            )
                ->where(
                    'user_id',
                    auth()->id()
                )
                ->first();

        if (! $attendance) {

            return redirect()
                ->route(
                    'member.events.index',
                    [
                        'status' => 'finished',
                    ]
                )
                ->with(
                    'error',
                    'You cannot evaluate this event because no attendance record was found.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Already Evaluated
        |--------------------------------------------------------------------------
        */

        $alreadyEvaluated =
            EventEvaluation::where(
                'event_id',
                $event->id
            )
                ->where(
                    'user_id',
                    auth()->id()
                )
                ->exists();

        if ($alreadyEvaluated) {

            return redirect()
                ->route(
                    'member.events.index',
                    [
                        'status' => 'finished',
                    ]
                )
                ->with(
                    'success',
                    'You have already submitted an evaluation for this event.'
                );
        }

        return view(
            'member.events.evaluation',
            compact(
                'event',
                'attendance'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Submit Evaluation
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        Event $event
    ): RedirectResponse {

        /*
        |--------------------------------------------------------------------------
        | Refresh Status
        |--------------------------------------------------------------------------
        */

        $event->updateEventStatus();

        $event->refresh();

        /*
        |--------------------------------------------------------------------------
        | Finished Event Required
        |--------------------------------------------------------------------------
        */

        if (
            $event->event_status
            !== 'finished'
        ) {

            return back()->with(
                'error',
                'This event is not yet available for evaluation.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Attendance Required
        |--------------------------------------------------------------------------
        */

        $hasAttendance =
            Attendance::where(
                'event_id',
                $event->id
            )
                ->where(
                    'user_id',
                    auth()->id()
                )
                ->exists();

        if (! $hasAttendance) {

            return redirect()
                ->route(
                    'member.events.index',
                    [
                        'status' => 'finished',
                    ]
                )
                ->with(
                    'error',
                    'You cannot evaluate this event because you were not recorded as an attendee.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Validate
        |--------------------------------------------------------------------------
        */

        $validated =
            $request->validate([

                'overall_rating' => [
                    'required',
                    'integer',
                    'between:1,5',
                ],

                'relevance_rating' => [
                    'required',
                    'integer',
                    'between:1,5',
                ],

                'organization_rating' => [
                    'required',
                    'integer',
                    'between:1,5',
                ],

                'speaker_rating' => [
                    'required',
                    'integer',
                    'between:1,5',
                ],

                'comments' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],

            ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Evaluation
        |--------------------------------------------------------------------------
        */

        $evaluation =
            EventEvaluation::firstOrCreate(

                [
                    'event_id' => $event->id,

                    'user_id' => auth()->id(),
                ],

                [
                    'overall_rating' => $validated[
                            'overall_rating'
                        ],

                    'relevance_rating' => $validated[
                            'relevance_rating'
                        ],

                    'organization_rating' => $validated[
                            'organization_rating'
                        ],

                    'speaker_rating' => $validated[
                            'speaker_rating'
                        ],

                    'comments' => $validated[
                            'comments'
                        ] ?? null,

                    'submitted_at' => now(),
                ]
            );

        /*
        |--------------------------------------------------------------------------
        | Duplicate Submission
        |--------------------------------------------------------------------------
        */

        if (! $evaluation->wasRecentlyCreated) {

            return redirect()
                ->route(
                    'member.events.index',
                    [
                        'status' => 'finished',
                    ]
                )
                ->with(
                    'error',
                    'You have already submitted an evaluation for this event.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'member.events.index',
                [
                    'status' => 'finished',
                ]
            )
            ->with(
                'success',
                'Evaluation submitted successfully. Your certificate is now available.'
            );
    }
}
