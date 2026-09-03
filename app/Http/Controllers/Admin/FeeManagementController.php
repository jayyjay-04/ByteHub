<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PaymentApprovedMail;
use App\Mail\PaymentRejectedMail;
use App\Models\Expense;
use App\Models\Fee;
use App\Models\MemberProfile;
use App\Models\MembershipPayment;
use App\Models\PaymentQr;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class FeeManagementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Fee Management Dashboard
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->authorizeFinancialView();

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

        $totalExpenses = Expense::where(
            'status',
            'approved'
        )->sum('amount');

        $query = MembershipPayment::with([
            'user.memberProfile',
            'approver.memberProfile',
        ]);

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
        | Filter Fee Type
        |--------------------------------------------------------------------------
        */

        if ($request->filled('type')) {

            $query->where(
                'fee_type',
                $request->type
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

        /*
        |--------------------------------------------------------------------------
        | Fee Records
        |--------------------------------------------------------------------------
        */

        $feeQuery = Fee::with(
            'creator.memberProfile'
        );

        if ($request->filled('fee_search')) {

            $feeQuery->where(
                'title',
                'like',
                '%'.$request->fee_search.'%'
            );
        }

        if ($request->filled('fee_type')) {

            $feeQuery->where(
                'fee_type',
                $request->fee_type
            );
        }

        if ($request->filled('fee_status')) {

            $feeQuery->where(
                'status',
                $request->fee_status
            );
        }

        $fees = $feeQuery
            ->latest()
            ->get();

        $archivedFees = Fee::onlyTrashed()
            ->with('creator.memberProfile')
            ->latest('deleted_at')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Expense Records
        |--------------------------------------------------------------------------
        */

        $expenseQuery = Expense::with(
            'creator.memberProfile'
        );

        if ($request->filled('search')) {

            $search = $request->search;

            $expenseQuery->where(function ($q) use ($search) {

                $q->where(
                    'title',
                    'like',
                    "%{$search}%"
                )
                    ->orWhere(
                        'description',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'category',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhereHas(
                        'creator.memberProfile',
                        function ($q) use ($search) {

                            $q->where(
                                'first_name',
                                'like',
                                "%{$search}%"
                            )
                                ->orWhere(
                                    'last_name',
                                    'like',
                                    "%{$search}%"
                                );

                        }
                    );

            });
        }

        if ($request->filled('category')) {

            $expenseQuery->where(
                'category',
                $request->category
            );
        }

        if ($request->filled('status')) {

            $expenseQuery->where(
                'status',
                $request->status
            );
        }

        if ($request->filled('date_from')) {

            $expenseQuery->whereDate(
                'expense_date',
                '>=',
                $request->date_from
            );
        }

        if ($request->filled('date_to')) {

            $expenseQuery->whereDate(
                'expense_date',
                '<=',
                $request->date_to
            );
        }

        $expenses = $expenseQuery
            ->latest('expense_date')
            ->get();

        $paymentQr = PaymentQr::first();

        return view(
            'admin.fees.index',
            compact(
                'totalCollected',
                'pendingPayments',
                'verifiedPayments',
                'rejectedPayments',
                'totalExpenses',
                'fees',
                'archivedFees',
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
        $this->authorizeFinancialView();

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
        $this->authorizeFinancialManagement();

        if ($payment->payment_status !== 'pending') {

            return back()->with(
                'error',
                'Only pending payments can be approved.'
            );
        }

        DB::transaction(function () use ($payment) {

            $payment->update([

                'payment_status' => 'approved',

                'approved_by' => auth()->id(),

                'approved_at' => now(),

            ]);

            if ($payment->fee_type === 'membership') {

                $startDate = now();

                $endDate = now()
                    ->copy()
                    ->addMonths(
                        $payment->fee->duration_months
                    );

                $payment->update([

                    'membership_started_at' => $startDate,

                    'membership_expires_at' => $endDate,

                ]);

                $payment->user->update([

                    'role' => 'member',

                    'status' => 'active',

                ]);

                $this->generateMembershipAssets(
                    $payment
                );
            }

            NotificationService::notifyUser(

                $payment->user_id,

                'Payment Approved',

                'Your '.
                ucfirst($payment->fee_type).
                ' payment has been approved.',

                'payment',

                route('member.fees.index')

            );

            try {

                Mail::to(
                    $payment->user->email
                )->send(
                    new PaymentApprovedMail(
                        $payment
                    )
                );

            } catch (\Throwable $e) {

                \Log::error(
                    'Payment approval email failed.',
                    [
                        'payment_id' => $payment->id,

                        'user_id' => $payment->user_id,

                        'error' => $e->getMessage(),
                    ]
                );
            }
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

    public function reject(
        Request $request,
        MembershipPayment $payment
    ) {
        $this->authorizeFinancialManagement();

        /*
        |--------------------------------------------------------------------------
        | Validate Rejection Reason
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Rejection
        |--------------------------------------------------------------------------
        */

        if ($payment->payment_status === 'rejected') {

            return back()->with(
                'error',
                'Payment is already rejected.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Reject Payment
        |--------------------------------------------------------------------------
        */

        $payment->update([

            'payment_status' => 'rejected',

            'approved_by' => null,

            'approved_at' => null,

            'rejection_reason' => $request->rejection_reason,

        ]);

        /*
        |--------------------------------------------------------------------------
        | Reset Membership Applicant
        |--------------------------------------------------------------------------
        */

        if ($payment->fee_type === 'membership') {

            $payment->user->update([

                'role' => 'applicant',

                'status' => 'pending',

            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Notify Member
        |--------------------------------------------------------------------------
        */

        NotificationService::notifyUser(

            $payment->user_id,

            'Payment Rejected',

            'Your '.
            ucfirst($payment->fee_type).
            ' payment has been rejected. Reason: '.
            $request->rejection_reason,

            'payment',

            route('member.fees.index')

        );

        try {

            Mail::to(
                $payment->user->email
            )->send(
                new PaymentRejectedMail(
                    $payment
                )
            );

        } catch (\Throwable $e) {

            \Log::error(
                'Payment rejection email failed.',
                [
                    'payment_id' => $payment->id,

                    'user_id' => $payment->user_id,

                    'error' => $e->getMessage(),
                ]
            );
        }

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

    public function destroy(
        MembershipPayment $payment
    ) {
        $this->authorizeFinancialManagement();

        if ($payment->payment_status === 'approved') {

            return back()->with(
                'error',
                'Approved payments cannot be deleted.'
            );
        }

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
    ) {
        $this->authorizeFinancialManagement();

        if (
            $payment->payment_status === 'rejected' &&
            $request->payment_status === 'approved'
        ) {

            return back()->with(
                'error',
                'Rejected payments cannot be approved. The applicant must resubmit the payment first.'
            );
        }

        $request->validate([

            'fee_type' => 'required|in:membership,event,merchandise,organization_dues,other',

            'amount' => 'required|numeric|min:0',

            'payment_status' => 'required|in:pending,approved,rejected',

            'remarks' => 'nullable|string',

            'rejection_reason' => 'nullable|string|max:1000',

        ]);

        if (
            $request->payment_status === 'rejected' &&
            ! $request->filled('rejection_reason')
        ) {

            return back()
                ->withErrors([
                    'rejection_reason' => 'A rejection reason is required.',
                ])
                ->withInput();
        }

        $payment->update([

            'fee_type' => $request->fee_type,

            'amount' => $request->amount,

            'payment_status' => $request->payment_status,

            'remarks' => $request->remarks,

            'rejection_reason' => $request->rejection_reason,

        ]);

        /*
        |--------------------------------------------------------------------------
        | Sync User Based On Payment Status
        |--------------------------------------------------------------------------
        */

        if (
            $request->payment_status === 'approved'
        ) {

            $payment->update([

                'approved_by' => auth()->id(),

                'approved_at' => now(),

            ]);

            if (
                $payment->fee_type === 'membership'
            ) {

                $startDate = now();

                $endDate = now()
                    ->copy()
                    ->addMonths(
                        $payment->fee->duration_months
                    );

                $payment->update([

                    'membership_started_at' => $startDate,

                    'membership_expires_at' => $endDate,

                ]);

                $payment->user->update([

                    'role' => 'member',

                    'status' => 'active',

                ]);

                $this->generateMembershipAssets(
                    $payment
                );
            }

            NotificationService::notifyUser(

                $payment->user_id,

                'Payment Approved',

                'Your '.
                ucfirst($payment->fee_type).
                ' payment has been approved.',

                'payment',

                route('member.fees.index')

            );

        } elseif (
            $request->payment_status === 'rejected'
        ) {

            $payment->update([

                'approved_by' => null,

                'approved_at' => null,

            ]);

            NotificationService::notifyUser(

                $payment->user_id,

                'Payment Rejected',

                'Your '.
                ucfirst($payment->fee_type).
                ' payment has been rejected. Reason: '.
                $request->rejection_reason,

                'payment',

                route('member.fees.index')

            );

            if (
                $payment->fee_type === 'membership'
            ) {

                $payment->user->update([

                    'role' => 'applicant',

                    'status' => 'pending',

                ]);
            }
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
    | Export Payment Records
    |--------------------------------------------------------------------------
    */

    public function exportPayments(
        Request $request
    ) {
        $this->authorizeFinancialView();

        $query = MembershipPayment::with(
            'user.memberProfile',
            'approver.memberProfile'
        );

        /*
        |--------------------------------------------------------------------------
        | Apply Search Filter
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
        | Apply Fee Type Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('type')) {

            $query->where(
                'fee_type',
                $request->type
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Apply Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'payment_status',
                $request->status
            );
        }

        $payments = $query
            ->latest()
            ->get();

        $fileName =
            'payment-report-'.
            now()->format('Y-m-d').
            '.csv';

        $headers = [

            'Content-Type' => 'text/csv',

            'Content-Disposition' => 'attachment; filename="'.
                $fileName.
                '"',

        ];

        $callback = function () use ($payments) {

            $file = fopen(
                'php://output',
                'w'
            );

            fputcsv($file, [

                'Member Name',

                'Student Number',

                'Member ID',

                'Fee Type',

                'Amount',

                'Payment Status',

                'Date Submitted',

                'Verified By',

                'Verification Date',

            ]);

            foreach ($payments as $payment) {

                fputcsv($file, [

                    ($payment->user->memberProfile->first_name ?? '').
                    ' '.
                    ($payment->user->memberProfile->last_name ?? ''),

                    $payment->user->memberProfile->student_number
                        ?? 'N/A',

                    $payment->user->memberProfile->membership_id
                        ?? 'Not Assigned',

                    ucfirst(
                        $payment->fee_type
                    ),

                    $payment->amount,

                    ucfirst(
                        $payment->payment_status
                    ),

                    $payment->created_at
                        ->format(
                            'Y-m-d H:i:s'
                        ),

                    ($payment->approver->memberProfile->first_name ?? 'N/A').
                    ' '.
                    ($payment->approver->memberProfile->last_name ?? ''),

                    $payment->approved_at
                        ? Carbon::parse(
                            $payment->approved_at
                        )->format(
                            'Y-m-d H:i:s'
                        )
                        : 'N/A',

                ]);
            }

            fclose($file);
        };

        return response()->stream(
            $callback,
            200,
            $headers
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Membership Assets
    |--------------------------------------------------------------------------
    */

    private function generateMembershipAssets(
        MembershipPayment $payment
    ) {
        $memberProfile = $payment
            ->user
            ->memberProfile;

        if (! $memberProfile) {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Skip If Membership Assets Already Exist
        |--------------------------------------------------------------------------
        */

        if (
            $memberProfile->membership_id &&
            $memberProfile->qr_token &&
            $memberProfile->qr_code_path
        ) {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Generate Membership ID
        |--------------------------------------------------------------------------
        */

        if ($memberProfile->membership_id) {

            $membershipId =
                $memberProfile->membership_id;

        } else {

            $membershipId =
                MemberProfile::max(
                    'membership_id'
                );

            $membershipId =
                $membershipId
                ? ((int) $membershipId + 1)
                : 54101;

            while (
                MemberProfile::where(
                    'membership_id',
                    $membershipId
                )->exists()
            ) {

                $membershipId++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Generate QR Token
        |--------------------------------------------------------------------------
        */

        $qrToken =
            'BH-'.
            $membershipId.
            '-'.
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
        | Generate QR Image
        |--------------------------------------------------------------------------
        */

        $qrImage = QrCode::format('svg')
            ->size(500)
            ->generate($qrToken);

        $fileName =
            $membershipId.'.svg';

        $filePath =
            'member-qr/'.$fileName;

        Storage::disk(
            config('filesystems.default')
        )->put(
            $filePath,
            $qrImage
        );

        /*
        |--------------------------------------------------------------------------
        | Save Membership Assets
        |--------------------------------------------------------------------------
        */

        $memberProfile->update([

            'membership_id' => $membershipId,

            'qr_token' => $qrToken,

            'qr_code_path' => $filePath,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Financial Viewing
    |--------------------------------------------------------------------------
    |
    | Admin, President and Treasurer have financial oversight access.
    |
    */

    private function authorizeFinancialView(): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {

            return;
        }

        if (
            $user->role === 'officer' &&
            in_array(
                $user->officer_position,
                [
                    'president',
                    'treasurer',
                ],
                true
            )
        ) {

            return;
        }

        abort(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Financial Management
    |--------------------------------------------------------------------------
    |
    | Only Admin and Treasurer can modify financial records.
    |
    */

    private function authorizeFinancialManagement(): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {

            return;
        }

        if (
            $user->role === 'officer' &&
            $user->officer_position === 'treasurer'
        ) {

            return;
        }

        abort(403);
    }
}
