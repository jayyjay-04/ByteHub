<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PaymentApprovedMail;
use App\Mail\PaymentRejectedMail;
use App\Models\AcademicPeriod;
use App\Models\Event;
use App\Models\Expense;
use App\Models\Fee;
use App\Models\MemberProfile;
use App\Models\MembershipPayment;
use App\Models\PaymentQr;
use App\Services\AuditTrailService;
use App\Services\MembershipHistoryService;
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

        /*

        |--------------------------------------------------------------------------

        | Dashboard Statistics

        |--------------------------------------------------------------------------

        */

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

        /*

        |--------------------------------------------------------------------------

        | Payment Records

        |--------------------------------------------------------------------------

        */

        $query = MembershipPayment::with([

            'user.memberProfile',

            'approver.memberProfile',

        ]);

        /*

        |--------------------------------------------------------------------------

        | Payment Search

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_search')) {

            $search = $request->payment_search;

            $query->where(function ($q) use ($search) {

                $q->where(

                    'payment_title',

                    'like',

                    "%{$search}%"

                )

                    ->orWhereHas(

                        'user.memberProfile',

                        function ($q) use ($search) {

                            $q->where(function ($q) use ($search) {

                                $q->where(

                                    'first_name',

                                    'like',

                                    "%{$search}%"

                                )

                                    ->orWhere(

                                        'last_name',

                                        'like',

                                        "%{$search}%"

                                    )

                                    ->orWhere(

                                        'student_number',

                                        'like',

                                        "%{$search}%"

                                    );

                            });

                        }

                    );

            });

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Year Level

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_year')) {

            $query->whereHas(

                'user.memberProfile',

                function ($q) use ($request) {

                    $q->where(

                        'year_level',

                        $request->payment_year

                    );

                }

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Section

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_section')) {

            $query->whereHas(

                'user.memberProfile',

                function ($q) use ($request) {

                    $q->where(

                        'section',

                        $request->payment_section

                    );

                }

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Fee Type

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_type')) {

            $query->where(

                'fee_type',

                $request->payment_type

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Method

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_method')) {

            $query->where(

                'payment_method',

                $request->payment_method

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Minimum Amount

        |--------------------------------------------------------------------------

        */

        if (

            $request->filled('payment_amount_min') &&

            is_numeric($request->payment_amount_min)

        ) {

            $query->where(

                'amount',

                '>=',

                $request->payment_amount_min

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Maximum Amount

        |--------------------------------------------------------------------------

        */

        if (

            $request->filled('payment_amount_max') &&

            is_numeric($request->payment_amount_max)

        ) {

            $query->where(

                'amount',

                '<=',

                $request->payment_amount_max

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Status

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_status')) {

            $query->where(

                'payment_status',

                $request->payment_status

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Submitted Date - From

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_date_from')) {

            $query->whereDate(

                'created_at',

                '>=',

                $request->payment_date_from

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Submitted Date - To

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_date_to')) {

            $query->whereDate(

                'created_at',

                '<=',

                $request->payment_date_to

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Sorting

        |--------------------------------------------------------------------------

        |

        | Pending payments always appear first.

        | The selected sort is applied within the pending

        | and non-pending groups.

        |

        */

        $query->orderByRaw(

            "CASE

                WHEN payment_status = 'pending' THEN 0

                ELSE 1

            END"

        );

        switch ($request->payment_sort) {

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

        | Dynamic Payment Filter Options

        |--------------------------------------------------------------------------

        */

        $paymentSections = MemberProfile::query()

            ->whereNotNull('section')

            ->where('section', '!=', '')

            ->select('section')

            ->distinct()

            ->orderBy('section')

            ->pluck('section');

        $paymentTypes = MembershipPayment::query()

            ->whereNotNull('fee_type')

            ->select('fee_type')

            ->distinct()

            ->orderBy('fee_type')

            ->pluck('fee_type');

        $paymentStatuses = MembershipPayment::query()

            ->whereNotNull('payment_status')

            ->select('payment_status')

            ->distinct()

            ->orderBy('payment_status')

            ->pluck('payment_status');

        /*

        |--------------------------------------------------------------------------

        | Fee Records

        |--------------------------------------------------------------------------

        |

        | Regular fees are stored in the fees table.

        | Paid event fees are stored directly in events.event_fee.

        |

        */

        $fees = collect();

        /*

        |--------------------------------------------------------------------------

        | Regular Fee Records

        |--------------------------------------------------------------------------

        |

        | Event fees are handled separately because they are not stored

        | in the fees table.

        |

        */

        if (

            ! $request->filled('fee_type') ||

            $request->fee_type !== 'event'

        ) {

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

            /*

            |--------------------------------------------------------------------------

            | Identify Regular Fee Records

            |--------------------------------------------------------------------------

            */

            $fees->each(function ($fee) {

                $fee->record_type = 'fee';

            });

        }

        /*

        |--------------------------------------------------------------------------

        | Paid Event Fee Records

        |--------------------------------------------------------------------------

        |

        | Only events with an actual fee greater than zero are included.

        |

        */

        $events = collect();

        if (

            ! $request->filled('fee_type') ||

            $request->fee_type === 'event'

        ) {

            $eventQuery = Event::with(

                'creator.memberProfile'

            )

                ->whereNotNull('event_fee')

                ->where('event_fee', '>', 0);

            /*

            |--------------------------------------------------------------------------

            | Event Fee Search

            |--------------------------------------------------------------------------

            */

            if ($request->filled('fee_search')) {

                $eventQuery->where(

                    'title',

                    'like',

                    '%'.$request->fee_search.'%'

                );

            }

            /*

            |--------------------------------------------------------------------------

            | Event Fee Status

            |--------------------------------------------------------------------------

            */

            if ($request->filled('fee_status')) {

                $eventQuery->where(

                    'registration_status',

                    $request->fee_status

                );

            }

            $events = $eventQuery

                ->latest()

                ->get()

                ->map(function ($event) {

                    /*

                    |--------------------------------------------------------------------------

                    | Identify This As An Event Fee

                    |--------------------------------------------------------------------------

                    */

                    $event->record_type = 'event';

                    $event->fee_type = 'event';

                    /*

                    |--------------------------------------------------------------------------

                    | Use Event Fee As Fee Amount

                    |--------------------------------------------------------------------------

                    */

                    $event->amount = $event->event_fee;

                    /*

                    |--------------------------------------------------------------------------

                    | Event Payment Deadline

                    |--------------------------------------------------------------------------

                    |

                    | Paid pre-registration events have a registration fee

                    | deadline. If none exists, use the event date.

                    |

                    */

                    $event->due_date = $event->registration_fee_deadline

                        ? Carbon::parse(

                            $event->registration_fee_deadline

                        )

                        : Carbon::parse(

                            $event->event_date

                        );

                    /*

                    |--------------------------------------------------------------------------

                    | Convert Event Registration Status

                    |--------------------------------------------------------------------------

                    |

                    | Fee Management uses open/closed.

                    |

                    */

                    $event->status =

                        $event->registration_status === 'open'

                        ? 'open'

                        : 'closed';

                    return $event;

                });

        }

        /*

        |--------------------------------------------------------------------------

        | Combine Fee Records And Event Fee Records

        |--------------------------------------------------------------------------

        */

        $fees = $fees

            ->merge($events)

            ->sortByDesc(function ($fee) {

                return $fee->created_at;

            })

            ->values();

        /*

        |--------------------------------------------------------------------------

        | Archived Regular Fees

        |--------------------------------------------------------------------------

        |

        | Event fees are not included here because Event Management owns

        | event archiving.

        |

        */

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

        /*

        |--------------------------------------------------------------------------

        | Payment QR

        |--------------------------------------------------------------------------

        */

        $paymentQr = PaymentQr::first();

        /*

        |--------------------------------------------------------------------------

        | Return Dashboard

        |--------------------------------------------------------------------------

        */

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

                'paymentQr',

                'paymentSections',

                'paymentTypes',

                'paymentStatuses'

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

        if (
            $payment->fee_type === 'membership' &&
            ! AcademicPeriod::where(
                'is_active',
                true
            )->exists()
        ) {
            return back()->with(
                'error',
                'No active academic period is configured. Please set an active academic year and semester in Admin Settings before approving a membership.'
            );
        }

        if ($payment->payment_status !== 'pending') {

            return back()->with(

                'error',

                'Only pending payments can be approved.'

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Lock Membership ID Generation

        |--------------------------------------------------------------------------

        |

        | The lock is acquired BEFORE the transaction.

        | This prevents multiple requests from generating the same

        | membership ID at the same time.

        |

        */

        $lockName = 'bytehub_membership_id_generation';

        $lock = DB::selectOne(

            'SELECT GET_LOCK(?, 10) AS acquired',

            [$lockName]

        );

        if (! $lock || ! $lock->acquired) {

            return back()->with(

                'error',

                'The membership ID generator is currently busy. Please try again.'

            );

        }

        try {

            DB::transaction(function () use ($payment) {

                $payment->update([

                    'payment_status' => 'approved',

                    'approved_by' => auth()->id(),

                    'approved_at' => now(),

                ]);

                if ($payment->fee_type === 'membership') {

                    /*
                    |--------------------------------------------------------------------------
                    | Active Academic Period
                    |--------------------------------------------------------------------------
                    */

                    $academicPeriod = AcademicPeriod::where(
                        'is_active',
                        true
                    )->first();

                    if (! $academicPeriod) {
                        throw new \RuntimeException(
                            'No active academic period has been configured.'
                        );
                    }

                    if (! $academicPeriod->end_date) {
                        throw new \RuntimeException(
                            'The active academic period does not have an end date.'
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Membership Validity
                    |--------------------------------------------------------------------------
                    |
                    | Membership begins when the payment is approved and ends when the
                    | current academic period ends.
                    |
                    */

                    $startDate = now();

                    $endDate = $academicPeriod
                        ->end_date
                        ->copy()
                        ->endOfDay();

                    if ($endDate->isPast()) {
                        throw new \RuntimeException(
                            'The active academic period has already ended.'
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Save Membership Dates
                    |--------------------------------------------------------------------------
                    */

                    $payment->update([
                        'membership_started_at' => $startDate,

                        'membership_expires_at' => $endDate,
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Activate User
                    |--------------------------------------------------------------------------
                    */

                    $payment->user->update([
                        'role' => 'member',
                        'status' => 'active',
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Generate Membership Assets
                    |--------------------------------------------------------------------------
                    */

                    $this->generateMembershipAssets(
                        $payment
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Refresh Models
                    |--------------------------------------------------------------------------
                    */

                    $payment->refresh();

                    $payment->user->refresh();

                    if ($payment->user->memberProfile) {
                        $payment->user
                            ->memberProfile
                            ->refresh();
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Record Membership History
                    |--------------------------------------------------------------------------
                    */

                    MembershipHistoryService::record(
                        $payment->user,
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

        } finally {

            DB::selectOne(

                'SELECT RELEASE_LOCK(?) AS released',

                [$lockName]

            );

        }

        AuditTrailService::log(

            'Approved a payment'

        );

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

        $request->validate([

            'rejection_reason' => [

                'required',

                'string',

                'max:1000',

            ],

        ]);

        if ($payment->payment_status === 'rejected') {

            return back()->with(

                'error',

                'Payment is already rejected.'

            );

        }

        $payment->update([

            'payment_status' => 'rejected',

            'approved_by' => null,

            'approved_at' => null,

            'rejection_reason' => $request->rejection_reason,

        ]);

        if ($payment->fee_type === 'membership') {

            $payment->user->update([

                'role' => 'applicant',

                'status' => 'pending',

            ]);

        }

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

        AuditTrailService::log(

            'Rejected a payment'

        );

        return redirect()

            ->route('admin.fees.index')

            ->with(

                'success',

                'Payment rejected successfully.'

            );

    }

    /*

    |--------------------------------------------------------------------------

    | Archive Payment

    |--------------------------------------------------------------------------

    */

    public function destroy(

        MembershipPayment $payment

    ) {

        $this->authorizeFinancialManagement();

        if ($payment->payment_status === 'approved') {

            return back()->with(

                'error',

                'Approved payments cannot be archived.'

            );

        }

        $payment->delete();

        AuditTrailService::log(

            'Archived a payment'

        );

        return redirect()

            ->route('admin.fees.index')

            ->with(

                'success',

                'Payment record archived successfully.'

            );

    }

    /*

    |--------------------------------------------------------------------------

    | Archived Payments

    |--------------------------------------------------------------------------

    */

    public function archived()
    {

        $this->authorizeFinancialView();

        $payments = MembershipPayment::onlyTrashed()

            ->with([

                'user.memberProfile',

                'approver.memberProfile',

                'fee',

                'event',

            ])

            ->latest('deleted_at')

            ->get();

        return view(

            'admin.fees.archived-payments',

            compact('payments')

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Restore Archived Payment

    |--------------------------------------------------------------------------

    */

    public function restorePayment($id)
    {

        $this->authorizeFinancialManagement();

        $payment = MembershipPayment::withTrashed()

            ->findOrFail($id);

        $payment->restore();

        AuditTrailService::log(

            'Restored a payment'

        );

        return back()->with(

            'success',

            'Payment record restored successfully.'

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Permanently Delete Archived Payment

    |--------------------------------------------------------------------------

    */

    public function forceDeletePayment($id)
    {

        $user = auth()->user();

        if ($user->role !== 'admin') {

            abort(403);

        }

        $payment = MembershipPayment::withTrashed()

            ->findOrFail($id);

        $payment->forceDelete();

        AuditTrailService::log(

            'Permanently deleted a payment'

        );

        return back()->with(

            'success',

            'Payment record permanently deleted.'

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

        /*
        |--------------------------------------------------------------------------
        | Prevent Rejected Payment From Being Approved
        |--------------------------------------------------------------------------
        |
        | A rejected membership payment must be resubmitted by the applicant
        | before it can be approved again.
        |
        */

        if (
            $payment->payment_status === 'rejected' &&
            $request->payment_status === 'approved'
        ) {
            return back()->with(
                'error',
                'Rejected payments cannot be approved. The applicant must resubmit the payment first.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'fee_type' => 'required|in:membership,event,merchandise,organization_dues,other',

            'amount' => 'required|numeric|min:0',

            'payment_status' => 'required|in:pending,approved,rejected',

            'remarks' => 'nullable|string',

            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Rejection Reason Required
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | Determine If Membership Generation Is Required
        |--------------------------------------------------------------------------
        */

        $requiresMembershipGeneration =
            $request->payment_status === 'approved' &&
            $request->fee_type === 'membership';

        /*
        |--------------------------------------------------------------------------
        | Validate Active Academic Period
        |--------------------------------------------------------------------------
        |
        | Membership approval is not allowed unless there is an active academic
        | period with a valid end date.
        |
        */

        $academicPeriod = null;

        if ($requiresMembershipGeneration) {

            $academicPeriod = AcademicPeriod::where(
                'is_active',
                true
            )->first();

            if (! $academicPeriod) {
                return back()->with(
                    'error',
                    'No active academic period is configured. Please set an active academic year and semester in Admin Settings before approving a membership.'
                );
            }

            if (! $academicPeriod->end_date) {
                return back()->with(
                    'error',
                    'The active academic period does not have an end date. Please configure its end date before approving a membership.'
                );
            }

            if (
                $academicPeriod
                    ->end_date
                    ->copy()
                    ->endOfDay()
                    ->isPast()
            ) {
                return back()->with(
                    'error',
                    'The active academic period has already ended. Please activate the correct academic period before approving a membership.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Membership ID Generation Lock
        |--------------------------------------------------------------------------
        */

        $lockName =
            'bytehub_membership_id_generation';

        if ($requiresMembershipGeneration) {

            $lock = DB::selectOne(
                'SELECT GET_LOCK(?, 10) AS acquired',
                [$lockName]
            );

            if (
                ! $lock ||
                ! $lock->acquired
            ) {
                return back()->with(
                    'error',
                    'The membership ID generator is currently busy. Please try again.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Payment
        |--------------------------------------------------------------------------
        */

        try {

            DB::transaction(
                function () use (
                    $request,
                    $payment,
                    $academicPeriod
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | Update Basic Payment Information
                    |--------------------------------------------------------------------------
                    */

                    $payment->update([
                        'fee_type' => $request->fee_type,

                        'amount' => $request->amount,

                        'payment_status' => $request->payment_status,

                        'remarks' => $request->remarks,

                        'rejection_reason' => $request->rejection_reason,
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Approved Payment
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $request->payment_status ===
                        'approved'
                    ) {

                        $payment->update([
                            'approved_by' => auth()->id(),

                            'approved_at' => now(),

                            'rejection_reason' => null,
                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | Approved Membership Payment
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $payment->fee_type ===
                            'membership'
                        ) {

                            /*
                            |--------------------------------------------------------------------------
                            | Membership Validity
                            |--------------------------------------------------------------------------
                            |
                            | The old:
                            |
                            | approval date + 5 months
                            |
                            | rule is no longer used.
                            |
                            | Membership now begins upon approval and expires at
                            | the end of the CURRENT ACTIVE ACADEMIC PERIOD.
                            |
                            */

                            $startDate =
                                now();

                            $endDate =
                                $academicPeriod
                                    ->end_date
                                    ->copy()
                                    ->endOfDay();

                            /*
                            |--------------------------------------------------------------------------
                            | Save Membership Dates
                            |--------------------------------------------------------------------------
                            */

                            $payment->update([
                                'membership_started_at' => $startDate,

                                'membership_expires_at' => $endDate,
                            ]);

                            /*
                            |--------------------------------------------------------------------------
                            | Activate Account
                            |--------------------------------------------------------------------------
                            */

                            $payment->user->update([
                                'role' => 'member',

                                'status' => 'active',
                            ]);

                            /*
                            |--------------------------------------------------------------------------
                            | Generate Membership ID / QR
                            |--------------------------------------------------------------------------
                            */

                            $this->generateMembershipAssets(
                                $payment
                            );

                            /*
                            |--------------------------------------------------------------------------
                            | Refresh Models
                            |--------------------------------------------------------------------------
                            */

                            $payment->refresh();

                            $payment->user->refresh();

                            if (
                                $payment
                                    ->user
                                    ->memberProfile
                            ) {
                                $payment
                                    ->user
                                    ->memberProfile
                                    ->refresh();
                            }

                            /*
                            |--------------------------------------------------------------------------
                            | Membership History
                            |--------------------------------------------------------------------------
                            |
                            | Adds the member to the current Academic Year /
                            | Semester archive.
                            |
                            */

                            MembershipHistoryService::record(
                                $payment->user,
                                $payment
                            );
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Approval Notification
                        |--------------------------------------------------------------------------
                        */

                        NotificationService::notifyUser(
                            $payment->user_id,
                            'Payment Approved',
                            'Your '.
                                ucfirst(
                                    $payment->fee_type
                                ).
                                ' payment has been approved.',
                            'payment',
                            route(
                                'member.fees.index'
                            )
                        );

                        /*
                        |--------------------------------------------------------------------------
                        | Rejected Payment
                        |--------------------------------------------------------------------------
                        */

                    } elseif (
                        $request->payment_status ===
                        'rejected'
                    ) {

                        $payment->update([
                            'approved_by' => null,

                            'approved_at' => null,
                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | Rejection Notification
                        |--------------------------------------------------------------------------
                        */

                        NotificationService::notifyUser(
                            $payment->user_id,
                            'Payment Rejected',
                            'Your '.
                                ucfirst(
                                    $payment->fee_type
                                ).
                                ' payment has been rejected. Reason: '.
                                $request->rejection_reason,
                            'payment',
                            route(
                                'member.fees.index'
                            )
                        );

                        /*
                        |--------------------------------------------------------------------------
                        | Membership Rejection
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $payment->fee_type ===
                            'membership'
                        ) {
                            $payment->user->update([
                                'role' => 'applicant',

                                'status' => 'pending',
                            ]);
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Pending Payment
                        |--------------------------------------------------------------------------
                        */

                    } else {

                        $payment->update([
                            'approved_by' => null,

                            'approved_at' => null,
                        ]);
                    }
                }
            );

        } finally {

            /*
            |--------------------------------------------------------------------------
            | Release Membership ID Lock
            |--------------------------------------------------------------------------
            */

            if ($requiresMembershipGeneration) {

                DB::selectOne(
                    'SELECT RELEASE_LOCK(?) AS released',
                    [$lockName]
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        $auditAction =
            match ($request->payment_status) {

                'approved' => 'Approved a payment',

                'rejected' => 'Rejected a payment',

                default => 'Updated a payment',
            };

        AuditTrailService::log(
            $auditAction
        );

        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'admin.fees.index'
            )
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

        $query = MembershipPayment::with([

            'user.memberProfile',

            'approver.memberProfile',

        ]);

        /*

        |--------------------------------------------------------------------------

        | Search

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_search')) {

            $search = $request->payment_search;

            $query->where(function ($q) use ($search) {

                $q->where(

                    'payment_title',

                    'like',

                    "%{$search}%"

                )

                    ->orWhereHas(

                        'user.memberProfile',

                        function ($q) use ($search) {

                            $q->where(function ($q) use ($search) {

                                $q->where(

                                    'first_name',

                                    'like',

                                    "%{$search}%"

                                )

                                    ->orWhere(

                                        'last_name',

                                        'like',

                                        "%{$search}%"

                                    )

                                    ->orWhere(

                                        'student_number',

                                        'like',

                                        "%{$search}%"

                                    );

                            });

                        }

                    );

            });

        }

        /*

        |--------------------------------------------------------------------------

        | Year

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_year')) {

            $query->whereHas(

                'user.memberProfile',

                function ($q) use ($request) {

                    $q->where(

                        'year_level',

                        $request->payment_year

                    );

                }

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Section

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_section')) {

            $query->whereHas(

                'user.memberProfile',

                function ($q) use ($request) {

                    $q->where(

                        'section',

                        $request->payment_section

                    );

                }

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Fee Type

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_type')) {

            $query->where(

                'fee_type',

                $request->payment_type

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Payment Method

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_method')) {

            $query->where(

                'payment_method',

                $request->payment_method

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Amount Minimum

        |--------------------------------------------------------------------------

        */

        if (

            $request->filled('payment_amount_min') &&

            is_numeric($request->payment_amount_min)

        ) {

            $query->where(

                'amount',

                '>=',

                $request->payment_amount_min

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Amount Maximum

        |--------------------------------------------------------------------------

        */

        if (

            $request->filled('payment_amount_max') &&

            is_numeric($request->payment_amount_max)

        ) {

            $query->where(

                'amount',

                '<=',

                $request->payment_amount_max

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Status

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_status')) {

            $query->where(

                'payment_status',

                $request->payment_status

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Submitted Date Range

        |--------------------------------------------------------------------------

        */

        if ($request->filled('payment_date_from')) {

            $query->whereDate(

                'created_at',

                '>=',

                $request->payment_date_from

            );

        }

        if ($request->filled('payment_date_to')) {

            $query->whereDate(

                'created_at',

                '<=',

                $request->payment_date_to

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Sorting

        |--------------------------------------------------------------------------

        |

        | Pending payments always appear first in exported records too.

        | The selected sort is applied within the pending and

        | non-pending groups.

        |

        */

        $query->orderByRaw(

            "CASE

                WHEN payment_status = 'pending' THEN 0

                ELSE 1

            END"

        );

        switch ($request->payment_sort) {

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

        | CSV File

        |--------------------------------------------------------------------------

        */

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

                'php\://output',

                'w'

            );

            fputcsv($file, [

                'Member Name',

                'Student Number',

                'Member ID',

                'Year Level',

                'Section',

                'Fee Type',

                'Payment Method',

                'Amount',

                'Payment Status',

                'Date Submitted',

                'Verified By',

                'Verification Date',

            ]);

            foreach ($payments as $payment) {

                $profile =

                    $payment->user?->memberProfile;

                $approver =

                    $payment->approver?->memberProfile;

                /*

                |--------------------------------------------------------------------------

                | Member Name

                |--------------------------------------------------------------------------

                |

                | Display as Last Name, First Name.

                |

                */

                $memberName =

                    trim(

                        ($profile?->last_name ?? '').

                        ', '.

                        ($profile?->first_name ?? '')

                    );

                fputcsv($file, [

                    $memberName ?: 'N/A',

                    $profile?->student_number

                        ?? 'N/A',

                    $profile?->membership_id

                        ?? 'Not Assigned',

                    $profile?->year_level

                        ?? 'N/A',

                    $profile?->section

                        ?? 'N/A',

                    ucfirst(

                        str_replace(

                            '\_',

                            ' ',

                            $payment->fee_type

                        )

                    ),

                    ucfirst(

                        $payment->payment_method

                        ?? 'N/A'

                    ),

                    $payment->amount,

                    ucfirst(

                        $payment->payment_status

                    ),

                    $payment->created_at

                        ? $payment->created_at->format(

                            'Y-m-d H:i:s'

                        )

                        : 'N/A',

                    $approver

                        ? trim(

                            ($approver->first_name ?? '').

                            ', '.

                            ($approver->last_name ?? '')

                        )

                        : 'N/A',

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

\|--------------------------------------------------------------------------

\| Generate Membership Assets

\|--------------------------------------------------------------------------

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

        |

        | The caller acquires the MySQL named lock before this method

        | is executed. This means only one request can generate a

        | membership ID at a time.

        |

        | withTrashed() is required because membership_id is UNIQUE

        | in the database. Soft-deleted profiles still occupy their

        | membership IDs and therefore must be considered unavailable.

        |

        */

        $latestMembershipId = null;

        if ($memberProfile->membership_id) {

            $membershipId =

                (int) $memberProfile->membership_id;

        } else {

            $latestMembershipId = MemberProfile::withTrashed()

                ->whereNotNull('membership_id')

                ->max('membership_id');

            $membershipId = $latestMembershipId

                ? ((int) $latestMembershipId + 1)

                : 54101;

            /*

            |--------------------------------------------------------------------------

            | Final Availability Check

            |--------------------------------------------------------------------------

            |

            | Check active AND soft-deleted profiles because the database

            | unique constraint applies to both.

            |

            */

            while (

                MemberProfile::withTrashed()

                    ->where(

                        'membership_id',

                        $membershipId

                    )

                    ->exists()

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

            $membershipId.

            '.svg';

        $filePath =

            'member-qr/'.

            $fileName;

        Storage::disk(

            config('filesystems.default')

        )->put(

            $filePath,

            $qrImage

        );

        /*

        |--------------------------------------------------------------------------

        | Log Generated Membership ID

        |--------------------------------------------------------------------------

        */

        \Log::info(

            'ByteHub membership ID generated.',

            [

                'profile_id' => $memberProfile->id,

                'user_id' => $memberProfile->user_id,

                'previous_membership_id' => $memberProfile->membership_id,

                'latest_membership_id' => $latestMembershipId,

                'generated_membership_id' => $membershipId,

                'qr_token' => $qrToken,

            ]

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
