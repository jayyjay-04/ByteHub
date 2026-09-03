<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpenseReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Generate Expense Report
    |--------------------------------------------------------------------------
    */

    public function generate(Request $request)
    {
        $this->authorizeExpenseReports();

        /*
        |--------------------------------------------------------------------------
        | Expense Records Report
        |--------------------------------------------------------------------------
        |
        | Uses the exact filters currently applied to the Expenses table.
        |
        */

        if ($request->report_type === 'expenses') {

            $query = Expense::with([
                'creator.memberProfile',
            ]);

            /*
            |--------------------------------------------------------------------------
            | Search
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
            | Category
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
            | Status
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
            | Date From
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
            | Date To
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
            | Get Filtered Expenses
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

                    'approved' => 'Approved',

                    'pending' => 'Pending',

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
        | Expense Summary Report
        |--------------------------------------------------------------------------
        */

        if (
            $request->report_type ===
            'expense-summary'
        ) {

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

                $categoryTotals[$category] =
                    $expenses
                        ->where(
                            'category',
                            $category
                        )
                        ->sum('amount');
            }

            $pdf = Pdf::loadView(
                'admin.reports.expense-summary',
                [
                    'totalExpenses' => $expenses->sum('amount'),

                    'approvedTotal' => $expenses
                        ->where(
                            'status',
                            'approved'
                        )
                        ->sum('amount'),

                    'pendingTotal' => $expenses
                        ->where(
                            'status',
                            'pending'
                        )
                        ->sum('amount'),

                    'rejectedTotal' => $expenses
                        ->where(
                            'status',
                            'rejected'
                        )
                        ->sum('amount'),

                    'categoryTotals' => $categoryTotals,

                    'expenseCount' => $expenses->count(),

                    'approvedCount' => $expenses
                        ->where(
                            'status',
                            'approved'
                        )
                        ->count(),

                    'pendingCount' => $expenses
                        ->where(
                            'status',
                            'pending'
                        )
                        ->count(),

                    'rejectedCount' => $expenses
                        ->where(
                            'status',
                            'rejected'
                        )
                        ->count(),
                ]
            )->setPaper(
                'a4',
                'landscape'
            );

            return $pdf->stream(
                'Expense_Summary_Report.pdf'
            );
        }

        return back();
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Expense Reports
    |--------------------------------------------------------------------------
    |
    | Admin, President and Treasurer can generate
    | expense reports.
    |
    */

    private function authorizeExpenseReports(): void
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
