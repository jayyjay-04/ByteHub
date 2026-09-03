<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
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
        $this->authorizeEventManagement();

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
    | Event Records Report
    |--------------------------------------------------------------------------
    */

    public function eventReport(Request $request)
    {
        $this->authorizeEventManagement();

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

        if ($request->filled('filter') && $request->filter !== 'all') {

            $query->where(
                'event_status',
                $request->filter
            );

        }

        $events = $query
            ->latest()
            ->get();

        $filters = [

            'search' => $request->search ?: 'All',

            'filter' => match ($request->filter) {

                'upcoming' => 'Upcoming',

                'present' => 'Present',

                'finished' => 'Finished',

                default => 'All Events',

            },

        ];

        $pdf = Pdf::loadView(
            'admin.events.reports.event-list',
            [
                'events' => $events,
                'filters' => $filters,
            ]
        )->setPaper(
            'a4',
            'landscape'
        );

        return $pdf->stream(
            'Event_Report.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | View Participants
    |--------------------------------------------------------------------------
    */

    public function participants($id)
    {
        $this->authorizeEventManagement();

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
        $this->authorizeEventManagement();

        $request->validate([

            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',

            'event_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:'.now()->addYears(4)->toDateString(),
            ],

            'event_time' => 'required',

            'poster' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:25600',
            ],

            'registration_required' => 'required',
            'event_fee' => 'nullable|numeric|min:0',

        ]);

        if ($request->registration_required == 1) {

            $request->validate([

                'max_participants' => 'required|integer|min:1',

                'registration_deadline' => [
                    'required',
                    'date',
                    'before_or_equal:event_date',
                ],

            ]);
        }

        try {

            $posterPath = null;

            if ($request->hasFile('poster')) {

                $posterPath = Storage::disk(
                    config('filesystems.default')
                )->putFile(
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

                '"'.$event->title.
                '" has been posted. Check the Events page for more information.',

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
        $this->authorizeEventManagement();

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

            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:25600',

            'registration_required' => 'required',

            'event_fee' => 'nullable|numeric|min:0',

        ]);

        if ($request->registration_required == 1) {

            $request->validate([

                'max_participants' => 'required|integer|min:1',

                'registration_deadline' => [
                    'required',
                    'date',
                    'before_or_equal:event_date',
                ],

            ]);
        }

        $posterPath = $event->poster;

        if ($request->hasFile('poster')) {

            if ($event->poster) {

                Storage::disk(
                    config('filesystems.default')
                )->delete(
                    $event->poster
                );

            }

            $posterPath = Storage::disk(
                config('filesystems.default')
            )->putFile(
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
    | Delete / Archive Event
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $this->authorizeArchiveManagement();

        $event = Event::findOrFail($id);

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with(
                'success',
                'Event archived successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Archived Events
    |--------------------------------------------------------------------------
    */

    public function archived()
    {
        $this->authorizeArchiveManagement();

        $events = Event::onlyTrashed()
            ->latest('deleted_at')
            ->get();

        return view(
            'admin.events.partials.archived-events-table',
            compact('events')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Restore Event
    |--------------------------------------------------------------------------
    */

    public function restore($id)
    {
        $this->authorizeArchiveManagement();

        $event = Event::onlyTrashed()
            ->findOrFail($id);

        $event->restore();

        return back()->with(
            'success',
            'Event restored successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Permanently Delete Event
    |--------------------------------------------------------------------------
    */

    public function forceDelete($id)
    {
        $this->authorizePermanentDeletion();

        $event = Event::onlyTrashed()
            ->findOrFail($id);

        if ($event->poster) {

            Storage::disk(
                config('filesystems.default')
            )->delete(
                $event->poster
            );

        }

        $event->forceDelete();

        return back()->with(
            'success',
            'Event permanently deleted.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Participants Data
    |--------------------------------------------------------------------------
    */

    public function participantsData($id)
    {
        $this->authorizeEventManagement();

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
                'attendances',
            ]);

            $attendanceUserIds = $event->attendances
                ->pluck('user_id')
                ->toArray();

            $attendanceMap = $event->attendances
                ->keyBy('user_id');

            $participants = $event->registrations->map(
                function ($registration) use (
                    $attendanceUserIds,
                    $attendanceMap,
                    $event
                ) {

                    $status = 'registered';

                    if (
                        $registration->status === 'cancelled'
                    ) {

                        $status = 'cancelled';

                    } elseif (
                        in_array(
                            $registration->user_id,
                            $attendanceUserIds
                        )
                    ) {

                        $status = 'attended';

                    } elseif (
                        $event->event_status === 'finished'
                    ) {

                        $status = 'absent';

                    }

                    $attendance = $attendanceMap
                        ->get($registration->user_id);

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

                        'recorded_time' => $attendance &&
                            $attendance->time_in
                                ? $attendance->time_in
                                    ->format('h:i A')
                                : '-',

                        'status' => $status,

                    ];
                }
            );

        } else {

            /*
            |--------------------------------------------------------------------------
            | Open Attendance Event
            |--------------------------------------------------------------------------
            */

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

                        'recorded_time' => $attendance->time_in
                                ? $attendance->time_in
                                    ->format('h:i A')
                                : '-',

                        'status' => 'present',

                    ];
                }
            );

        }

        return response()->json([

            'participants' => $participants,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Event Participant / Attendance Report
    |--------------------------------------------------------------------------
    */

    public function report(Request $request, Event $event)
    {
        $this->authorizeEventManagement();

        $type = $request->type;

        $event->load([
            'registrations.user.memberProfile',
            'attendances.user.memberProfile',
        ]);

        $participants = collect();

        /*
        |--------------------------------------------------------------------------
        | Event With Pre-Registration
        |--------------------------------------------------------------------------
        */

        if ($event->registration_required) {

            $attendanceMap = $event->attendances
                ->keyBy('user_id');

            $attendanceUserIds = $event->attendances
                ->pluck('user_id')
                ->toArray();

            $participants = $event->registrations->map(
                function ($registration) use (
                    $attendanceUserIds,
                    $attendanceMap,
                    $event
                ) {

                    $status = 'registered';

                    if (
                        $registration->status === 'cancelled'
                    ) {

                        $status = 'cancelled';

                    } elseif (
                        in_array(
                            $registration->user_id,
                            $attendanceUserIds
                        )
                    ) {

                        $status = 'attended';

                    } elseif (
                        $event->event_status === 'finished'
                    ) {

                        $status = 'absent';

                    }

                    $attendance = $attendanceMap
                        ->get($registration->user_id);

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

                        'date' => $registration->created_at,

                        'recorded_date' => $attendance &&
                            $attendance->time_in
                                ? $attendance->time_in
                                : null,

                        'recorded_time' => $attendance &&
                            $attendance->time_in
                                ? $attendance->time_in
                                : null,

                        'status' => $status,

                    ];
                }
            );

        } else {

            /*
            |--------------------------------------------------------------------------
            | Event Without Pre-Registration
            |--------------------------------------------------------------------------
            */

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

                        'date' => $attendance->created_at,

                        'recorded_date' => $attendance->time_in
                                ? $attendance->time_in
                                : null,

                        'recorded_time' => $attendance->time_in
                                ? $attendance->time_in
                                : null,

                        'status' => 'present',

                    ];
                }
            );

        }

        $pdf = Pdf::loadView(
            'admin.events.reports.event-report',
            [

                'event' => $event,

                'participants' => $participants,

                'type' => $type,

            ]
        );

        $pdf->setPaper(
            'a4',
            'landscape'
        );

        return $pdf->stream(

            $type === 'attendance'
                ? 'event-attendance-report.pdf'
                : 'event-participant-list.pdf'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Open Registration
    |--------------------------------------------------------------------------
    */

    public function openRegistration($id)
    {
        $this->authorizeEventManagement();

        $event = Event::findOrFail($id);

        $event->update([

            'registration_status' => 'open',

        ]);

        return back()->with(
            'success',
            'Event registration opened successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Close Registration
    |--------------------------------------------------------------------------
    */

    public function closeRegistration($id)
    {
        $this->authorizeEventManagement();

        $event = Event::findOrFail($id);

        $event->update([

            'registration_status' => 'closed',

        ]);

        return back()->with(
            'success',
            'Event registration closed successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Event Management
    |--------------------------------------------------------------------------
    |
    | Admin, President and VP Internal.
    |
    */

    private function authorizeEventManagement(): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {

            return;

        }

        if (
            $user->role === 'officer' &&
            in_array(
                $user->officer_position,
                [
                    'president',
                    'vice_president_internal',
                ],
                true
            )
        ) {

            return;

        }

        abort(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Archive Management
    |--------------------------------------------------------------------------
    |
    | Admin and President only.
    |
    */

    private function authorizeArchiveManagement(): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {

            return;

        }

        if (
            $user->role === 'officer' &&
            $user->officer_position === 'president'
        ) {

            return;

        }

        abort(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Permanent Deletion
    |--------------------------------------------------------------------------
    |
    | Admin only.
    |
    */

    private function authorizePermanentDeletion(): void
    {
        if (auth()->user()->role !== 'admin') {

            abort(403);

        }
    }
}
