<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\MemberProfile;
use App\Models\MembershipPayment;
use App\Models\PaymentQr;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class FeeManagementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Fee Management Dashboard
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $totalCollected = MembershipPayment::where(
            'payment_status',
            'approved'
        )->sum('amount');

        $pendingPayments = MembershipPayment::where(
            'payment_status',
            'pending'
        )->count();

        $verifiedPayments = MembershipPayment::where(
            'payment_status',
            'approved'
        )->count();

        $rejectedPayments = MembershipPayment::where(
            'payment_status',
            'rejected'
        )->count();

        $totalExpenses = Expense::sum('amount');

        $query = MembershipPayment::with(
            'user.memberProfile'
        );

        /*
        |--------------------------------------------------------------------------
        | Search Member Name
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->whereHas(
                'user.memberProfile',
                function ($q) use ($search) {

                    $q->where(
                        'first_name',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'last_name',
                        'like',
                        "%{$search}%"
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Payment Status
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'payment_status',
                $request->status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        switch ($request->sort) {

            case 'oldest':

                $query->oldest();
                break;

            case 'amount_desc':

                $query->orderBy(
                    'amount',
                    'desc'
                );
                break;

            case 'amount_asc':

                $query->orderBy(
                    'amount',
                    'asc'
                );
                break;

            default:

                $query->latest();
                break;
        }

        $payments = $query->get();

        $expenses = Expense::with(
            'creator'
        )->latest()->get();

        $paymentQr = PaymentQr::first();

        return view(
            'admin.fees.index',
            compact(
                'totalCollected',
                'pendingPayments',
                'verifiedPayments',
                'rejectedPayments',
                'totalExpenses',
                'payments',
                'expenses',
                'paymentQr'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | View Payment Details
    |--------------------------------------------------------------------------
    */

    public function show(MembershipPayment $payment)
    {
        $payment->load(
            'user.memberProfile'
        );

        return view(
            'admin.fees.show',
            compact('payment')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Approve Payment
    |--------------------------------------------------------------------------
    */

    public function approve(MembershipPayment $payment)
    {
        if ($payment->payment_status === 'approved') {

            return back()->with(
                'error',
                'Payment is already approved.'
            );
        }

        DB::transaction(function () use ($payment) {

            $payment->update([

                'payment_status' => 'approved',

                'approved_by' => auth()->id(),

                'approved_at' => now()

            ]);

            $payment->user->update([

                'status' => 'active'

            ]);

            $this->generateMembershipAssets(
                $payment
            );

        });

        return redirect()
            ->route('admin.fees.index')
            ->with(
                'success',
                'Payment approved successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Reject Payment
    |--------------------------------------------------------------------------
    */

    public function reject(MembershipPayment $payment)
    {
        if ($payment->payment_status === 'rejected') {

            return back()->with(
                'error',
                'Payment is already rejected.'
            );
        }

        $payment->update([

            'payment_status' => 'rejected',

            'approved_by' => auth()->id(),

            'approved_at' => now()

        ]);

        $payment->user->update([

            'status' => 'suspended'

        ]);

        return redirect()
            ->route('admin.fees.index')
            ->with(
                'success',
                'Payment rejected successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Payment
    |--------------------------------------------------------------------------
    */

    public function destroy(MembershipPayment $payment)
    {
        $payment->delete();

        return redirect()
            ->route('admin.fees.index')
            ->with(
                'success',
                'Payment record deleted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Payment
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        MembershipPayment $payment
    )
    {
        $request->validate([

            'amount' => 'required|numeric|min:0',

            'payment_status' => 'required|in:pending,approved,rejected',

            'remarks' => 'nullable|string|max:255'

        ]);

        $payment->update([

            'amount' => $request->amount,

            'payment_status' => $request->payment_status,

            'remarks' => $request->remarks

        ]);

        if ($request->payment_status === 'approved') {

            $payment->user->update([

                'status' => 'active'

            ]);

            $this->generateMembershipAssets(
                $payment
            );

        } elseif ($request->payment_status === 'pending') {

            $payment->user->update([

                'status' => 'pending'

            ]);

        } elseif ($request->payment_status === 'rejected') {

            $payment->user->update([

                'status' => 'suspended'

            ]);
        }

        return redirect()
            ->route('admin.fees.index')
            ->with(
                'success',
                'Payment updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Membership Assets
    |--------------------------------------------------------------------------
    */

    private function generateMembershipAssets(
        MembershipPayment $payment
    )
    {
        $memberProfile = $payment
            ->user
            ->memberProfile;

        if (!$memberProfile) {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Generation
        |--------------------------------------------------------------------------
        */

        if ($memberProfile->membership_id) {

            return;
        }

        $lastMember = MemberProfile::whereNotNull(
            'membership_id'
        )->latest(
            'id'
        )->first();

        $nextId = $lastMember
            ? (int) $lastMember->membership_id + 1
            : 54101;

        $qrToken = 'BH-' .
            $nextId .
            '-' .
            strtoupper(
                substr(
                    md5(
                        uniqid()
                    ),
                    0,
                    6
                )
            );

        /*
        |--------------------------------------------------------------------------
        | Generate QR Code Image
        |--------------------------------------------------------------------------
        */

        $qrImage = QrCode::format(
            'svg'
        )->size(
            500
        )->generate(
            $qrToken
        );

        $fileName = $nextId . '.svg';

        $filePath = 'member-qr/' . $fileName;

        Storage::disk(
            'public'
        )->put(
            $filePath,
            $qrImage
        );

        /*
        |--------------------------------------------------------------------------
        | Save Database
        |--------------------------------------------------------------------------
        */

        $memberProfile->update([

            'membership_id' => $nextId,

            'qr_token' => $qrToken,

            'qr_code_path' => $filePath

        ]);
    }
}