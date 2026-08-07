<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Member Payment Status Report</title>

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
    </style>

</head>

<body>

    <div class="header">

        <h2>CS-BYTE Organization</h2>

        <h3>Member Payment Status Report</h3>

        <p>

            Payment Status:
            {{ $paymentStatus }}

        </p>

        <p>

            Generated on {{ now()->format('F d, Y h:i A') }}

        </p>

    </div>

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Membership ID</th>

                <th>Student No.</th>

                <th>Full Name</th>

                <th>Fee Type</th>

                <th>Fee</th>

                <th>Amount</th>

                <th>Status</th>

                <th>Date Paid</th>

            </tr>

        </thead>

        <tbody>

            @forelse($payments as $payment)
                <tr>

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $payment->user->memberProfile->membership_id ?? '-' }}

                    </td>

                    <td>

                        {{ $payment->user->memberProfile->student_number ?? '-' }}

                    </td>

                    <td>

                        {{ $payment->user->memberProfile->last_name ?? '' }},
                        {{ $payment->user->memberProfile->first_name ?? '' }}

                    </td>

                    <td>

                        {{ ucfirst($payment->fee_type) }}

                    </td>

                    <td>

                        {{ $payment->payment_title }}

                    </td>

                    <td class="text-center">

                        ₱{{ number_format($payment->amount, 2) }}

                    </td>

                    <td class="text-center">

                        {{ ucfirst($payment->payment_status) }}

                    </td>

                    <td class="text-center">

                        {{ $payment->approved_at ? $payment->approved_at->format('F d, Y') : '-' }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="9" class="text-center">

                        No payment records found.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

</body>

</html>
