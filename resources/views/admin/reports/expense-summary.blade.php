<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Expense Summary Report</title>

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
            margin-bottom: 20px;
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
            font-size: 11px;
        }

        .section-title {
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 13px;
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
        }

        th {
            background: #e5e7eb;
            text-align: center;
        }

        td:last-child {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>CS-BYTE Organization</h2>

        <h3>Expense Summary Report</h3>

        <p>

            Generated on {{ now()->format('F d, Y h:i A') }}

        </p>

    </div>

    <div class="section-title">

        Expense Summary

    </div>

    <table>

        <thead>

            <tr>

                <th>Description</th>

                <th>Amount</th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>Total Expenses</td>

                <td>₱{{ number_format($totalExpenses, 2) }}</td>

            </tr>

            <tr>

                <td>Approved Expenses</td>

                <td>₱{{ number_format($approvedTotal, 2) }}</td>

            </tr>

            <tr>

                <td>Pending Expenses</td>

                <td>₱{{ number_format($pendingTotal, 2) }}</td>

            </tr>

            <tr>

                <td>Rejected Expenses</td>

                <td>₱{{ number_format($rejectedTotal, 2) }}</td>

            </tr>

        </tbody>

    </table>

    <div class="section-title">

        Expense Category Breakdown

    </div>

    <table>

        <thead>

            <tr>

                <th>Category</th>

                <th>Total Amount</th>

            </tr>

        </thead>

        <tbody>

            @foreach ($categoryTotals as $category => $total)
                <tr>

                    <td>{{ $category }}</td>

                    <td>₱{{ number_format($total, 2) }}</td>

                </tr>
            @endforeach

        </tbody>

    </table>

    <div class="section-title">

        Expense Statistics

    </div>

    <table>

        <thead>

            <tr>

                <th>Item</th>

                <th>Count</th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>Total Expense Records</td>

                <td>{{ $expenseCount }}</td>

            </tr>

            <tr>

                <td>Approved Expenses</td>

                <td>{{ $approvedCount }}</td>

            </tr>

            <tr>

                <td>Pending Expenses</td>

                <td>{{ $pendingCount }}</td>

            </tr>

            <tr>

                <td>Rejected Expenses</td>

                <td>{{ $rejectedCount }}</td>

            </tr>

        </tbody>

    </table>

</body>

</html>
