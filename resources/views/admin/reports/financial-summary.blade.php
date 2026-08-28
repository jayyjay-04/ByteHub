<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Financial Summary Report</title>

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
        | SUMMARY SECTION
        |--------------------------------------------------------------------------
        */

        .section-title {
            margin: 18px 0 8px;
            font-size: 12px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 7px;
            font-size: 10px;
            vertical-align: middle;
        }

        th {
            background: #e5e7eb;
            font-weight: bold;
            text-align: center;
        }

        td:last-child {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        /*
        |--------------------------------------------------------------------------
        | REPORT SUMMARY
        |--------------------------------------------------------------------------
        */

        .summary {
            margin-top: 10px;
            border: 1px solid #999;
            padding: 8px 10px;
        }

        .summary-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .summary-row {
            width: 100%;
        }

        .summary-item {
            display: inline-block;
            width: 23%;
            margin-right: 1%;
            vertical-align: top;
        }

        .summary-label {
            font-size: 8px;
            color: #666;
            margin-bottom: 2px;
        }

        .summary-value {
            font-size: 10px;
            font-weight: bold;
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
            Financial Summary Report
        </h3>

        <p>
            Generated on {{ now()->format('F d, Y h:i A') }}
        </p>

    </div>


    <!-- FINANCIAL SUMMARY -->

    <div class="section-title">

        Financial Summary

    </div>

    <table>

        <thead>

            <tr>

                <th>
                    Description
                </th>

                <th>
                    Amount
                </th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>
                    Membership Fee Collections
                </td>

                <td>
                    ₱{{ number_format($membershipTotal, 2) }}
                </td>

            </tr>

            <tr>

                <td>
                    Event Fee Collections
                </td>

                <td>
                    ₱{{ number_format($eventTotal, 2) }}
                </td>

            </tr>

            <tr>

                <td>
                    Merchandise Fee Collections
                </td>

                <td>
                    ₱{{ number_format($merchandiseTotal, 2) }}
                </td>

            </tr>

            <tr class="bold">

                <td>
                    Total Collected Funds
                </td>

                <td>
                    ₱{{ number_format($totalCollected, 2) }}
                </td>

            </tr>

            <tr>

                <td>
                    Total Expenses
                </td>

                <td>
                    ₱{{ number_format($expensesTotal, 2) }}
                </td>

            </tr>

            <tr class="bold">

                <td>
                    Remaining Balance
                </td>

                <td>
                    ₱{{ number_format($remainingBalance, 2) }}
                </td>

            </tr>

        </tbody>

    </table>


    <!-- PAYMENT STATISTICS -->

    <div class="section-title">

        Payment Statistics

    </div>

    <table>

        <thead>

            <tr>

                <th>
                    Item
                </th>

                <th>
                    Count
                </th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>
                    Approved Payments
                </td>

                <td>
                    {{ $approvedCount }}
                </td>

            </tr>

            <tr>

                <td>
                    Pending Payments
                </td>

                <td>
                    {{ $pendingCount }}
                </td>

            </tr>

            <tr>

                <td>
                    Rejected Payments
                </td>

                <td>
                    {{ $rejectedCount }}
                </td>

            </tr>

            <tr>

                <td>
                    Expense Records
                </td>

                <td>
                    {{ $expenseCount }}
                </td>

            </tr>

        </tbody>

    </table>


    <!-- KEY TOTALS -->

    <div class="summary">

        <div class="summary-title">
            Report Totals
        </div>

        <div class="summary-row">

            <div class="summary-item">

                <div class="summary-label">
                    Total Collected
                </div>

                <div class="summary-value">
                    ₱{{ number_format($totalCollected, 2) }}
                </div>

            </div>

            <div class="summary-item">

                <div class="summary-label">
                    Total Expenses
                </div>

                <div class="summary-value">
                    ₱{{ number_format($expensesTotal, 2) }}
                </div>

            </div>

            <div class="summary-item">

                <div class="summary-label">
                    Remaining Balance
                </div>

                <div class="summary-value">
                    ₱{{ number_format($remainingBalance, 2) }}
                </div>

            </div>

            <div class="summary-item">

                <div class="summary-label">
                    Payment Records
                </div>

                <div class="summary-value">
                    {{ $approvedCount + $pendingCount + $rejectedCount }}
                </div>

            </div>

        </div>

    </div>

</body>

</html>
