<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Meeting;
use App\Services\AuditTrailService;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Meetings Dashboard
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->authorizeMeetingViewing();

        /*
        |--------------------------------------------------------------------------
        | Meetings
        |--------------------------------------------------------------------------
        */

        $meetings = Meeting::query()

            ->when(
                $request->status &&
                $request->status !== 'all',
                function ($query) use ($request) {

                    $query->where(
                        'meeting_status',
                        $request->status
                    );
                }
            )

            ->when(
                $request->search,
                function ($query) use ($request) {

                    $query->where(
                        'title',
                        'like',
                        '%'.$request->search.'%'
                    );
                }
            )

            ->latest()

            ->get();

        foreach ($meetings as $meeting) {

            $meeting->updateMeetingStatus();
        }

        /*
        |--------------------------------------------------------------------------
        | Announcements
        |--------------------------------------------------------------------------
        */

        $announcements = Announcement::with([
            'creator.memberProfile',
        ])

            ->orderByDesc('pinned')

            ->latest()

            ->get();

        /*
        |--------------------------------------------------------------------------
        | Meetings & Announcements View
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.meetings.index',
            compact(
                'meetings',
                'announcements'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Meeting
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->authorizeMeetingManagement();

        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'description' => 'required|string',

            'meeting_link' => 'required|url',

            'meeting_date' => 'required|date',

            'start_time' => 'required|date_format:H:i',

            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prepare Meeting Time
        |--------------------------------------------------------------------------
        */

        $validated['meeting_time'] =
            $validated['start_time'];

        unset(
            $validated['start_time']
        );

        /*
        |--------------------------------------------------------------------------
        | Creator
        |--------------------------------------------------------------------------
        */

        $validated['created_by'] =
            auth()->id();

        /*
        |--------------------------------------------------------------------------
        | Default Status
        |--------------------------------------------------------------------------
        */

        $validated['meeting_status'] =
            'upcoming';

        /*
        |--------------------------------------------------------------------------
        | Create Meeting
        |--------------------------------------------------------------------------
        */

        $meeting = Meeting::create(
            $validated
        );

        $meeting->updateMeetingStatus();

        /*
        |--------------------------------------------------------------------------
        | Create Associated Announcement
        |--------------------------------------------------------------------------
        */

        Announcement::create([

            'meeting_id' => $meeting->id,

            'title' => $meeting->title,

            'body' => $meeting->description,

            'category' => 'meeting',

            'created_by' => auth()->id(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Created meeting: '.$meeting->title
        );

        return redirect()
            ->route(
                'admin.meetings.index'
            )
            ->with(
                'success',
                'Meeting created successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Meeting
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Meeting $meeting
    ) {
        $this->authorizeMeetingManagement();

        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'description' => 'required|string',

            'meeting_link' => 'required|url',

            'meeting_date' => 'required|date',

            'start_time' => 'required|date_format:H:i',

            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prepare Meeting Time
        |--------------------------------------------------------------------------
        */

        $validated['meeting_time'] =
            $validated['start_time'];

        unset(
            $validated['start_time']
        );

        /*
        |--------------------------------------------------------------------------
        | Update Meeting
        |--------------------------------------------------------------------------
        */

        $meeting->update(
            $validated
        );

        $meeting->updateMeetingStatus();

        /*
        |--------------------------------------------------------------------------
        | Update Associated Announcement
        |--------------------------------------------------------------------------
        */

        if ($meeting->announcement) {

            $meeting->announcement->update([

                'title' => $meeting->title,

                'body' => $meeting->description,

                'category' => 'meeting',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Updated meeting: '.$meeting->title
        );

        return redirect()
            ->route(
                'admin.meetings.index'
            )
            ->with(
                'success',
                'Meeting updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Meeting
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Meeting $meeting
    ) {
        $this->authorizeMeetingManagement();

        /*
        |--------------------------------------------------------------------------
        | Save Title Before Deletion
        |--------------------------------------------------------------------------
        */

        $meetingTitle =
            $meeting->title;

        /*
        |--------------------------------------------------------------------------
        | Delete Associated Announcement
        |--------------------------------------------------------------------------
        */

        if ($meeting->announcement) {

            $meeting
                ->announcement
                ->delete();
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Meeting
        |--------------------------------------------------------------------------
        */

        $meeting->delete();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Deleted meeting: '.$meetingTitle
        );

        return redirect()
            ->route(
                'admin.meetings.index'
            )
            ->with(
                'success',
                'Meeting deleted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Meeting Viewing
    |--------------------------------------------------------------------------
    |
    | Admin, President, Secretary and PRO.
    |
    */

    private function authorizeMeetingViewing(): void
    {
        $user =
            auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'admin'
        ) {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | President / Secretary / PRO
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'officer' &&
            in_array(
                $user->officer_position,
                [
                    'president',
                    'secretary',
                    'pro',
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
    | Authorization: Meeting Management
    |--------------------------------------------------------------------------
    |
    | Admin, President and Secretary.
    |
    */

    private function authorizeMeetingManagement(): void
    {
        $user =
            auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'admin'
        ) {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | President / Secretary
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'officer' &&
            in_array(
                $user->officer_position,
                [
                    'president',
                    'secretary',
                ],
                true
            )
        ) {

            return;
        }

        abort(403);
    }
}
