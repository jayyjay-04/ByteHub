<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Expense Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        h2,
        h3,
        p {
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 18px;
        }

        .header h2 {
            font-size: 18px;
        }

        .header h3 {
            font-size: 15px;
            margin-top: 4px;
        }

        .header p {
            margin-top: 6px;
            font-size: 10px;
        }

        /*
        |--------------------------------------------------------------------------
        | APPLIED FILTERS
        |--------------------------------------------------------------------------
        */

        .filters {
            border: 1px solid #999;
            padding: 8px 10px;
            margin-bottom: 15px;
        }

        .filters-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .filter-row {
            width: 100%;
        }

        .filter {
            display: inline-block;
            width: 18%;
            margin-right: 1%;
            vertical-align: top;
        }

        .filter-label {
            font-size: 8px;
            color: #666;
            margin-bottom: 2px;
        }

        .filter-value {
            font-size: 9px;
            font-weight: bold;
        }

        /*
        |--------------------------------------------------------------------------
        | TABLE
        |--------------------------------------------------------------------------
        */

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            font-size: 9px;
            vertical-align: middle;
        }

        th {
            background: #e5e7eb;
            font-weight: bold;
            text-align: center;
        }

        td {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        /*
        |--------------------------------------------------------------------------
        | SUMMARY
        |--------------------------------------------------------------------------
        */

        .summary {
            margin-top: 10px;
            font-size: 10px;
            text-align: right;
        }
    </style>

</head>

<body>

    <!-- HEADER -->

    <div class="header">

        <h2>
            CS-BYTE Organization
        </h2>

        <h3>
            Expense Report
        </h3>

        <p>
            As of {{ now()->format('F d, Y h:i A') }}
        </p>

    </div>


    <!-- APPLIED FILTERS -->

    <div class="filters">

        <div class="filters-title">
            Applied Filters
        </div>

        <div class="filter-row">

            <!-- SEARCH -->

            <div class="filter">

                <div class="filter-label">
                    Search
                </div>

                <div class="filter-value">
                    {{ $filters['search'] ?? 'All' }}
                </div>

            </div>


            <!-- CATEGORY -->

            <div class="filter">

                <div class="filter-label">
                    Category
                </div>

                <div class="filter-value">
                    {{ $filters['category'] ?? 'All' }}
                </div>

            </div>


            <!-- STATUS -->

            <div class="filter">

                <div class="filter-label">
                    Status
                </div>

                <div class="filter-value">
                    {{ $filters['status'] ?? 'All' }}
                </div>

            </div>


            <!-- FROM DATE -->

            <div class="filter">

                <div class="filter-label">
                    From Date
                </div>

                <div class="filter-value">
                    {{ $filters['date_from'] ?? 'All' }}
                </div>

            </div>


            <!-- TO DATE -->

            <div class="filter">

                <div class="filter-label">
                    To Date
                </div>

                <div class="filter-value">
                    {{ $filters['date_to'] ?? 'All' }}
                </div>

            </div>

        </div>

    </div>


    <!-- EXPENSE TABLE -->

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Date</th>

                <th>Title</th>

                <th>Description</th>

                <th>Category</th>

                <th>Amount</th>

                <th>Recorded By</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @forelse($expenses as $expense)
                <tr>

                    <!-- NUMBER -->

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>


                    <!-- DATE -->

                    <td class="text-center">

                        {{ \Carbon\Carbon::parse($expense->expense_date)->format('F d, Y') }}

                    </td>


                    <!-- TITLE -->

                    <td>

                        {{ $expense->title }}

                    </td>


                    <!-- DESCRIPTION -->

                    <td>

                        {{ $expense->description }}

                    </td>


                    <!-- CATEGORY -->

                    <td>

                        {{ $expense->category }}

                    </td>


                    <!-- AMOUNT -->

                    <td class="text-center">

                        ₱{{ number_format($expense->amount, 2) }}

                    </td>


                    <!-- RECORDED BY -->

                    <td>

                        {{ $expense->creator?->memberProfile?->first_name ?? '' }}

                        {{ $expense->creator?->memberProfile?->last_name ?? '' }}

                    </td>


                    <!-- STATUS -->

                    <td class="text-center">

                        {{ ucfirst($expense->status) }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center">

                        No expenses found matching the selected filters.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>


    <!-- SUMMARY -->

    <div class="summary">

        Total Records:

        <strong>
            {{ $expenses->count() }}
        </strong>

    </div>

</body>

</html>
