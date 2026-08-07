<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Expense Records Report</title>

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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            font-size: 10px;
        }

        th {
            background: #e5e7eb;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>CS-BYTE Organization</h2>

        <h3>Expense Records Report</h3>

        <p>

            Status:
            {{ $status }}

        </p>

        <p>

            Generated on {{ now()->format('F d, Y h:i A') }}

        </p>

    </div>

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Date</th>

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

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>

                    <td class="text-center">

                        {{ \Carbon\Carbon::parse($expense->expense_date)->format('F d, Y') }}

                    </td>

                    <td>

                        {{ $expense->description }}

                    </td>

                    <td>

                        {{ $expense->category }}

                    </td>

                    <td class="text-center">

                        ₱{{ number_format($expense->amount, 2) }}

                    </td>

                    <td>

                        {{ $expense->creator->memberProfile->fullName() ?? '-' }}

                    </td>

                    <td class="text-center">

                        {{ ucfirst($expense->status) }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center">

                        No expense records found.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

</body>

</html>
