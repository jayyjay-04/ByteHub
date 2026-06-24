<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Mark Event Attendance
    |--------------------------------------------------------------------------
    */

    public function markAttendance(Request $request)
    {
        $request->validate([
            'event_id'          => 'required|exists:events,id',
            'user_id'           => 'required|exists:users,id',
            'attendance_status' => 'required|in:present,late,absent'
        ]);

        // Check valid registration
        $registration = EventRegistration::where(
            'event_id',
            $request->event_id
        )->where(
            'user_id',
            $request->user_id
        )->where(
            'status',
            'registered'
        )->first();

        if (!$registration) {
            return back()->with(
                'error',
                'User is not eligible for attendance.'
            );
        }

        // Prevent duplicate attendance
        $existingAttendance = Attendance::where(
            'event_id',
            $request->event_id
        )->where(
            'user_id',
            $request->user_id
        )->first();

        if ($existingAttendance) {
            return back()->with(
                'error',
                'Attendance already marked.'
            );
        }

        DB::transaction(function () use ($request, $registration) {

            Attendance::create([
                'event_id'          => $request->event_id,
                'user_id'           => $request->user_id,
                'attendance_status' => $request->attendance_status,
                'time_in'           => now()
            ]);

            // Update registration after attendance
            $registration->update([
                'status' => 'attended'
            ]);
        });

        return back()->with(
            'success',
            'Attendance recorded.'
        );
    }
}