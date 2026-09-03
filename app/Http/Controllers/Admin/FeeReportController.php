<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\MembershipPayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FeeReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Generate Financial Report
    |--------------------------------------------------------------------------
    */

    public function generate(Request $request)
    {
        $this->authorizeFinancialReports();

        /*
        |--------------------------------------------------------------------------
        | Payment Records Report
        |--------------------------------------------------------------------------
        |
        | The report uses the exact filters currently available
        | in the Fee Payments table.
        |
        */

        if ($request->report_type === 'payments') {

            $query = MembershipPayment::with([
                'user.memberProfile',
                'fee',
                'approver.memberProfile',
            ]);

            /*
            |--------------------------------------------------------------------------
            | Search Member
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
                        )->orWhere(
                            'student_number',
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
            | Keep Same Default Ordering As Table
            |--------------------------------------------------------------------------
            */

            $payments = $query
                ->latest()
                ->get();

            /*
            |--------------------------------------------------------------------------
            | Applied Filters
            |--------------------------------------------------------------------------
            */

            $filters = [

                'search' => $request->search ?: 'All',

                'type' => match ($request->type) {

                    'membership' => 'Membership Fee',

                    'event' => 'Event Fee',

                    'merchandise' => 'Merchandise Fee',

                    default => 'All',

                },

                'status' => match ($request->status) {

                    'pending' => 'Pending',

                    'approved' => 'Verified',

                    'rejected' => 'Rejected',

                    default => 'All',

                },

            ];

            /*
            |--------------------------------------------------------------------------
            | Generate PDF
            |--------------------------------------------------------------------------
            */

            $pdf = Pdf::loadView(
                'admin.reports.member-payment-status',
                [
                    'payments' => $payments,
                    'filters' => $filters,
                ]
            )->setPaper(
                'a4',
                'landscape'
            );

            return $pdf->stream(
                'Fee_Payment_Report.pdf'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Expense Records Report
        |--------------------------------------------------------------------------
        |
        | The report uses the exact filters currently available
        | in the Expenses table.
        |
        */

        if ($request->report_type === 'expenses') {

            $query = Expense::with(
                'creator.memberProfile'
            );

            /*
            |--------------------------------------------------------------------------
            | Search Expense
            |--------------------------------------------------------------------------
            */

            if ($request->filled('search')) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {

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

            /*
            |--------------------------------------------------------------------------
            | Filter Expense Category
            |--------------------------------------------------------------------------
            */

            if ($request->filled('category')) {

                $query->where(
                    'category',
                    $request->category
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Filter Expense Status
            |--------------------------------------------------------------------------
            */

            if ($request->filled('status')) {

                $query->where(
                    'status',
                    $request->status
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Filter From Date
            |--------------------------------------------------------------------------
            */

            if ($request->filled('date_from')) {

                $query->whereDate(
                    'expense_date',
                    '>=',
                    $request->date_from
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Filter To Date
            |--------------------------------------------------------------------------
            */

            if ($request->filled('date_to')) {

                $query->whereDate(
                    'expense_date',
                    '<=',
                    $request->date_to
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Keep Same Default Ordering As Table
            |--------------------------------------------------------------------------
            */

            $expenses = $query
                ->latest('expense_date')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | Applied Filters
            |--------------------------------------------------------------------------
            */

            $filters = [

                'search' => $request->search ?: 'All',

                'category' => $request->category ?: 'All',

                'status' => match ($request->status) {

                    'pending' => 'Pending',

                    'approved' => 'Approved',

                    'rejected' => 'Rejected',

                    default => 'All',

                },

                'date_from' => $request->date_from
                    ? Carbon::parse(
                        $request->date_from
                    )->format('F d, Y')
                    : 'All',

                'date_to' => $request->date_to
                    ? Carbon::parse(
                        $request->date_to
                    )->format('F d, Y')
                    : 'All',

            ];

            /*
            |--------------------------------------------------------------------------
            | Generate PDF
            |--------------------------------------------------------------------------
            */

            $pdf = Pdf::loadView(
                'admin.reports.expense-records',
                [
                    'expenses' => $expenses,
                    'filters' => $filters,
                ]
            )->setPaper(
                'a4',
                'landscape'
            );

            return $pdf->stream(
                'Expense_Records_Report.pdf'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Categorized Fee Transaction Report
        |--------------------------------------------------------------------------
        */

        if (
            $request->report_type ===
            'categorized-transactions'
        ) {

            $payments = MembershipPayment::with([
                'user.memberProfile',
                'fee',
            ])
                ->where(
                    'payment_status',
                    'approved'
                )
                ->orderBy(
                    'fee_type'
                )
                ->get();

            $pdf = Pdf::loadView(
                'admin.reports.categorized-fee-transactions',
                [
                    'payments' => $payments,
                ]
            )->setPaper(
                'a4',
                'landscape'
            );

            return $pdf->stream(
                'Categorized_Fee_Transaction_Report.pdf'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Financial Summary Report
        |--------------------------------------------------------------------------
        */

        if (
            $request->report_type ===
            'financial-summary'
        ) {

            $approvedPayments =
                MembershipPayment::where(
                    'payment_status',
                    'approved'
                );

            $membershipTotal =
                (clone $approvedPayments)
                    ->where(
                        'fee_type',
                        'membership'
                    )
                    ->sum('amount');

            $eventTotal =
                (clone $approvedPayments)
                    ->where(
                        'fee_type',
                        'event'
                    )
                    ->sum('amount');

            $merchandiseTotal =
                (clone $approvedPayments)
                    ->where(
                        'fee_type',
                        'merchandise'
                    )
                    ->sum('amount');

            $expensesTotal =
                Expense::sum('amount');

            $totalCollected =
                $membershipTotal +
                $eventTotal +
                $merchandiseTotal;

            $pdf = Pdf::loadView(
                'admin.reports.financial-summary',
                [
                    'membershipTotal' => $membershipTotal,

                    'eventTotal' => $eventTotal,

                    'merchandiseTotal' => $merchandiseTotal,

                    'totalCollected' => $totalCollected,

                    'expensesTotal' => $expensesTotal,

                    'remainingBalance' => $totalCollected -
                        $expensesTotal,

                    'approvedCount' => MembershipPayment::where(
                        'payment_status',
                        'approved'
                    )->count(),

                    'pendingCount' => MembershipPayment::where(
                        'payment_status',
                        'pending'
                    )->count(),

                    'rejectedCount' => MembershipPayment::where(
                        'payment_status',
                        'rejected'
                    )->count(),

                    'expenseCount' => Expense::count(),
                ]
            )->setPaper(
                'a4',
                'landscape'
            );

            return $pdf->stream(
                'Financial_Summary_Report.pdf'
            );
        }

        return back();
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Financial Reports
    |--------------------------------------------------------------------------
    |
    | Admin, President and Treasurer can generate financial reports.
    |
    */

    private function authorizeFinancialReports(): void
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'admin') {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | President / Treasurer
        |--------------------------------------------------------------------------
        */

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
}
