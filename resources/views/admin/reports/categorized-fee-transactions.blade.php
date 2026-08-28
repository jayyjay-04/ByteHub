<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Categorized Fee Transaction Report</title>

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

        /*
        |--------------------------------------------------------------------------
        | HEADER
        |--------------------------------------------------------------------------
        */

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
        | SECTION
        |--------------------------------------------------------------------------
        */

        .section-title {
            margin: 18px 0 8px;
            font-size: 12px;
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
            margin-bottom: 8px;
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
        | CATEGORY TOTAL
        |--------------------------------------------------------------------------
        */

        .category-total {
            text-align: right;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        /*
        |--------------------------------------------------------------------------
        | GRAND TOTAL
        |--------------------------------------------------------------------------
        */

        .grand-total {
            margin-top: 18px;
            border: 1px solid #999;
            padding: 8px 10px;
        }

        .grand-total-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .grand-total-value {
            font-size: 13px;
            font-weight: bold;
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
            Categorized Fee Transaction Report
        </h3>

        <p>
            Generated on {{ now()->format('F d, Y h:i A') }}
        </p>

    </div>


    @php

        $membership = $payments->where('fee_type', 'membership');

        $event = $payments->where('fee_type', 'event');

        $merchandise = $payments->where('fee_type', 'merchandise');

    @endphp


    <!-- MEMBERSHIP FEES -->

    <div class="section-title">
        Membership Fees
    </div>

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Membership ID</th>

                <th>Student No.</th>

                <th>Member</th>

                <th>Fee</th>

                <th>Amount</th>

                <th>Date Paid</th>

            </tr>

        </thead>

        <tbody>

            @forelse($membership as $payment)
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
                        {{ $payment->payment_title }}
                    </td>

                    <td class="text-center">
                        ₱{{ number_format($payment->amount, 2) }}
                    </td>

                    <td class="text-center">
                        {{ optional($payment->approved_at)->format('F d, Y') ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center">
                        No membership fee records found.
                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

    <div class="category-total">

        Total Membership Fees:
        ₱{{ number_format($membership->sum('amount'), 2) }}

    </div>


    <!-- EVENT FEES -->

    <div class="section-title">
        Event Fees
    </div>

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Membership ID</th>

                <th>Student No.</th>

                <th>Member</th>

                <th>Fee</th>

                <th>Amount</th>

                <th>Date Paid</th>

            </tr>

        </thead>

        <tbody>

            @forelse($event as $payment)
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
                        {{ $payment->payment_title }}
                    </td>

                    <td class="text-center">
                        ₱{{ number_format($payment->amount, 2) }}
                    </td>

                    <td class="text-center">
                        {{ optional($payment->approved_at)->format('F d, Y') ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center">
                        No event fee records found.
                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

    <div class="category-total">

        Total Event Fees:
        ₱{{ number_format($event->sum('amount'), 2) }}

    </div>


    <!-- MERCHANDISE FEES -->

    <div class="section-title">
        Merchandise Fees
    </div>

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Membership ID</th>

                <th>Student No.</th>

                <th>Member</th>

                <th>Fee</th>

                <th>Amount</th>

                <th>Date Paid</th>

            </tr>

        </thead>

        <tbody>

            @forelse($merchandise as $payment)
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
                        {{ $payment->payment_title }}
                    </td>

                    <td class="text-center">
                        ₱{{ number_format($payment->amount, 2) }}
                    </td>

                    <td class="text-center">
                        {{ optional($payment->approved_at)->format('F d, Y') ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center">
                        No merchandise fee records found.
                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

    <div class="category-total">

        Total Merchandise Fees:
        ₱{{ number_format($merchandise->sum('amount'), 2) }}

    </div>


    <!-- GRAND TOTAL -->

    <div class="grand-total">

        <div class="grand-total-title">
            Grand Total Collection
        </div>

        <div class="grand-total-value">

            ₱{{ number_format($payments->sum('amount'), 2) }}

        </div>

    </div>

</body>

</html>
