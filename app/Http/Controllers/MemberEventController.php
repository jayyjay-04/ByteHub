<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MemberEventController extends Controller
{
    public function index(Request $request)
    {
        Event::chunk(100, function ($events) {
            $events->each(function ($event) {
                $event->updateEventStatus();
                $event->updateRegistrationStatus();
            });
        });

        $query = Event::with([
            'registrations' => function ($q) {
                $q->where('user_id', auth()->id());
            },
        ]);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('venue', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('event_status', $request->status);
        } else {
            $query->where('event_status', 'upcoming');
        }

        $events = $query->latest()->get();

        $calendarEvents = Event::select('id', 'title', 'event_date', 'event_time', 'venue', 'poster')
            ->whereNotNull('event_date')
            ->orderBy('event_date')
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'date' => Carbon::parse($event->event_date)->format('Y-m-d'),
                    'time' => $event->event_time ? Carbon::parse($event->event_time)->format('g:i A') : null,
                    'venue' => $event->venue,
                    'poster' => $event->poster ? asset('storage/'.$event->poster) : null,
                ];
            });

        $memberProfile = auth()->user()->memberProfile;

        return view('member.events.index', compact(
            'events',
            'calendarEvents',
            'memberProfile'
        ));
    }
}
