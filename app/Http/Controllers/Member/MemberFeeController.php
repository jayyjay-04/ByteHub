<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Fee;
use App\Models\MembershipPayment;
use App\Models\PaymentQr;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MemberFeeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Payment Center
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $payments = MembershipPayment::where('user_id', Auth::id())
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Normal Fees
        |--------------------------------------------------------------------------
        */

        $fees = Fee::where('status', 'open')
            ->orderBy('due_date')
            ->get()
            ->filter(function ($fee) {
                return $fee->isOpen();
            })
            ->map(function ($fee) use ($payments) {

                $fee->payment = $payments
                    ->where('fee_id', $fee->id)
                    ->first();

                return $fee;

            });

        /*
        |--------------------------------------------------------------------------
        | Event Fees
        |--------------------------------------------------------------------------
        */

        $events = Event::whereNotNull('event_fee')
            ->where('event_fee', '>', 0)
            ->where('event_status', '!=', 'finished')
            ->where(function ($query) {

                $query->where('registration_required', false)

                    ->orWhere(function ($query) {

                        $query->where('registration_required', true)

                            ->whereHas('registrations', function ($registration) {

                                $registration->where('user_id', Auth::id())
                                    ->where('status', 'registered');

                            });

                    });

            })
            ->get()

            ->map(function ($event) use ($payments) {

                return (object) [

                    'id' => 'event_'.$event->id,

                    'event_id' => $event->id,

                    'title' => $event->title,

                    'description' => $event->description,

                    'fee_type' => 'event',

                    'amount' => $event->event_fee,

                    'due_date' => Carbon::parse($event->registration_fee_deadline),

                    'payment' => $payments
                        ->where('event_id', $event->id)
                        ->first(),

                ];

            });

        $dueFees = $fees->concat($events);

        $paymentHistory = MembershipPayment::with([
            'fee',
            'event',
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $paymentQr = PaymentQr::first();

        return view('member.fees.index', compact(
            'dueFees',
            'paymentHistory',
            'paymentQr'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Due Payments
    |--------------------------------------------------------------------------
    */

    public function duePayments(Request $request)
    {
        $payments = MembershipPayment::where('user_id', Auth::id())
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Normal Fees
        |--------------------------------------------------------------------------
        */

        $fees = Fee::where('status', 'open')
            ->when($request->search, function ($query) use ($request) {

                $query->where('title', 'like', '%'.$request->search.'%');

            })
            ->when($request->type && $request->type !== 'all', function ($query) use ($request) {

                $query->where('fee_type', $request->type);

            })
            ->orderBy('due_date')
            ->get()
            ->filter(function ($fee) {
                return $fee->isOpen();
            })
            ->map(function ($fee) use ($payments) {

                $fee->payment = $payments
                    ->where('fee_id', $fee->id)
                    ->first();

                return $fee;

            });

        /*
        |--------------------------------------------------------------------------
        | Event Fees
        |--------------------------------------------------------------------------
        */

        $events = Event::whereNotNull('event_fee')
            ->where('event_fee', '>', 0)
            ->where('event_status', '!=', 'finished')
            ->where(function ($query) {

                $query->where('registration_required', false)

                    ->orWhere(function ($query) {

                        $query->where('registration_required', true)

                            ->whereHas('registrations', function ($registration) {

                                $registration->where('user_id', Auth::id())
                                    ->where('status', 'registered');

                            });

                    });

            })
            ->get()

            ->map(function ($event) use ($payments) {

                return (object) [

                    'id' => 'event_'.$event->id,

                    'event_id' => $event->id,

                    'title' => $event->title,

                    'description' => $event->description,

                    'fee_type' => 'event',

                    'amount' => $event->event_fee,

                    'due_date' => Carbon::parse(
                        $event->event_date
                    ),

                    'payment' => $payments
                        ->where('event_id', $event->id)
                        ->first(),

                ];

            });

        $dueFees = $fees->concat($events);

        if ($request->type && $request->type !== 'all') {

            $dueFees = $dueFees->filter(function ($fee) use ($request) {

                return $fee->fee_type === $request->type;

            });

        }

        if ($request->status && $request->status !== 'all') {

            $dueFees = $dueFees->filter(function ($fee) use ($request) {

                if (! $fee->payment) {

                    return false;

                }

                return $fee->payment->payment_status === $request->status;

            });

        }

        return view(
            'member.fees.due-payments',
            compact('dueFees')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Payment History
    |--------------------------------------------------------------------------
    */

    public function history(Request $request)
    {
        $paymentHistory = MembershipPayment::with([
            'fee',
            'event',
        ])
            ->where('user_id', Auth::id())

            ->when($request->status && $request->status !== 'all', function ($query) use ($request) {

                $query->where('payment_status', $request->status);

            })

            ->when($request->search, function ($query) use ($request) {

                $query->where(
                    'payment_title',
                    'like',
                    '%'.$request->search.'%'
                );

            })

            ->latest()

            ->get();

        return view(
            'member.fees.history',
            compact('paymentHistory')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Submit Payment
    |--------------------------------------------------------------------------
    */

    public function submit(Request $request, $fee)
    {
        $request->validate([

            'proof_of_payment' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent Multiple Pending Replacement Payments
        |--------------------------------------------------------------------------
        */

        $query = MembershipPayment::where(
            'user_id',
            Auth::id()
        );

        if (str_starts_with($fee, 'event_')) {

            $query->where(
                'event_id',
                str_replace('event_', '', $fee)
            );

        } else {

            $query->where(
                'fee_id',
                $fee
            );

        }

        if ($query->where(
            'payment_status',
            'pending'
        )->exists()) {

            return back()->withErrors([
                'payment' => 'You already have a pending payment for this transaction.',
            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Event Payment
        |--------------------------------------------------------------------------
        */

        if (str_starts_with($fee, 'event_')) {

            $eventId = str_replace(
                'event_',
                '',
                $fee
            );

            $event = Event::findOrFail($eventId);

            $proof = Storage::disk(config('filesystems.default'))->putFile(
                'payment-proofs',
                $request->file('proof_of_payment')
            );

            $payment = MembershipPayment::where(
                'user_id',
                Auth::id()
            )
                ->where('event_id', $event->id)
                ->where('payment_status', 'rejected')
                ->latest()
                ->first();

            if ($payment) {

                $payment->update([

                    'proof_of_payment' => $proof,

                    'payment_status' => 'pending',

                    'remarks' => $request->remarks,

                ]);

            } else {

                MembershipPayment::create([

                    'user_id' => Auth::id(),

                    'event_id' => $event->id,

                    'fee_type' => 'event',

                    'payment_title' => $event->title,

                    'amount' => $event->event_fee,

                    'proof_of_payment' => $proof,

                    'payment_status' => 'pending',

                    'remarks' => $request->remarks,

                ]);

            }

            NotificationService::notifyAdmins(

                'New Event Payment',

                auth()->user()->memberProfile->fullName().
                ' submitted payment for "'.
                $event->title.
                '".',

                'payment',

                route('admin.fees.index')

            );

        } else {

            /*
            |--------------------------------------------------------------------------
            | Normal Fee Payment
            |--------------------------------------------------------------------------
            */

            $fee = Fee::findOrFail($fee);

            if (! $fee->isOpen()) {

                return back()->withErrors([
                    'payment' => 'This fee is already closed and can no longer accept payments.',
                ]);

            }

            $proof = Storage::disk(config('filesystems.default'))->putFile(
                'payment-proofs',
                $request->file('proof_of_payment')
            );

            $payment = MembershipPayment::where(
                'user_id',
                Auth::id()
            )
                ->where('fee_id', $fee->id)
                ->where('payment_status', 'rejected')
                ->latest()
                ->first();

            if ($payment) {

                $payment->update([

                    'proof_of_payment' => $proof,

                    'payment_status' => 'pending',

                    'remarks' => $request->remarks,

                ]);

            } else {

                MembershipPayment::create([

                    'user_id' => Auth::id(),

                    'fee_id' => $fee->id,

                    'fee_type' => $fee->fee_type,

                    'payment_title' => $fee->title,

                    'amount' => $fee->amount,

                    'proof_of_payment' => $proof,

                    'payment_status' => 'pending',

                    'remarks' => $request->remarks,

                ]);

            }

            $type = ucfirst($fee->fee_type);

            NotificationService::notifyAdmins(

                "New {$type} Payment",

                auth()->user()->memberProfile->fullName().
                ' submitted payment for "'.
                $fee->title.
                '".',

                'payment',

                route('admin.fees.index')

            );

        }

        return redirect()

            ->route('member.fees.index')

            ->with(
                'success',
                'Payment submitted successfully.'
            );
    }
}
