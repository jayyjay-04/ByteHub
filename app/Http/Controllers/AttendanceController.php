<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\MemberProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Scan QR Attendance
    |--------------------------------------------------------------------------
    */

    public function scanQrAttendance(Request $request)
    {
        $request->validate([

            'event_id' => 'required|exists:events,id',

            'qr_token' => 'required|string',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Find Member Using QR Token
        |--------------------------------------------------------------------------
        */

        $member = MemberProfile::where(

            'qr_token',

            $request->qr_token

        )->first();

        /*
        |--------------------------------------------------------------------------
        | Invalid QR
        |--------------------------------------------------------------------------
        */

        if (! $member) {

            return response()->json([

                'success' => false,

                'message' => 'Invalid QR.',

            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Get Member User
        |--------------------------------------------------------------------------
        */

        $user = $member->user;

        /*
        |--------------------------------------------------------------------------
        | Check Account Status
        |--------------------------------------------------------------------------
        */

        if (in_array($user->status, [
            'inactive',
            'suspended',
            'pending',
        ])) {

            $messages = [

                'inactive' => 'This member is inactive and cannot record attendance.',

                'suspended' => 'This member account is suspended and cannot record attendance.',

                'pending' => 'This member account is still pending approval and cannot record attendance.',

            ];

            return response()->json([

                'success' => false,

                'message' => $messages[$user->status],

            ], 403);
        }

        $userId = $user->id;

        /*
        |--------------------------------------------------------------------------
        | Find Event
        |--------------------------------------------------------------------------
        */

        $event = Event::findOrFail(

            $request->event_id

        );

        /*
        |--------------------------------------------------------------------------
        | Refresh Event Status
        |--------------------------------------------------------------------------
        */

        $event->updateEventStatus();

        /*
        |--------------------------------------------------------------------------
        | Attendance Only Allowed During Event
        |--------------------------------------------------------------------------
        */

        if ($event->event_status !== 'present') {

            return response()->json([

                'success' => false,

                'message' => 'Attendance is only available during the event schedule.',

            ], 403);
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

            $userId

        )->first();

        if ($existingAttendance) {

            return response()->json([

                'success' => false,

                'message' => 'QR already scanned.',

            ], 409);
        }

        $registration = null;

        /*
        |--------------------------------------------------------------------------
        | Check Registration If Required
        |--------------------------------------------------------------------------
        */

        if ($event->registration_required) {

            $registration = EventRegistration::where(

                'event_id',

                $request->event_id

            )->where(

                'user_id',

                $userId

            )->where(

                'status',

                'registered'

            )->first();

            /*
            |--------------------------------------------------------------------------
            | Invalid QR For This Event
            |--------------------------------------------------------------------------
            |
            | The QR belongs to a valid member, but the member is not
            | registered for this registration-required event.
            |
            */

            if (! $registration) {

                return response()->json([

                    'success' => false,

                    'message' => 'Invalid QR.',

                ], 400);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Record Attendance
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (

            $request,
            $userId,
            $registration

        ) {

            Attendance::create([

                'event_id' => $request->event_id,

                'user_id' => $userId,

                'recorded_by' => auth()->id(),

                'attendance_status' => 'present',

                'time_in' => now(),

            ]);

            if ($registration) {

                $registration->update([

                    'status' => 'attended',

                ]);
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'message' => 'Attendance recorded successfully.',

        ]);
    }
}
