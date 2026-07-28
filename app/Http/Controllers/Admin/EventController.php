<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Events List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        Event::all()->each(function ($event) {

            $event->updateEventStatus();
            $event->updateRegistrationStatus();

        });

        $query = Event::query();

        if ($request->filled('search')) {

            $query->where(
                'title',
                'like',
                '%'.$request->search.'%'
            );
        }

        if ($request->filled('filter')) {

            if ($request->filter !== 'all') {

                $query->where(
                    'event_status',
                    $request->filter
                );
            }
        }

        $events = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $eventStats = Event::selectRaw("

            COUNT(*) as total_events,

            SUM(
                CASE
                    WHEN event_status = 'upcoming'
                    THEN 1 ELSE 0
                END
            ) as upcoming_events,

            SUM(
                CASE
                    WHEN event_status = 'present'
                    THEN 1 ELSE 0
                END
            ) as present_events,

            SUM(
                CASE
                    WHEN event_status = 'finished'
                    THEN 1 ELSE 0
                END
            ) as finished_events

        ")->first();

        return view('admin.events.index', [

            'events' => $events,
            'totalEvents' => $eventStats->total_events,
            'upcomingEvents' => $eventStats->upcoming_events,
            'presentEvents' => $eventStats->present_events,
            'finishedEvents' => $eventStats->finished_events,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | View Participants
    |--------------------------------------------------------------------------
    */

    public function participants($id)
    {
        $event = Event::with([
            'registrations.user.memberProfile',
        ])->findOrFail($id);

        return view(
            'admin.events.participants',
            compact('event')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Event
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'event_time' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'registration_required' => 'required',
            'event_fee' => 'nullable|numeric|min:0',

        ]);

        if ($request->registration_required == 1) {

            $request->validate([

                'max_participants' => 'required|integer|min:1',
                'registration_deadline' => 'required|date|before_or_equal:event_date',

            ]);
        }

        try {

            $posterPath = null;

            if ($request->hasFile('poster')) {

                $posterPath = Storage::disk(config('filesystems.default'))
                    ->putFile(
                        'event-posters',
                        $request->file('poster')
                    );
            }

            $event = Event::create([

                'title' => $request->title,
                'description' => $request->description,
                'venue' => $request->venue,
                'event_date' => $request->event_date,
                'event_time' => $request->event_time,
                'poster' => $posterPath,

                'registration_required' => $request->registration_required,

                'event_fee' => $request->event_fee ?: null,

                'max_participants' => $request->registration_required == 1
                    ? $request->max_participants
                    : null,

                'registration_deadline' => $request->registration_required == 1
                    ? $request->registration_deadline
                    : null,

                'registration_status' => 'open',
                'event_status' => 'upcoming',
                'created_by' => auth()->id(),

            ]);

            NotificationService::notifyMembers(

                'New Event',

                '"'.$event->title.'" has been posted. Check the Events page for more information.',

                'event',

                route('member.events.index')

            );

        } catch (\Exception $e) {

            dd($e->getMessage());

        }

        return redirect()
            ->route('admin.events.index')
            ->with(
                'success',
                'Event created successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Event
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        if ($event->event_status === 'finished') {

            return back()->with(
                'error',
                'Finished events cannot be edited.'
            );
        }

        $request->validate([

            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'event_time' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'registration_required' => 'required',
            'event_fee' => 'nullable|numeric|min:0',

        ]);

        if ($request->registration_required == 1) {

            $request->validate([

                'max_participants' => 'required|integer|min:1',
                'registration_deadline' => 'required|date|before_or_equal:event_date',

            ]);
        }

        $posterPath = $event->poster;

        if ($request->hasFile('poster')) {

            if ($event->poster) {

                Storage::disk(config('filesystems.default'))
                    ->delete($event->poster);

            }

            $posterPath = Storage::disk(config('filesystems.default'))
                ->putFile(
                    'event-posters',
                    $request->file('poster')
                );

        }

        $event->update([

            'title' => $request->title,
            'description' => $request->description,
            'venue' => $request->venue,
            'event_date' => $request->event_date,
            'event_time' => $request->event_time,
            'poster' => $posterPath,
            'registration_required' => $request->registration_required,
            'event_fee' => $request->event_fee ?: null,

            'max_participants' => $request->registration_required == 1
                ? $request->max_participants
                : null,

            'registration_deadline' => $request->registration_required == 1
                ? $request->registration_deadline
                : null,

        ]);

        return redirect()
            ->route('admin.events.index')
            ->with(
                'success',
                'Event updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Event
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        if (

            $event->registrations()->count() > 0 ||
            $event->attendances()->count() > 0

        ) {

            return back()->with(
                'error',
                'Cannot delete event with records.'
            );
        }

        if ($event->poster) {

            Storage::disk(config('filesystems.default'))
                ->delete($event->poster);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with(
                'success',
                'Event deleted successfully.'
            );
    }

    public function participantsData($id)
    {
        $event = Event::findOrFail($id);

        $participants = [];

        /*
        |--------------------------------------------------------------------------
        | Pre Registration Event
        |--------------------------------------------------------------------------
        */

        if ($event->registration_required) {

            $event->load([

                'registrations.user.memberProfile',

            ]);

            $participants = $event->registrations->map(

                function ($registration) {

                    return [

                        'name' => $registration
                            ->user
                            ->memberProfile
                            ->fullName(),

                        'student_number' => $registration
                            ->user
                            ->memberProfile
                            ->student_number,

                        'membership_id' => $registration
                            ->user
                            ->memberProfile
                            ->membership_id,

                        'date' => $registration
                            ->created_at
                            ->format('M d, Y'),

                        'status' => $registration->status,
                    ];
                }

            );

        }

        /*
        |--------------------------------------------------------------------------
        | Open Attendance Event
        |--------------------------------------------------------------------------
        */

        else {

            $event->load([

                'attendances.user.memberProfile',

            ]);

            $participants = $event->attendances->map(

                function ($attendance) {

                    return [

                        'name' => $attendance
                            ->user
                            ->memberProfile
                            ->fullName(),

                        'student_number' => $attendance
                            ->user
                            ->memberProfile
                            ->student_number,

                        'membership_id' => $attendance
                            ->user
                            ->memberProfile
                            ->membership_id,

                        'date' => $attendance
                            ->created_at
                            ->format('M d, Y'),

                        'status' => 'present',
                    ];
                }

            );

        }

        return response()->json([

            'participants' => $participants,

        ]);
    }
}
