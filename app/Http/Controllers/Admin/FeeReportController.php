<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\MembershipPayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class FeeReportController extends Controller
{
    public function generate(Request $request)
    {
        switch ($request->report_type) {

            /*
            |--------------------------------------------------------------------------
            | Member Payment Status Report
            |--------------------------------------------------------------------------
            */

            case 'payment-status':

                $query = MembershipPayment::with([
                    'user.memberProfile',
                    'fee',
                ]);

                if ($request->payment_status === 'paid') {

                    $query->where('payment_status', 'approved');

                } elseif ($request->payment_status === 'unpaid') {

                    $query->where('payment_status', 'pending');

                }

                $payments = $query->orderBy('created_at', 'desc')->get();

                $pdf = Pdf::loadView(
                    'admin.reports.member-payment-status',
                    [
                        'payments' => $payments,
                        'paymentStatus' => ucfirst(
                            $request->payment_status ?? 'All'
                        ),
                    ]
                )->setPaper('a4', 'landscape');

                return $pdf->stream('Member_Payment_Status_Report.pdf');

            /*
            |--------------------------------------------------------------------------
            | Categorized Fee Transaction Report
            |--------------------------------------------------------------------------
            */

            case 'categorized-transactions':

                $payments = MembershipPayment::with([
                    'user.memberProfile',
                    'fee',
                ])
                    ->where('payment_status', 'approved')
                    ->orderBy('fee_type')
                    ->get();

                $pdf = Pdf::loadView(
                    'admin.reports.categorized-fee-transactions',
                    [
                        'payments' => $payments,
                    ]
                )->setPaper('a4', 'landscape');

                return $pdf->stream('Categorized_Fee_Transaction_Report.pdf');

            /*
            |--------------------------------------------------------------------------
            | Financial Summary Report
            |--------------------------------------------------------------------------
            */

            case 'financial-summary':

                $approvedPayments = MembershipPayment::where(
                    'payment_status',
                    'approved'
                );

                $membershipTotal = (clone $approvedPayments)
                    ->where('fee_type', 'membership')
                    ->sum('amount');

                $eventTotal = (clone $approvedPayments)
                    ->where('fee_type', 'event')
                    ->sum('amount');

                $merchandiseTotal = (clone $approvedPayments)
                    ->where('fee_type', 'merchandise')
                    ->sum('amount');

                $expensesTotal = Expense::sum('amount');

                $pdf = Pdf::loadView(
                    'admin.reports.financial-summary',
                    [
                        'membershipTotal' => $membershipTotal,
                        'eventTotal' => $eventTotal,
                        'merchandiseTotal' => $merchandiseTotal,
                        'totalCollected' =>
                            $membershipTotal +
                            $eventTotal +
                            $merchandiseTotal,
                        'expensesTotal' => $expensesTotal,
                        'remainingBalance' =>
                            ($membershipTotal +
                                $eventTotal +
                                $merchandiseTotal) -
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
                )->setPaper('a4', 'landscape');

                return $pdf->stream('Financial_Summary_Report.pdf');
        }

        return back();
    }
}