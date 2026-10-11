<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\MembershipPayment;
use App\Services\AuditTrailService;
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

        if (

            $request->filled('filter')

            && $request->filter !== 'all'

        ) {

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

            'registration_required' => [

                'required',

                'boolean',

            ],

            'max_participants' => [

                'nullable',

                'integer',

                'min:1',

                'max:9999',

            ],

            'event_fee' => [

                'nullable',

                'numeric',

                'min:0',

                'max:99999.99',

                'decimal:0,2',

            ],

            'registration_deadline' => [

                'nullable',

                'date',

                'after_or_equal:today',

                'before_or_equal:2100-12-31',

            ],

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

        $registrationRequired =

            (bool) $request->registration_required;

        /*

        |--------------------------------------------------------------------------

        | No Pre-Registration

        |--------------------------------------------------------------------------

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

            | Registration Deadline Required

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

            | Registration Deadline Cannot Be Later Than Event Date

            |--------------------------------------------------------------------------

            */

            if (

                $request->filled('event_date')

                && $request->filled('registration_deadline')

                && $request->registration_deadline >

                    $request->event_date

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

            */

            $eventFee =

                $request->input('event_fee');

            if (

                $eventFee !== null

                && $eventFee !== ''

                && (float) $eventFee > 0

            ) {

                if (

                    ! $request->filled(

                        'registration_fee_deadline'

                    )

                ) {

                    return back()

                        ->withErrors([

                            'registration_fee_deadline' => 'Registration Fee Deadline is required for paid events.',

                        ])

                        ->withInput();

                }

                /*

                |--------------------------------------------------------------------------

                | Fee Deadline Cannot Be Later Than Registration Deadline

                |--------------------------------------------------------------------------

                */

                if (

                    $request->registration_fee_deadline >

                    $request->registration_deadline

                ) {

                    return back()

                        ->withErrors([

                            'registration_fee_deadline' => 'Registration Fee Deadline cannot be later than the Registration Deadline.',

                        ])

                        ->withInput();

                }

                /*

                |--------------------------------------------------------------------------

                | Fee Deadline Cannot Be Later Than Event Date

                |--------------------------------------------------------------------------

                */

                if (

                    $request->registration_fee_deadline >

                    $request->event_date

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

        | Create Event

        |--------------------------------------------------------------------------

        */

        $event = new Event;

        $event->title =

            $validated['title'];

        $event->description =

            $validated['description'];

        $event->venue =

            $validated['venue'];

        $event->event_date =

            $validated['event_date'];

        $event->event_time =

            $validated['event_time'];

        $event->registration_required =

            $registrationRequired;

        $event->max_participants =

            $validated['max_participants'] ?? null;

        $event->event_fee =

            $validated['event_fee'] ?? null;

        $event->registration_deadline =

            $validated['registration_deadline'] ?? null;

        $event->registration_fee_deadline =

            $validated['registration_fee_deadline'] ?? null;

        $event->registration_status =

            'open';

        $event->event_status =

            'upcoming';

        $event->created_by =

            auth()->id();

        /*

        |--------------------------------------------------------------------------

        | Upload Poster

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

        $event->updateRegistrationStatus();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Created event: '.$event->title
        );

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

        /*

        |--------------------------------------------------------------------------

        | Prevent Editing Finished Events

        |--------------------------------------------------------------------------

        */

        $event->updateEventStatus();

        if ($event->event_status === 'finished') {

            return back()

                ->with(

                    'error',

                    'Finished events cannot be edited.'

                );

        }

        /*

        |--------------------------------------------------------------------------

        | Validate Event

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

            'registration_required' => [

                'required',

                'boolean',

            ],

            'max_participants' => [

                'nullable',

                'integer',

                'min:1',

                'max:9999',

            ],

            'event_fee' => [

                'nullable',

                'numeric',

                'min:0',

                'max:99999.99',

                'decimal:0,2',

            ],

            'registration_deadline' => [

                'nullable',

                'date',

                'after_or_equal:today',

                'before_or_equal:2100-12-31',

            ],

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

        $registrationRequired =

            (bool) $request->registration_required;

        /*

        |--------------------------------------------------------------------------

        | No Pre-Registration

        |--------------------------------------------------------------------------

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

            if (

                ! $request->filled(

                    'registration_deadline'

                )

            ) {

                return back()

                    ->withErrors([

                        'registration_deadline' => 'Registration Deadline is required when pre-registration is enabled.',

                    ])

                    ->withInput();

            }

            /*

            |--------------------------------------------------------------------------

            | Registration Deadline Cannot Be Later Than Event Date

            |--------------------------------------------------------------------------

            */

            if (

                $request->registration_deadline >

                $request->event_date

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

            */

            $eventFee =

                $request->input('event_fee');

            if (

                $eventFee !== null

                && $eventFee !== ''

                && (float) $eventFee > 0

            ) {

                if (

                    ! $request->filled(

                        'registration_fee_deadline'

                    )

                ) {

                    return back()

                        ->withErrors([

                            'registration_fee_deadline' => 'Registration Fee Deadline is required for paid events.',

                        ])

                        ->withInput();

                }

                /*

                |--------------------------------------------------------------------------

                | Fee Deadline Cannot Be Later Than Registration Deadline

                |--------------------------------------------------------------------------

                */

                if (

                    $request->registration_fee_deadline >

                    $request->registration_deadline

                ) {

                    return back()

                        ->withErrors([

                            'registration_fee_deadline' => 'Registration Fee Deadline cannot be later than the Registration Deadline.',

                        ])

                        ->withInput();

                }

                /*

                |--------------------------------------------------------------------------

                | Fee Deadline Cannot Be Later Than Event Date

                |--------------------------------------------------------------------------

                */

                if (

                    $request->registration_fee_deadline >

                    $request->event_date

                ) {

                    return back()

                        ->withErrors([

                            'registration_fee_deadline' => 'Registration Fee Deadline cannot be later than the Event Date.',

                        ])

                        ->withInput();

                }

            } else {

                $validated['event_fee'] = null;

                $validated['registration_fee_deadline'] = null;

            }

        }

        /*

        |--------------------------------------------------------------------------

        | Update Event

        |--------------------------------------------------------------------------

        */

        $event->title =

            $validated['title'];

        $event->description =

            $validated['description'];

        $event->venue =

            $validated['venue'];

        $event->event_date =

            $validated['event_date'];

        $event->event_time =

            $validated['event_time'];

        $event->registration_required =

            $registrationRequired;

        $event->max_participants =

            $validated['max_participants'] ?? null;

        $event->event_fee =

            $validated['event_fee'] ?? null;

        $event->registration_deadline =

            $validated['registration_deadline'] ?? null;

        $event->registration_fee_deadline =

            $validated['registration_fee_deadline'] ?? null;

        /*

        |--------------------------------------------------------------------------

        | Upload Poster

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

        $event->updateRegistrationStatus();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Updated event: '.$event->title
        );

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

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Archived event: '.$event->title
        );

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

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Restored event: '.$event->title
        );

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

        $eventTitle =
            $event->title;

        if ($event->poster) {

            Storage::disk(

                config('filesystems.default')

            )->delete(

                $event->poster

            );

        }

        $event->forceDelete();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Permanently deleted event: '.$eventTitle
        );

        return back()->with(

            'success',

            'Event permanently deleted.'

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Participants Data

    |--------------------------------------------------------------------------

    |

    | Participant information displayed in the Event Participants list.

    |

    | Columns:

    |

    | Student No.

    | Name

    | Year Level

    | Section

    | Registration Status

    | Attendance Status

    | Check-in Time

    |

    */

    /*
|--------------------------------------------------------------------------
| Event Evaluation Results
|--------------------------------------------------------------------------
*/

    public function evaluations(Event $event)
    {
        $this->authorizeEventManagement();

        /*
        |--------------------------------------------------------------------------
        | Finished Events Only
        |--------------------------------------------------------------------------
        */

        $event->updateEventStatus();

        $event->refresh();

        if ($event->event_status !== 'finished') {

            return redirect()
                ->route('admin.events.index')
                ->with(
                    'error',
                    'Evaluation results are only available for finished events.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Evaluations
        |--------------------------------------------------------------------------
        */

        $evaluations = $event->evaluations()
            ->with([
                'user.memberProfile',
            ])
            ->latest('submitted_at')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Attendance Statistics
        |--------------------------------------------------------------------------
        */

        $totalAttendees = $event->attendances()
            ->distinct()
            ->count('user_id');

        $totalEvaluations =
            $evaluations->count();

        /*
        |--------------------------------------------------------------------------
        | Response Rate
        |--------------------------------------------------------------------------
        */

        $responseRate =
            $totalAttendees > 0
                ? round(
                    (
                        $totalEvaluations
                        / $totalAttendees
                    ) * 100,
                    1
                )
                : 0;

        /*
        |--------------------------------------------------------------------------
        | Average Ratings
        |--------------------------------------------------------------------------
        */

        $averages = [

            'overall' => $totalEvaluations > 0
                    ? round(
                        (float) $evaluations->avg(
                            'overall_rating'
                        ),
                        2
                    )
                    : 0,

            'relevance' => $totalEvaluations > 0
                    ? round(
                        (float) $evaluations->avg(
                            'relevance_rating'
                        ),
                        2
                    )
                    : 0,

            'organization' => $totalEvaluations > 0
                    ? round(
                        (float) $evaluations->avg(
                            'organization_rating'
                        ),
                        2
                    )
                    : 0,

            'speaker' => $totalEvaluations > 0
                    ? round(
                        (float) $evaluations->avg(
                            'speaker_rating'
                        ),
                        2
                    )
                    : 0,

        ];

        /*
        |--------------------------------------------------------------------------
        | Rating Distribution
        |--------------------------------------------------------------------------
        */

        $ratingDistribution = [];

        foreach (
            [
                'overall_rating',
                'relevance_rating',
                'organization_rating',
                'speaker_rating',
            ] as $field
        ) {

            $ratingDistribution[$field] = [
                5 => $evaluations
                    ->where($field, 5)
                    ->count(),

                4 => $evaluations
                    ->where($field, 4)
                    ->count(),

                3 => $evaluations
                    ->where($field, 3)
                    ->count(),

                2 => $evaluations
                    ->where($field, 2)
                    ->count(),

                1 => $evaluations
                    ->where($field, 1)
                    ->count(),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.events.evaluations',
            compact(
                'event',
                'evaluations',
                'totalAttendees',
                'totalEvaluations',
                'responseRate',
                'averages',
                'ratingDistribution'
            )
        );
    }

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

            | For paid events:

            |

            | Approved payment = Registered

            | No approved payment = Pre-registered

            |

            */

            $approvedPayments = MembershipPayment::query()

                ->where(

                    'event_id',

                    $event->id

                )

                ->where(

                    'payment_status',

                    'approved'

                )

                ->pluck('user_id')

                ->flip();

            $participants = $event->registrations

                ->filter(function ($registration) {

                    return

                        $registration->status !== 'cancelled'

                        && $registration->user !== null

                        && $registration->user->memberProfile !== null;

                })

                ->map(function ($registration) use (

                    $event,

                    $attendanceMap,

                    $approvedPayments

                ) {

                    $memberProfile =

                        $registration

                            ->user

                            ->memberProfile;

                    /*

                    |--------------------------------------------------------------------------

                    | Registration Status

                    |--------------------------------------------------------------------------

                    */

                    $registrationStatus =

                        'Registered';

                    /*

                    |--------------------------------------------------------------------------

                    | Paid Pre-Registration

                    |--------------------------------------------------------------------------

                    */

                    if (

                        $event->event_fee !== null

                        && (float) $event->event_fee > 0

                        && ! $approvedPayments->has(

                            $registration->user_id

                        )

                    ) {

                        $registrationStatus =

                            'Pre-registered';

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

                        $attendanceStatus =

                            'Present';

                    } elseif (

                        $event->event_status ===

                        'finished'

                    ) {

                        $attendanceStatus =

                            'Absent';

                    } else {

                        $attendanceStatus =

                            '-';

                    }

                    return [

                        'student_number' => $memberProfile

                            ->student_number,

                        'name' => $memberProfile

                            ->fullName(),

                        'year_level' => $memberProfile

                            ->year_level,

                        'section' => $memberProfile

                            ->section,

                        'registration_status' => $registrationStatus,

                        'attendance_status' => $attendanceStatus,

                        'check_in_time' => $attendance &&

                            $attendance->time_in

                                ? $attendance->time_in

                                    ->format('h:i A')

                                : '-',

                        /*

                        |--------------------------------------------------------------------------

                        | Internal Sorting Date

                        |--------------------------------------------------------------------------

                        |

                        | Not displayed in the participant table.

                        |

                        */

                        'sort_date' => $registration

                            ->created_at

                            ->format(

                                'Y-m-d H:i:s'

                            ),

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

                        $attendance

                            ->user

                            ->memberProfile;

                    return [

                        'student_number' => $memberProfile

                            ->student_number,

                        'name' => $memberProfile

                            ->fullName(),

                        'year_level' => $memberProfile

                            ->year_level,

                        'section' => $memberProfile

                            ->section,

                        /*

                        |--------------------------------------------------------------------------

                        | No pre-registration

                        |--------------------------------------------------------------------------

                        |

                        | The participant is registered through

                        | attendance.

                        |

                        */

                        'registration_status' => 'Registered',

                        'attendance_status' => 'Present',

                        'check_in_time' => $attendance->time_in

                                ? $attendance->time_in

                                    ->format('h:i A')

                                : '-',

                        /*

                        |--------------------------------------------------------------------------

                        | Internal Sorting Date

                        |--------------------------------------------------------------------------

                        */

                        'sort_date' => $attendance

                            ->created_at

                            ->format(

                                'Y-m-d H:i:s'

                            ),

                    ];

                })

                ->values();

        }

        return response()->json([

            'event' => [

                'title' => $event->title,

                'event_date' => $event->event_date,

                'registration_deadline' => $event->registration_deadline,

                'event_fee' => $event->event_fee,

                'registration_fee_deadline' => $event->registration_fee_deadline,

            ],

            'participants' => $participants,

        ]);

    }

    /*

    |--------------------------------------------------------------------------

    | Event Participant / Attendance Report

    |--------------------------------------------------------------------------

    */

    public function report(

        Request $request,

        Event $event

    ) {

        $this->authorizeEventManagement();

        /*

        |--------------------------------------------------------------------------

        | Report Type

        |--------------------------------------------------------------------------

        */

        $type =

            $request->input('type');

        /*

        |--------------------------------------------------------------------------

        | Applied Filters

        |--------------------------------------------------------------------------

        |

        | These must come from the filters AFTER

        | the user clicks Apply Filters.

        |

        */

        $yearLevel =

            $request->input('year_level');

        $section =

            $request->input('section');

        $registrationStatus =

            $request->input(

                'registration_status'

            );

        $attendanceStatus =

            $request->input(

                'attendance_status'

            );

        $search = trim(

            strtolower(

                $request->input(

                    'search',

                    ''

                )

            )

        );

        $sort =

            $request->input(

                'sort',

                'newest'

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

        $participants =

            collect();

        /*

        |--------------------------------------------------------------------------

        | PRE-REGISTRATION EVENT

        |--------------------------------------------------------------------------

        */

        if ($event->registration_required) {

            $attendanceMap =

                $event->attendances

                    ->keyBy('user_id');

            /*

            |--------------------------------------------------------------------------

            | Approved Payments

            |--------------------------------------------------------------------------

            */

            $approvedPayments =

                MembershipPayment::query()

                    ->where(

                        'event_id',

                        $event->id

                    )

                    ->where(

                        'payment_status',

                        'approved'

                    )

                    ->pluck('user_id')

                    ->flip();

            $participants =

                $event->registrations

                    /*

                    |--------------------------------------------------------------------------

                    | Remove Cancelled Registrations

                    |--------------------------------------------------------------------------

                    */

                    ->filter(function (

                        $registration

                    ) {

                        return $registration->status !==

                            'cancelled';

                    })

                    ->map(function (

                        $registration

                    ) use (

                        $event,

                        $attendanceMap,

                        $approvedPayments

                    ) {

                        $memberProfile =

                            $registration

                                ->user

                                ->memberProfile;

                        /*

                        |--------------------------------------------------------------------------

                        | Registration Status

                        |--------------------------------------------------------------------------

                        */

                        $registrationStatus =

                            'Registered';

                        if (

                            $event->event_fee !== null

                            && (float) $event->event_fee > 0

                            && ! $approvedPayments->has(

                                $registration->user_id

                            )

                        ) {

                            $registrationStatus =

                                'Pre-registered';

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

                            $attendanceStatus =

                                'Present';

                        } elseif (

                            $event->event_status ===

                            'finished'

                        ) {

                            $attendanceStatus =

                                'Absent';

                        } else {

                            $attendanceStatus =

                                '-';

                        }

                        return [

                            'student_number' => $memberProfile

                                ->student_number,

                            'name' => $memberProfile

                                ->fullName(),

                            'year_level' => $memberProfile

                                ->year_level,

                            'section' => $memberProfile

                                ->section,

                            'registration_status' => $registrationStatus,

                            'attendance_status' => $attendanceStatus,

                            'check_in_time' => $attendance &&

                                $attendance->time_in

                                    ? $attendance->time_in

                                        ->format('h:i A')

                                    : '-',

                            /*

                            |--------------------------------------------------------------------------

                            | Internal Sorting Date

                            |--------------------------------------------------------------------------

                            */

                            'sort_date' => $registration

                                ->created_at

                                ->format(

                                    'Y-m-d H:i:s'

                                ),

                        ];

                    });

        } else {

            /*

            |--------------------------------------------------------------------------

            | NO PRE-REGISTRATION EVENT

            |--------------------------------------------------------------------------

            */

            $participants =

                $event->attendances

                    ->map(function (

                        $attendance

                    ) {

                        $memberProfile =

                            $attendance

                                ->user

                                ->memberProfile;

                        return [

                            'student_number' => $memberProfile

                                ->student_number,

                            'name' => $memberProfile

                                ->fullName(),

                            'year_level' => $memberProfile

                                ->year_level,

                            'section' => $memberProfile

                                ->section,

                            'registration_status' => 'Registered',

                            'attendance_status' => 'Present',

                            'check_in_time' => $attendance->time_in

                                    ? $attendance->time_in

                                        ->format('h:i A')

                                    : '-',

                            /*

                            |--------------------------------------------------------------------------

                            | Internal Sorting Date

                            |--------------------------------------------------------------------------

                            */

                            'sort_date' => $attendance

                                ->created_at

                                ->format(

                                    'Y-m-d H:i:s'

                                ),

                        ];

                    });

        }

        /*

        |--------------------------------------------------------------------------

        | YEAR LEVEL FILTER

        |--------------------------------------------------------------------------

        */

        if ($yearLevel) {

            $participants =

                $participants->filter(

                    function (

                        $participant

                    ) use (

                        $yearLevel

                    ) {

                        return

                            (string)

                            $participant[

                                'year_level'

                            ] ===

                            (string)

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

                    function (

                        $participant

                    ) use (

                        $section

                    ) {

                        return

                            (string)

                            $participant[

                                'section'

                            ] ===

                            (string)

                            $section;

                    }

                );

        }

        /*

        |--------------------------------------------------------------------------

        | REGISTRATION STATUS FILTER

        |--------------------------------------------------------------------------

        */

        if ($registrationStatus) {

            $normalizedRegistrationStatus =

                strtolower(

                    $registrationStatus

                );

            $participants =

                $participants->filter(

                    function (

                        $participant

                    ) use (

                        $normalizedRegistrationStatus

                    ) {

                        return strtolower(

                            $participant[

                                'registration_status'

                            ]

                        ) ===

                        str_replace(

                            '-',

                            ' ',

                            $normalizedRegistrationStatus

                        );

                    }

                );

        }

        /*

        |--------------------------------------------------------------------------

        | ATTENDANCE STATUS FILTER

        |--------------------------------------------------------------------------

        */

        if ($attendanceStatus) {

            $normalizedAttendanceStatus =

                strtolower(

                    $attendanceStatus

                );

            $participants =

                $participants->filter(

                    function (

                        $participant

                    ) use (

                        $normalizedAttendanceStatus

                    ) {

                        return strtolower(

                            $participant[

                                'attendance_status'

                            ]

                        ) ===

                        $normalizedAttendanceStatus;

                    }

                );

        }

        /*

        |--------------------------------------------------------------------------

        | SEARCH FILTER

        |--------------------------------------------------------------------------

        |

        | Search:

        |

        | - Name

        | - Student Number

        |

        */

        if ($search !== '') {

            $participants =

                $participants->filter(

                    function (

                        $participant

                    ) use (

                        $search

                    ) {

                        $name =

                            strtolower(

                                $participant[

                                    'name'

                                ] ?? ''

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

                            )

                            ||

                            str_contains(

                                $studentNumber,

                                $search

                            );

                    }

                );

        }

        /*

        |--------------------------------------------------------------------------

        | SORT

        |--------------------------------------------------------------------------

        |

        | newest:

        | Newest to Oldest

        |

        | oldest:

        | Oldest to Newest

        |

        */

        $participants =

            $participants

                ->sort(

                    function (

                        $a,

                        $b

                    ) use (

                        $sort

                    ) {

                        $dateA =

                            $a['sort_date'] ??

                            '';

                        $dateB =

                            $b['sort_date'] ??

                            '';

                        if (

                            $sort ===

                            'oldest'

                        ) {

                            return

                                strcmp(

                                    $dateA,

                                    $dateB

                                );

                        }

                        return

                            strcmp(

                                $dateB,

                                $dateA

                            );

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

        $event =

            Event::findOrFail($id);

        $event->update([

            'registration_status' => 'open',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Opened event registration: '.$event->title
        );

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

        $event =

            Event::findOrFail($id);

        $event->update([

            'registration_status' => 'closed',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Closed event registration: '.$event->title
        );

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

        $user =

            auth()->user();

        /*

        |--------------------------------------------------------------------------

        | Admin

        |--------------------------------------------------------------------------

        */

        if ($user->role === 'admin') {

            return;

        }

        /*

        |--------------------------------------------------------------------------

        | President / VP Internal

        |--------------------------------------------------------------------------

        */

        if (

            $user->role === 'officer'

            &&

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

\|--------------------------------------------------------------------------

\| Authorization: Archive Management

\|--------------------------------------------------------------------------

|

\| Admin, President and VP Internal.

|

*/

    private function authorizeArchiveManagement(): void
    {

        $user =

            auth()->user();

        /*

        |--------------------------------------------------------------------------

        | Admin

        |--------------------------------------------------------------------------

        */

        if ($user->role === 'admin') {

            return;

        }

        /*

        |--------------------------------------------------------------------------

        | President / VP Internal

        |--------------------------------------------------------------------------

        */

        if (

            $user->role === 'officer'

            &&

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

    | Authorization: Permanent Deletion

    |--------------------------------------------------------------------------

    |

    | Admin only.

    |

    */

    private function authorizePermanentDeletion(): void
    {

        if (

            auth()->user()->role !==

            'admin'

        ) {

            abort(403);

        }

    }
}
