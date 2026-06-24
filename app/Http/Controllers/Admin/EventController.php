<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        // Auto update event statuses
        Event::all()->each(function ($event) {
            $event->updateEventStatus();
            $event->updateRegistrationStatus();
        });

        $query = Event::query();

        // Search by title
        if ($request->filled('search')) {
            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter by event status
        if ($request->filled('filter')) {
            if ($request->filter !== 'all') {
                $query->where(
                    'event_status',
                    $request->filter
                );
            }
        }

        $events = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Event statistics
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
            'events'         => $events,
            'totalEvents'    => $eventStats->total_events,
            'upcomingEvents' => $eventStats->upcoming_events,
            'presentEvents'  => $eventStats->present_events,
            'finishedEvents' => $eventStats->finished_events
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
            'registrations.user.memberProfile'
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
            'title'                 => 'required|string|max:255',
            'description'           => 'required|string',
            'venue'                 => 'required|string|max:255',
            'event_date'            => 'required|date|after_or_equal:today',
            'event_time'            => 'required',
            'poster'               => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'max_participants'      => 'required|integer|min:1',
            'registration_deadline' => 'required|date|before_or_equal:event_date'
        ]);

        DB::transaction(function () use ($request) {

            $posterPath = null;

            if ($request->hasFile('poster')) {
                $posterPath = $request->file('poster')
                    ->store('event-posters', 'public');
            }

            Event::create([
                'title'                 => $request->title,
                'description'           => $request->description,
                'venue'                 => $request->venue,
                'event_date'            => $request->event_date,
                'event_time'            => $request->event_time,
                'poster'                => $posterPath,
                'max_participants'      => $request->max_participants,
                'registration_deadline' => $request->registration_deadline,
                'registration_status'   => 'open',
                'event_status'          => 'upcoming',
                'created_by'            => auth()->id()
            ]);
        });

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Update Event
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        // Prevent editing finished events
        if ($event->event_status === 'finished') {
            return back()->with(
                'error',
                'Finished events cannot be edited.'
            );
        }

        $request->validate([
            'title'                 => 'required|string|max:255',
            'description'           => 'required|string',
            'venue'                 => 'required|string|max:255',
            'event_date'            => 'required|date|after_or_equal:today',
            'event_time'            => 'required',
            'poster'               => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'max_participants'      => 'required|integer|min:1',
            'registration_deadline' => 'required|date|before_or_equal:event_date'
        ]);

        DB::transaction(function () use ($request, $event) {

            $posterPath = $event->poster;

            if ($request->hasFile('poster')) {

                // Delete old poster
                if ($event->poster) {
                    Storage::disk('public')
                        ->delete($event->poster);
                }

                $posterPath = $request->file('poster')
                    ->store('event-posters', 'public');
            }

            $event->update([
                'title'                 => $request->title,
                'description'           => $request->description,
                'venue'                 => $request->venue,
                'event_date'            => $request->event_date,
                'event_time'            => $request->event_time,
                'poster'                => $posterPath,
                'max_participants'      => $request->max_participants,
                'registration_deadline' => $request->registration_deadline
            ]);
        });

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Event
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        // Prevent deleting event with participants
        if ($event->registrations()->count() > 0) {
            return back()->with(
                'error',
                'Cannot delete event with participants.'
            );
        }

        // Delete poster if exists
        if ($event->poster) {
            Storage::disk('public')
                ->delete($event->poster);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event deleted successfully.');
    }
}