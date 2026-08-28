<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Fee Payment Report</title>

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
        | Applied Filters
        |--------------------------------------------------------------------------
        */

        .filters {
            width: 100%;
            border: 1px solid #999;
            margin-bottom: 14px;
            padding: 8px;
        }

        .filters-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .filter-table {
            width: 100%;
            border-collapse: collapse;
        }

        .filter-table td {
            border: none;
            padding: 2px 8px 2px 0;
            vertical-align: top;
            font-size: 9px;
        }

        .filter-label {
            color: #666;
            display: block;
            margin-bottom: 2px;
        }

        .filter-value {
            font-weight: bold;
            color: #222;
        }

        /*
        |--------------------------------------------------------------------------
        | Payment Table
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

        /*
        |--------------------------------------------------------------------------
        | Footer Summary
        |--------------------------------------------------------------------------
        */

        .summary {
            margin-top: 8px;
            text-align: right;
            font-size: 10px;
        }

        .summary strong {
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
            Fee Payment Report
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

        <table class="filter-table">

            <tr>

                <td>

                    <span class="filter-label">
                        Search
                    </span>

                    <span class="filter-value">
                        {{ $filters['search'] ?? 'All' }}
                    </span>

                </td>

                <td>

                    <span class="filter-label">
                        Fee Type
                    </span>

                    <span class="filter-value">
                        {{ $filters['type'] ?? 'All' }}
                    </span>

                </td>

                <td>

                    <span class="filter-label">
                        Status
                    </span>

                    <span class="filter-value">
                        {{ $filters['status'] ?? 'All' }}
                    </span>

                </td>

            </tr>

        </table>

    </div>


    <!-- PAYMENT TABLE -->

    <table>

        <thead>

            <tr>

                <th style="width: 5%;">
                    #
                </th>

                <th style="width: 27%;">
                    Member
                </th>

                <th style="width: 18%;">
                    Fee Type
                </th>

                <th style="width: 15%;">
                    Amount
                </th>

                <th style="width: 20%;">
                    Date Submitted
                </th>

                <th style="width: 15%;">
                    Status
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($payments as $payment)
                <tr>

                    <!-- NUMBER -->

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>


                    <!-- MEMBER -->

                    <td>

                        {{ $payment->user->memberProfile->first_name ?? '' }}
                        {{ $payment->user->memberProfile->last_name ?? '' }}

                        <br>

                        <span style="font-size: 9px; color: #666;">

                            {{ $payment->user->memberProfile->student_number ?? 'N/A' }}

                        </span>

                    </td>


                    <!-- FEE TYPE -->

                    <td>

                        @switch($payment->fee_type)
                            @case('membership')
                                Membership Fee
                            @break

                            @case('event')
                                Event Fee
                            @break

                            @case('merchandise')
                                Merchandise Fee
                            @break

                            @default
                                {{ ucfirst(str_replace('_', ' ', $payment->fee_type)) }}
                        @endswitch

                    </td>


                    <!-- AMOUNT -->

                    <td>

                        ₱{{ number_format($payment->amount, 2) }}

                    </td>


                    <!-- DATE SUBMITTED -->

                    <td class="text-center">

                        {{ $payment->created_at->format('F d, Y') }}

                    </td>


                    <!-- STATUS -->

                    <td class="text-center">

                        @if ($payment->payment_status === 'pending')
                            Pending
                        @elseif ($payment->payment_status === 'approved')
                            Verified
                        @elseif ($payment->payment_status === 'rejected')
                            Rejected
                        @else
                            {{ ucfirst($payment->payment_status) }}
                        @endif

                    </td>

                </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">

                            No payment records found.

                        </td>

                    </tr>
                @endforelse

            </tbody>

        </table>


        <!-- TOTAL RECORDS -->

        <div class="summary">

            Total Records:
            <strong>{{ $payments->count() }}</strong>

        </div>

    </body>

    </html>
