<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Meeting;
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
        $meetings = Meeting::query()

            ->when($request->status && $request->status !== 'all', function ($query) use ($request) {

                $query->where('meeting_status', $request->status);

            })

            ->when($request->search, function ($query) use ($request) {

                $query->where('title', 'like', '%'.$request->search.'%');

            })

            ->latest()

            ->get();

        foreach ($meetings as $meeting) {

            $meeting->updateMeetingStatus();

        }

        return view(
            'admin.meetings.index',
            compact('meetings')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Meeting
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'description' => 'nullable|string',

            'meeting_link' => 'required|url',

        ]);

        $validated['created_by'] = auth()->id();

        $validated['meeting_status'] = 'upcoming';

        $validated['meeting_date'] = now()->toDateString();

        $validated['meeting_time'] = now()->format('H:i:s');

        $meeting = Meeting::create($validated);

        Announcement::create([

            'meeting_id' => $meeting->id,

            'title' => $meeting->title,

            'body' => $meeting->description.

    "\n\nMeeting Link: ".

    $meeting->meeting_link,

            'category' => 'meeting',

            'meeting_id' => $meeting->id,

            'created_by' => auth()->id(),

        ]);

        return redirect()
            ->route('admin.meetings.index')
            ->with('success', 'Meeting created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Update Meeting
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Meeting $meeting)
    {
        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'description' => 'nullable|string',

            'meeting_link' => 'required|url',

        ]);

        $meeting->update($validated);

        if ($meeting->announcement) {

            $meeting->announcement->update([

                'title' => $meeting->title,

                'body' => $meeting->description.

                    "\n\nMeeting Link: ".

                    $meeting->meeting_link,

                'category' => 'meeting',

            ]);

        }

        return redirect()
            ->route('admin.meetings.index')
            ->with('success', 'Meeting updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Meeting
    |--------------------------------------------------------------------------
    */

    public function destroy(Meeting $meeting)
    {

        if ($meeting->announcement) {

            $meeting->announcement->delete();

        }

        $meeting->delete();

        return redirect()

            ->route('admin.meetings.index')

            ->with(

                'success',

                'Meeting deleted successfully.'

            );
    }
}
