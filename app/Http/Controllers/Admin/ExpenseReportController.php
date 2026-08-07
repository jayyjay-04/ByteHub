<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExpenseReportController extends Controller
{
    public function generate(Request $request)
    {
        switch ($request->report_type) {

            /*
            |--------------------------------------------------------------------------
            | Expense Records Report
            |--------------------------------------------------------------------------
            */

            case 'expense-records':

                $query = Expense::with('creator.memberProfile');

                if ($request->status && $request->status !== 'all') {

                    $query->where(
                        'status',
                        $request->status
                    );

                }

                $expenses = $query
                    ->latest()
                    ->get();

                $pdf = Pdf::loadView(
                    'admin.reports.expense-records',
                    [
                        'expenses' => $expenses,
                        'status' => ucfirst(
                            $request->status ?? 'All'
                        ),
                    ]
                )->setPaper('a4', 'landscape');

                return $pdf->stream(
                    'Expense_Records_Report.pdf'
                );

                /*
                |--------------------------------------------------------------------------
                | Expense Summary Report
                |--------------------------------------------------------------------------
                */

            case 'expense-summary':

                $expenses = Expense::all();

                $categories = [
                    'Event',
                    'Equipment',
                    'Marketing',
                    'Transportation',
                    'Food',
                    'Printing',
                    'Miscellaneous',
                ];

                $categoryTotals = [];

                foreach ($categories as $category) {

                    $categoryTotals[$category] = $expenses
                        ->where('category', $category)
                        ->sum('amount');

                }

                $pdf = Pdf::loadView(
                    'admin.reports.expense-summary',
                    [
                        'totalExpenses' => $expenses->sum('amount'),

                        'approvedTotal' => $expenses
                            ->where('status', 'approved')
                            ->sum('amount'),

                        'pendingTotal' => $expenses
                            ->where('status', 'pending')
                            ->sum('amount'),

                        'rejectedTotal' => $expenses
                            ->where('status', 'rejected')
                            ->sum('amount'),

                        'categoryTotals' => $categoryTotals,

                        'expenseCount' => $expenses->count(),

                        'approvedCount' => $expenses
                            ->where('status', 'approved')
                            ->count(),

                        'pendingCount' => $expenses
                            ->where('status', 'pending')
                            ->count(),

                        'rejectedCount' => $expenses
                            ->where('status', 'rejected')
                            ->count(),
                    ]
                )->setPaper('a4', 'landscape');

                return $pdf->stream(
                    'Expense_Summary_Report.pdf'
                );
        }

        return back();
    }
}
