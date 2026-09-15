<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\MembershipPayment;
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

        /*
        |--------------------------------------------------------------------------
        | Validate Event Details
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
            ],

            'venue' => [
                'required',
                'string',
                'max:255',
            ],

            'event_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:2100-12-31',
            ],

            'event_time' => [
                'required',
                'date_format:H:i',
            ],

            'poster' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:51200',
            ],

            /*
            |--------------------------------------------------------------------------
            | Registration Method
            |--------------------------------------------------------------------------
            */

            'registration_required' => [
                'required',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Maximum Participant
            |--------------------------------------------------------------------------
            |
            | Optional for both registration methods.
            | Maximum: 9,999 participants.
            | Whole numbers only.
            |
            */

            'max_participants' => [
                'nullable',
                'integer',
                'min:1',
                'max:9999',
            ],

            /*
            |--------------------------------------------------------------------------
            | Registration Fee
            |--------------------------------------------------------------------------
            |
            | Maximum: 99,999.99
            | Maximum 2 decimal places.
            |
            */

            'event_fee' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999.99',
                'decimal:0,2',
            ],

            /*
            |--------------------------------------------------------------------------
            | Registration Deadline
            |--------------------------------------------------------------------------
            */

            'registration_deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
                'before_or_equal:2100-12-31',
            ],

            /*
            |--------------------------------------------------------------------------
            | Registration Fee Deadline
            |--------------------------------------------------------------------------
            */

            'registration_fee_deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
                'before_or_equal:2100-12-31',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Registration Method Rules
        |--------------------------------------------------------------------------
        */

        $registrationRequired = (bool) $request->registration_required;

        /*
        |--------------------------------------------------------------------------
        | No Pre-Registration
        |--------------------------------------------------------------------------
        |
        | Registration fee and registration deadline do not apply.
        |
        */

        if (! $registrationRequired) {

            $validated['event_fee'] = null;

            $validated['registration_deadline'] = null;

            $validated['registration_fee_deadline'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Required Pre-Registration
        |--------------------------------------------------------------------------
        */

        if ($registrationRequired) {

            if (! $request->filled('registration_deadline')) {

                return back()
                    ->withErrors([
                        'registration_deadline' => 'Registration Deadline is required when pre-registration is enabled.',
                    ])
                    ->withInput();
            }

            /*
            |--------------------------------------------------------------------------
            | Registration Deadline Cannot Be After Event Date
            |--------------------------------------------------------------------------
            */

            if (
                $request->filled('event_date')
                && $request->filled('registration_deadline')
                && $request->registration_deadline > $request->event_date
            ) {

                return back()
                    ->withErrors([
                        'registration_deadline' => 'Registration Deadline cannot be later than the Event Date.',
                    ])
                    ->withInput();
            }

            /*
            |--------------------------------------------------------------------------
            | Registration Fee Deadline
            |--------------------------------------------------------------------------
            |
            | Only required for paid pre-registration events.
            |
            */

            $eventFee = $request->input('event_fee');

            if (
                $eventFee !== null
                && $eventFee !== ''
                && (float) $eventFee > 0
            ) {

                if (! $request->filled('registration_fee_deadline')) {

                    return back()
                        ->withErrors([
                            'registration_fee_deadline' => 'Registration Fee Deadline is required for paid events.',
                        ])
                        ->withInput();
                }

                /*
                |--------------------------------------------------------------------------
                | Fee Deadline Cannot Be After Registration Deadline
                |--------------------------------------------------------------------------
                */

                if (
                    $request->registration_fee_deadline
                    > $request->registration_deadline
                ) {

                    return back()
                        ->withErrors([
                            'registration_fee_deadline' => 'Registration Fee Deadline cannot be later than the Registration Deadline.',
                        ])
                        ->withInput();
                }

                /*
                |--------------------------------------------------------------------------
                | Fee Deadline Cannot Be After Event Date
                |--------------------------------------------------------------------------
                */

                if (
                    $request->registration_fee_deadline
                    > $request->event_date
                ) {

                    return back()
                        ->withErrors([
                            'registration_fee_deadline' => 'Registration Fee Deadline cannot be later than the Event Date.',
                        ])
                        ->withInput();
                }

            } else {

                /*
                |--------------------------------------------------------------------------
                | Free Pre-Registration
                |--------------------------------------------------------------------------
                |
                | No payment deadline is needed when the event is free.
                |
                */

                $validated['event_fee'] = null;

                $validated['registration_fee_deadline'] = null;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Create Event
        |--------------------------------------------------------------------------
        */

        $event = new Event;

        $event->title = $validated['title'];

        $event->description = $validated['description'];

        $event->venue = $validated['venue'];

        $event->event_date = $validated['event_date'];

        $event->event_time = $validated['event_time'];

        $event->registration_required = $registrationRequired;

        /*
        |--------------------------------------------------------------------------
        | Maximum Participants
        |--------------------------------------------------------------------------
        |
        | This is allowed for BOTH registration methods.
        |
        */

        $event->max_participants =
            $validated['max_participants'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Registration Fee
        |--------------------------------------------------------------------------
        */

        $event->event_fee =
            $validated['event_fee'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Registration Deadline
        |--------------------------------------------------------------------------
        */

        $event->registration_deadline =
            $validated['registration_deadline'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Registration Fee Deadline
        |--------------------------------------------------------------------------
        */

        $event->registration_fee_deadline =
            $validated['registration_fee_deadline'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Initial Status
        |--------------------------------------------------------------------------
        */

        $event->registration_status = 'open';

        $event->event_status = 'upcoming';

        $event->created_by = auth()->id();

        /*
        |--------------------------------------------------------------------------
        | Upload Poster
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('poster')) {

            $event->poster = $request
                ->file('poster')
                ->store('event-posters', config('filesystems.default'));
        }

        $event->save();

        /*
        |--------------------------------------------------------------------------
        | Update Registration Status
        |--------------------------------------------------------------------------
        */

        $event->updateRegistrationStatus();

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
        $this->authorizeEventManagement();

        $event = Event::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Prevent Editing Finished Events
        |--------------------------------------------------------------------------
        */

        $event->updateEventStatus();

        if ($event->event_status === 'finished') {

            return back()
                ->with('error', 'Finished events cannot be edited.');
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Event Details
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
            ],

            'venue' => [
                'required',
                'string',
                'max:255',
            ],

            'event_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:2100-12-31',
            ],

            'event_time' => [
                'required',
                'date_format:H:i',
            ],

            'poster' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:51200',
            ],

            /*
            |--------------------------------------------------------------------------
            | Registration Method
            |--------------------------------------------------------------------------
            */

            'registration_required' => [
                'required',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Maximum Participant
            |--------------------------------------------------------------------------
            |
            | Optional for both registration methods.
            | Whole numbers only.
            | Maximum 9,999.
            |
            */

            'max_participants' => [
                'nullable',
                'integer',
                'min:1',
                'max:9999',
            ],

            /*
            |--------------------------------------------------------------------------
            | Registration Fee
            |--------------------------------------------------------------------------
            |
            | Maximum 99,999.99
            | Maximum 2 decimal places.
            |
            */

            'event_fee' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999.99',
                'decimal:0,2',
            ],

            /*
            |--------------------------------------------------------------------------
            | Registration Deadline
            |--------------------------------------------------------------------------
            */

            'registration_deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
                'before_or_equal:2100-12-31',
            ],

            /*
            |--------------------------------------------------------------------------
            | Registration Fee Deadline
            |--------------------------------------------------------------------------
            */

            'registration_fee_deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
                'before_or_equal:2100-12-31',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Registration Method
        |--------------------------------------------------------------------------
        */

        $registrationRequired = (bool) $request->registration_required;

        /*
        |--------------------------------------------------------------------------
        | No Pre-Registration
        |--------------------------------------------------------------------------
        |
        | Registration fee and registration deadlines do not apply.
        |
        */

        if (! $registrationRequired) {

            $validated['event_fee'] = null;

            $validated['registration_deadline'] = null;

            $validated['registration_fee_deadline'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Required Pre-Registration
        |--------------------------------------------------------------------------
        */

        if ($registrationRequired) {

            /*
            |--------------------------------------------------------------------------
            | Registration Deadline Is Required
            |--------------------------------------------------------------------------
            */

            if (! $request->filled('registration_deadline')) {

                return back()
                    ->withErrors([
                        'registration_deadline' => 'Registration Deadline is required when pre-registration is enabled.',
                    ])
                    ->withInput();
            }

            /*
            |--------------------------------------------------------------------------
            | Registration Deadline Cannot Be After Event Date
            |--------------------------------------------------------------------------
            */

            if (
                $request->registration_deadline
                > $request->event_date
            ) {

                return back()
                    ->withErrors([
                        'registration_deadline' => 'Registration Deadline cannot be later than the Event Date.',
                    ])
                    ->withInput();
            }

            /*
            |--------------------------------------------------------------------------
            | Registration Fee Deadline
            |--------------------------------------------------------------------------
            |
            | Only paid pre-registration events require this.
            |
            */

            $eventFee = $request->input('event_fee');

            if (
                $eventFee !== null
                && $eventFee !== ''
                && (float) $eventFee > 0
            ) {

                if (! $request->filled('registration_fee_deadline')) {

                    return back()
                        ->withErrors([
                            'registration_fee_deadline' => 'Registration Fee Deadline is required for paid events.',
                        ])
                        ->withInput();
                }

                /*
                |--------------------------------------------------------------------------
                | Fee Deadline Cannot Be After Registration Deadline
                |--------------------------------------------------------------------------
                */

                if (
                    $request->registration_fee_deadline
                    > $request->registration_deadline
                ) {

                    return back()
                        ->withErrors([
                            'registration_fee_deadline' => 'Registration Fee Deadline cannot be later than the Registration Deadline.',
                        ])
                        ->withInput();
                }

                /*
                |--------------------------------------------------------------------------
                | Fee Deadline Cannot Be After Event Date
                |--------------------------------------------------------------------------
                */

                if (
                    $request->registration_fee_deadline
                    > $request->event_date
                ) {

                    return back()
                        ->withErrors([
                            'registration_fee_deadline' => 'Registration Fee Deadline cannot be later than the Event Date.',
                        ])
                        ->withInput();
                }

            } else {

                /*
                |--------------------------------------------------------------------------
                | Free Pre-Registration
                |--------------------------------------------------------------------------
                */

                $validated['event_fee'] = null;

                $validated['registration_fee_deadline'] = null;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Event
        |--------------------------------------------------------------------------
        */

        $event->title = $validated['title'];

        $event->description = $validated['description'];

        $event->venue = $validated['venue'];

        $event->event_date = $validated['event_date'];

        $event->event_time = $validated['event_time'];

        $event->registration_required = $registrationRequired;

        /*
        |--------------------------------------------------------------------------
        | Maximum Participants
        |--------------------------------------------------------------------------
        |
        | Allowed for both pre-registration and open-attendance events.
        |
        */

        $event->max_participants =
            $validated['max_participants'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Registration Fee
        |--------------------------------------------------------------------------
        */

        $event->event_fee =
            $validated['event_fee'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Registration Deadline
        |--------------------------------------------------------------------------
        */

        $event->registration_deadline =
            $validated['registration_deadline'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Registration Fee Deadline
        |--------------------------------------------------------------------------
        */

        $event->registration_fee_deadline =
            $validated['registration_fee_deadline'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Poster Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('poster')) {

            $event->poster = $request
                ->file('poster')
                ->store(
                    'event-posters',
                    config('filesystems.default')
                );
        }

        $event->save();

        /*
        |--------------------------------------------------------------------------
        | Recalculate Registration Status
        |--------------------------------------------------------------------------
        */

        $event->updateRegistrationStatus();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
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

        $participants = collect();

        /*
        |--------------------------------------------------------------------------
        | PRE-REGISTRATION EVENT
        |--------------------------------------------------------------------------
        */

        if ($event->registration_required) {

            $event->load([
                'registrations.user.memberProfile',
                'attendances',
            ]);

            /*
            |--------------------------------------------------------------------------
            | Attendance Lookup
            |--------------------------------------------------------------------------
            */

            $attendanceMap = $event->attendances
                ->keyBy('user_id');

            /*
            |--------------------------------------------------------------------------
            | Approved Event Payments
            |--------------------------------------------------------------------------
            |
            | An approved payment means the pre-registered participant
            | successfully secured their slot.
            |
            */

            $approvedPayments = MembershipPayment::query()
                ->where('event_id', $event->id)
                ->where('payment_status', 'approved')
                ->pluck('user_id')
                ->flip();

            $participants = $event->registrations
                ->filter(function ($registration) {

                    /*
                    | Cancelled registrations should not appear in
                    | the active participant list.
                    */

                    return $registration->status !== 'cancelled';

                })
                ->map(function ($registration) use (
                    $event,
                    $attendanceMap,
                    $approvedPayments
                ) {

                    $memberProfile =
                        $registration->user->memberProfile;

                    /*
                    |--------------------------------------------------------------------------
                    | Registration Status
                    |--------------------------------------------------------------------------
                    */

                    $registrationStatus = 'Registered';

                    /*
                    | Paid pre-registration:
                    | no approved payment = Pre-registered
                    */

                    if (
                        $event->event_fee !== null
                        && (float) $event->event_fee > 0
                        && ! $approvedPayments->has(
                            $registration->user_id
                        )
                    ) {

                        $registrationStatus = 'Pre-registered';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Attendance Status
                    |--------------------------------------------------------------------------
                    */

                    $attendance =
                        $attendanceMap->get(
                            $registration->user_id
                        );

                    if ($attendance) {

                        $attendanceStatus = 'Present';

                    } elseif ($event->event_status === 'finished') {

                        $attendanceStatus = 'Absent';

                    } else {

                        /*
                        | Before the event is finished, absence cannot
                        | yet be considered final.
                        */

                        $attendanceStatus = 'Absent';
                    }

                    return [

                        'student_number' => $memberProfile->student_number,

                        'name' => $memberProfile->fullName(),

                        'year_level' => $memberProfile->year_level,

                        'section' => $memberProfile->section,

                        'registration_status' => $registrationStatus,

                        'attendance_status' => $attendanceStatus,

                        'check_in_time' => $attendance &&
                            $attendance->time_in
                                ? $attendance->time_in->format('h:i A')
                                : '-',

                        /*
                        | Used internally for sorting.
                        */

                        'sort_date' => $registration->created_at
                            ->format('Y-m-d H:i:s'),
                    ];
                })
                ->values();

        } else {

            /*
            |--------------------------------------------------------------------------
            | NO PRE-REGISTRATION EVENT
            |--------------------------------------------------------------------------
            */

            $event->load([
                'attendances.user.memberProfile',
            ]);

            $participants = $event->attendances
                ->map(function ($attendance) {

                    $memberProfile =
                        $attendance->user->memberProfile;

                    return [

                        'student_number' => $memberProfile->student_number,

                        'name' => $memberProfile->fullName(),

                        'year_level' => $memberProfile->year_level,

                        'section' => $memberProfile->section,

                        /*
                        | No pre-registration means the participant
                        | becomes registered through attendance.
                        */

                        'registration_status' => 'Registered',

                        'attendance_status' => 'Present',

                        'check_in_time' => $attendance->time_in
                                ? $attendance->time_in->format('h:i A')
                                : '-',

                        /*
                        | Used internally for sorting.
                        */

                        'sort_date' => $attendance->created_at
                            ->format('Y-m-d H:i:s'),
                    ];
                })
                ->values();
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

        /*
        |--------------------------------------------------------------------------
        | Report Type
        |--------------------------------------------------------------------------
        */

        $type = $request->input('type');

        /*
        |--------------------------------------------------------------------------
        | Applied Filters
        |--------------------------------------------------------------------------
        |
        | These values should come from the participant filters AFTER the
        | user clicks "Apply Filters".
        |
        */

        $yearLevel = $request->input('year_level');

        $section = $request->input('section');

        $registeredDate = $request->input('registered_date');

        $statusFilter = $request->input('status');

        $search = trim(
            strtolower(
                $request->input('search', '')
            )
        );

        $sort = $request->input(
            'sort',
            'az'
        );

        /*
        |--------------------------------------------------------------------------
        | Load Event Data
        |--------------------------------------------------------------------------
        */

        $event->load([
            'registrations.user.memberProfile',
            'attendances.user.memberProfile',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prepare Participants
        |--------------------------------------------------------------------------
        */

        $participants = collect();

        /*
        |--------------------------------------------------------------------------
        | EVENT WITH PRE-REGISTRATION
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

                    $memberProfile =
                        $registration
                            ->user
                            ->memberProfile;

                    /*
                    |--------------------------------------------------------------------------
                    | Determine Participant Status
                    |--------------------------------------------------------------------------
                    */

                    $status = 'registered';

                    /*
                    |--------------------------------------------------------------------------
                    | Cancelled Registration
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $registration->status ===
                        'cancelled'
                    ) {

                        $status = 'cancelled';

                        /*
                        |--------------------------------------------------------------------------
                        | Present
                        |--------------------------------------------------------------------------
                        */

                    } elseif (
                        in_array(
                            $registration->user_id,
                            $attendanceUserIds
                        )
                    ) {

                        $status = 'present';

                        /*
                        |--------------------------------------------------------------------------
                        | Absent
                        |--------------------------------------------------------------------------
                        */

                    } elseif (
                        $event->event_status ===
                        'finished'
                    ) {

                        $status = 'absent';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Attendance Record
                    |--------------------------------------------------------------------------
                    */

                    $attendance =
                        $attendanceMap->get(
                            $registration->user_id
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | Participant Data
                    |--------------------------------------------------------------------------
                    */

                    return [

                        'name' => $memberProfile->fullName(),

                        'student_number' => $memberProfile->student_number,

                        'membership_id' => $memberProfile->membership_id,

                        'year_level' => $memberProfile->year_level,

                        'section' => $memberProfile->section,

                        /*
                        | Registration date is used for
                        | pre-registration events.
                        */

                        'date' => $registration->created_at,

                        'display_date' => $registration->created_at
                            ->format('M d, Y'),

                        /*
                        | Time the attendance was recorded.
                        */

                        'recorded_date' => $attendance &&
                            $attendance->time_in
                                ? $attendance->time_in
                                : null,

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
            | EVENT WITHOUT PRE-REGISTRATION
            |--------------------------------------------------------------------------
            |
            | Open-attendance events do not have registrations.
            | Every attendance record represents a participant.
            |
            */

            $participants =
                $event->attendances->map(
                    function ($attendance) {

                        $memberProfile =
                            $attendance
                                ->user
                                ->memberProfile;

                        /*
                        |--------------------------------------------------------------------------
                        | Participant Data
                        |--------------------------------------------------------------------------
                        */

                        return [

                            'name' => $memberProfile->fullName(),

                            'student_number' => $memberProfile->student_number,

                            'membership_id' => $memberProfile->membership_id,

                            'year_level' => $memberProfile->year_level,

                            'section' => $memberProfile->section,

                            /*
                            | Open-attendance events do not have
                            | registration records, so the attendance
                            | creation date is used as the participant date.
                            */

                            'date' => $attendance->created_at,

                            'display_date' => $attendance->created_at
                                ->format('M d, Y'),

                            'recorded_date' => $attendance->time_in
                                    ? $attendance->time_in
                                    : null,

                            'recorded_time' => $attendance->time_in
                                    ? $attendance->time_in
                                        ->format('h:i A')
                                    : '-',

                            'status' => 'present',
                        ];
                    }
                );
        }

        /*
        |--------------------------------------------------------------------------
        | YEAR LEVEL FILTER
        |--------------------------------------------------------------------------
        */

        if ($yearLevel) {

            $participants =
                $participants->filter(
                    function ($participant) use (
                        $yearLevel
                    ) {

                        return
                            $participant['year_level'] ===
                            $yearLevel;
                    }
                );
        }

        /*
        |--------------------------------------------------------------------------
        | SECTION FILTER
        |--------------------------------------------------------------------------
        */

        if ($section) {

            $participants =
                $participants->filter(
                    function ($participant) use (
                        $section
                    ) {

                        return
                            $participant['section'] ===
                            $section;
                    }
                );
        }

        /*
        |--------------------------------------------------------------------------
        | REGISTERED DATE FILTER
        |--------------------------------------------------------------------------
        |
        | For pre-registration events:
        |     registration date
        |
        | For open-attendance events:
        |     attendance date
        |
        */

        if ($registeredDate) {

            $filterDate =
                substr(
                    $registeredDate,
                    0,
                    10
                );

            $participants =
                $participants->filter(
                    function ($participant) use (
                        $filterDate
                    ) {

                        if (
                            empty(
                                $participant['date']
                            )
                        ) {

                            return false;
                        }

                        return
                            $participant['date']
                                ->format('Y-m-d') ===
                            $filterDate;
                    }
                );
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS FILTER
        |--------------------------------------------------------------------------
        |
        | Supported participant statuses:
        |
        | registered
        | present
        | absent
        |
        | Existing cancelled records are preserved.
        |
        */

        if ($statusFilter) {

            $participants =
                $participants->filter(
                    function ($participant) use (
                        $statusFilter
                    ) {

                        return
                            $participant['status'] ===
                            $statusFilter;
                    }
                );
        }

        /*
        |--------------------------------------------------------------------------
        | SEARCH FILTER
        |--------------------------------------------------------------------------
        |
        | Search by:
        |
        | - Name
        | - Student Number
        |
        */

        if ($search !== '') {

            $participants =
                $participants->filter(
                    function ($participant) use (
                        $search
                    ) {

                        $name =
                            strtolower(
                                $participant['name'] ?? ''
                            );

                        $studentNumber =
                            strtolower(
                                $participant[
                                    'student_number'
                                ] ?? ''
                            );

                        return
                            str_contains(
                                $name,
                                $search
                            ) ||
                            str_contains(
                                $studentNumber,
                                $search
                            );
                    }
                );
        }

        /*
        |--------------------------------------------------------------------------
        | SORTING
        |--------------------------------------------------------------------------
        |
        | A-Z:
        |     Ascending by participant name
        |
        | Z-A:
        |     Descending by participant name
        |
        */

        $participants =
            $participants
                ->sort(
                    function (
                        $a,
                        $b
                    ) use ($sort) {

                        $nameA =
                            strtolower(
                                $a['name'] ?? ''
                            );

                        $nameB =
                            strtolower(
                                $b['name'] ?? ''
                            );

                        /*
                        |--------------------------------------------------------------------------
                        | Z-A
                        |--------------------------------------------------------------------------
                        */

                        if ($sort === 'za') {

                            return $nameB <=> $nameA;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | A-Z
                        |--------------------------------------------------------------------------
                        */

                        return $nameA <=> $nameB;
                    }
                )
                ->values();

        /*
        |--------------------------------------------------------------------------
        | Generate PDF
        |--------------------------------------------------------------------------
        */

        $pdf =
            Pdf::loadView(
                'admin.events.reports.event-report',
                [
                    'event' => $event,

                    'participants' => $participants,

                    'type' => $type,
                ]
            );

        /*
        |--------------------------------------------------------------------------
        | PDF Format
        |--------------------------------------------------------------------------
        */

        $pdf->setPaper(
            'a4',
            'landscape'
        );

        /*
        |--------------------------------------------------------------------------
        | Download / Display Report
        |--------------------------------------------------------------------------
        */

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
