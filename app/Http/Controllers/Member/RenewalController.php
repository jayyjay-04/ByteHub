<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Models\MembershipPayment;
use App\Models\PaymentQr;
use Illuminate\Http\Request;

class RenewalController extends Controller
{
    public function index()
    {
        $paymentQr = PaymentQr::first();

        $membershipFees = Fee::where('fee_type', 'membership')
            ->where('status', 'open')
            ->orderBy('amount')
            ->get();

        return view(
            'member.renew.index',
            compact(
                'paymentQr',
                'membershipFees'
            )
        );
    }

    public function store(Request $request)
    {
        if (
            MembershipPayment::where('user_id', auth()->id())
                ->where('fee_type', 'membership')
                ->where('payment_status', 'pending')
                ->exists()
        ) {

            return back()->with(
                'error',
                'You already have a pending membership renewal request.'
            );

        }

        $request->validate([

            'fee_id' => 'required|exists:fees,id',

            'payment_method' => 'required|in:online,cash',

            'proof_of_payment' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',

        ]);

        $fee = Fee::findOrFail($request->fee_id);

        $proofPath = $request->file('proof_of_payment')->store(
            'payment_proofs',
            'public-bucket'
        );

        MembershipPayment::where('user_id', auth()->id())
            ->where('fee_type', 'membership')
            ->whereIn('payment_status', ['pending', 'rejected'])
            ->delete();

        MembershipPayment::create([

            'user_id' => auth()->id(),

            'fee_id' => $fee->id,

            'fee_type' => 'membership',

            'payment_title' => $fee->title,

            'payment_method' => $request->payment_method,

            'amount' => $fee->amount,

            'proof_of_payment' => $proofPath,

            'payment_status' => 'pending',

        ]);

        return redirect()
            ->route('member.renew.pending')
            ->with(
                'success',
                'Your membership renewal has been submitted successfully. Please wait for approval.'
            );
    }

    public function pending()
    {
        $pendingPayment = MembershipPayment::where('user_id', auth()->id())
            ->where('fee_type', 'membership')
            ->where('payment_status', 'pending')
            ->latest()
            ->first();

        if (! $pendingPayment) {

            if (auth()->user()->status === 'active') {

                return redirect()->route('forums.index');

            }

            return redirect()->route('member.renew.index');

        }

        return view(
            'member.renew.pending',
            compact('pendingPayment')
        );
    }
}
