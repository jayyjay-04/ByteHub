<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function markAttendance(
        Request $request
    )
    {
        $request->validate([

            'event_id' => 'required',

            'user_id' => 'required',

            'attendance_status' => 'required|in:present,late,absent'

        ]);

        /*
        |--------------------------------------------------------------------------
        | Check Registration
        |--------------------------------------------------------------------------
        */

        $registration = EventRegistration::where(
            'event_id',
            $request->event_id
        )->where(
            'user_id',
            $request->user_id
        )->first();

        if (!$registration) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'User is not registered.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Attendance
        |--------------------------------------------------------------------------
        */

        $existingAttendance = Attendance::where(
            'event_id',
            $request->event_id
        )->where(
            'user_id',
            $request->user_id
        )->first();

        if ($existingAttendance) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Attendance already marked.'
                );
        }

        Attendance::create([

            'event_id' => $request->event_id,

            'user_id' => $request->user_id,

            'attendance_status' => $request->attendance_status,

            'time_in' => now()

        ]);

        $registration->update([

            'status' => 'attended'

        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Attendance recorded.'
            );
    }
}