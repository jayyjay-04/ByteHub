<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class MemberEventController extends Controller
{
    public function index(Request $request)
    {
        Event::all()->each(function ($event) {

            $event->updateEventStatus();

            $event->updateRegistrationStatus();

        });

        $query = Event::with([
            'registrations' => function ($query) {

                $query->where('user_id', auth()->id());

            },
        ]);

        if ($request->filled('search')) {

            $query->where(function ($q) use ($request) {

                $q->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('venue', 'like', '%'.$request->search.'%');

            });

        }

        if ($request->filled('status')) {

            $query->where(

                'event_status',

                $request->status

            );

        }

        $events = $query

            ->latest()

            ->paginate(6)

            ->withQueryString();

        $memberProfile = auth()->user()->memberProfile;

        return view(

            'member.events.index',

            compact(

                'events',

                'memberProfile'

            )

        );
    }
}
