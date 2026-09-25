<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\MemberProfile;
use App\Models\MembershipPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function scanQrAttendance(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'qr_token' => 'required|string',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Find Member By QR Token
        |--------------------------------------------------------------------------
        */

        $member = MemberProfile::where(
            'qr_token',
            $request->qr_token
        )->first();

        if (! $member) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid QR.',
            ], 404);
        }

        $user = $member->user;

        /*
        |--------------------------------------------------------------------------
        | Check Member Account Status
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
        | Update Event Status
        |--------------------------------------------------------------------------
        */

        $event->updateEventStatus();

        /*
        |--------------------------------------------------------------------------
        | Check Event Schedule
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
        )
            ->where(
                'user_id',
                $userId
            )
            ->first();

        if ($existingAttendance) {

            return response()->json([
                'success' => false,
                'message' => 'QR already scanned.',
            ], 409);
        }

        /*
        |--------------------------------------------------------------------------
        | Event Registration
        |--------------------------------------------------------------------------
        |
        | If pre-registration is required, the member must have an
        | active registered record before attendance can be recorded.
        |
        */

        $registration = null;

        if ($event->registration_required) {

            $registration = EventRegistration::where(
                'event_id',
                $request->event_id
            )
                ->where(
                    'user_id',
                    $userId
                )
                ->where(
                    'status',
                    'registered'
                )
                ->first();

            if (! $registration) {

                return response()->json([
                    'success' => false,
                    'message' => 'You are not registered for this event.',
                ], 400);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Event Payment Verification
        |--------------------------------------------------------------------------
        |
        | Paid events require an approved event payment before attendance
        | can be recorded.
        |
        | Free events do not require a payment record.
        |
        */

        if (
            ! is_null($event->event_fee) &&
            (float) $event->event_fee > 0
        ) {

            $approvedPayment = MembershipPayment::where(
                'user_id',
                $userId
            )
                ->where(
                    'event_id',
                    $event->id
                )
                ->where(
                    'fee_type',
                    'event'
                )
                ->where(
                    'payment_status',
                    'approved'
                )
                ->exists();

            if (! $approvedPayment) {

                return response()->json([
                    'success' => false,
                    'message' => 'Event payment has not been approved. Attendance cannot be recorded.',
                ], 403);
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

            /*
            |--------------------------------------------------------------------------
            | Mark Registration As Attended
            |--------------------------------------------------------------------------
            */

            if ($registration) {

                $registration->update([
                    'status' => 'attended',
                ]);
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Success Response
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'message' => 'Attendance recorded successfully.',
        ]);
    }
}
