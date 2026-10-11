<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberEventController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Update Event Statuses
        |--------------------------------------------------------------------------
        */

        Event::chunk(100, function ($events) {

            $events->each(function ($event) {

                $event->updateEventStatus();

                $event->updateRegistrationStatus();

            });

        });

        /*
        |--------------------------------------------------------------------------
        | Calendar Event ID
        |--------------------------------------------------------------------------
        */

        $openEventId =
            $request->input('openEvent');

        /*
        |--------------------------------------------------------------------------
        | Main Events Query
        |--------------------------------------------------------------------------
        */

        $query = Event::with([

            /*
            |--------------------------------------------------------------------------
            | Current Member Registration
            |--------------------------------------------------------------------------
            */

            'registrations' => function ($q) {

                $q->where(
                    'user_id',
                    auth()->id()
                );

            },

            /*
            |--------------------------------------------------------------------------
            | Current Member Attendance
            |--------------------------------------------------------------------------
            */

            'attendances' => function ($q) {

                $q->where(
                    'user_id',
                    auth()->id()
                );

            },

            /*
            |--------------------------------------------------------------------------
            | Current Member Evaluation
            |--------------------------------------------------------------------------
            */

            'evaluations' => function ($q) {

                $q->where(
                    'user_id',
                    auth()->id()
                );

            },

        ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $query->where(function ($q) use ($request) {

                $q->where(
                    'title',
                    'like',
                    '%'.$request->search.'%'
                );

                $q->orWhere(
                    'venue',
                    'like',
                    '%'.$request->search.'%'
                );

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Calendar Event
        |--------------------------------------------------------------------------
        */

        if ($openEventId) {

            $query->where(
                'id',
                $openEventId
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Normal Status Filter
        |--------------------------------------------------------------------------
        */

        elseif ($request->filled('status')) {

            $query->where(
                'event_status',
                $request->status
            );

        } else {

            $query->where(
                'event_status',
                'upcoming'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Get Events
        |--------------------------------------------------------------------------
        */

        $events = $query
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Calendar Events
        |--------------------------------------------------------------------------
        */

        $calendarEvents = Event::select(
            'id',
            'title',
            'event_date',
            'event_time',
            'venue',
            'poster'
        )
            ->whereNotNull('event_date')
            ->orderBy('event_date')
            ->get()
            ->map(function ($event) {

                return [

                    'id' => $event->id,

                    'title' => $event->title,

                    'date' => Carbon::parse(
                        $event->event_date
                    )->format('Y-m-d'),

                    'time' => $event->event_time
                            ? Carbon::parse(
                                $event->event_time
                            )->format('g:i A')
                            : null,

                    'venue' => $event->venue,

                    'poster' => $event->poster
                            ? Storage::disk(
                                config(
                                    'filesystems.default'
                                )
                            )->url(
                                $event->poster
                            )
                            : null,

                ];

            });

        /*
        |--------------------------------------------------------------------------
        | Member Profile
        |--------------------------------------------------------------------------
        */

        $memberProfile =
            auth()->user()->memberProfile;

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view(
            'member.events.index',
            compact(
                'events',
                'calendarEvents',
                'memberProfile'
            )
        );
    }
}
