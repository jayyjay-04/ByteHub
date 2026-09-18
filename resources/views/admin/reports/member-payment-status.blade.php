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
            padding: 3px 8px 3px 0;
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

        .payment-table {
            width: 100%;
            border-collapse: collapse;
        }

        .payment-table th,
        .payment-table td {
            border: 1px solid #444;
            padding: 6px;
            font-size: 9px;
            vertical-align: middle;
        }

        .payment-table th {
            background: #e5e7eb;
            font-weight: bold;
            text-align: center;
        }

        .payment-table td {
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
            margin-top: 10px;
            text-align: right;
            font-size: 10px;
        }

        .summary p {
            margin-bottom: 3px;
        }

        .summary strong {
            font-weight: bold;
        }
    </style>

</head>

<body>


    <!-- ===================================================== -->
    <!-- HEADER -->
    <!-- ===================================================== -->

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


    <!-- ===================================================== -->
    <!-- APPLIED FILTERS -->
    <!-- ===================================================== -->

    <div class="filters">

        <div class="filters-title">
            Applied Filters
        </div>


        <table class="filter-table">

            <!-- ROW 1 -->

            <tr>

                <!-- SEARCH -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Search
                    </span>

                    <span class="filter-value">

                        {{ request('payment_search') ?: 'All' }}

                    </span>

                </td>


                <!-- YEAR -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Year
                    </span>

                    <span class="filter-value">

                        {{ request('payment_year') ?: 'All Years' }}

                    </span>

                </td>


                <!-- SECTION -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Section
                    </span>

                    <span class="filter-value">

                        @if (request('payment_section'))
                            Section {{ request('payment_section') }}
                        @else
                            All Sections
                        @endif

                    </span>

                </td>


                <!-- FEE TYPE -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Fee Type
                    </span>

                    <span class="filter-value">

                        @php

                            $reportType = request('payment_type');

                            $reportTypeLabel = match ($reportType) {
                                'membership' => 'Membership Fee',
                                'event' => 'Event Fee',
                                'merchandise' => 'Merchandise Fee',
                                default => $reportType ? ucwords(str_replace('_', ' ', $reportType)) : 'All Types',
                            };

                        @endphp

                        {{ $reportTypeLabel }}

                    </span>

                </td>


                <!-- PAYMENT METHOD -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Payment Method
                    </span>

                    <span class="filter-value">

                        @php

                            $reportMethod = strtolower(request('payment_method', ''));

                            $reportMethodLabel = match ($reportMethod) {
                                'online' => 'Online',
                                'cash' => 'Cash',
                                default => 'All Methods',
                            };

                        @endphp

                        {{ $reportMethodLabel }}

                    </span>

                </td>

            </tr>


            <!-- ROW 2 -->

            <tr>

                <!-- STATUS -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Status
                    </span>

                    <span class="filter-value">

                        @php

                            $reportStatus = request('payment_status');

                            $reportStatusLabel = match ($reportStatus) {
                                'pending' => 'Pending',
                                'approved' => 'Verified',
                                'rejected' => 'Rejected',
                                default => $reportStatus
                                    ? ucfirst(str_replace('_', ' ', $reportStatus))
                                    : 'All Status',
                            };

                        @endphp

                        {{ $reportStatusLabel }}

                    </span>

                </td>


                <!-- MIN AMOUNT -->

                <td>

                    <span class="filter-label">
                        Minimum Amount
                    </span>

                    <span class="filter-value">

                        @if (request('payment_amount_min') !== null && request('payment_amount_min') !== '')
                            ₱{{ number_format((float) request('payment_amount_min'), 2) }}
                        @else
                            No Minimum
                        @endif

                    </span>

                </td>


                <!-- MAX AMOUNT -->

                <td>

                    <span class="filter-label">
                        Maximum Amount
                    </span>

                    <span class="filter-value">

                        @if (request('payment_amount_max') !== null && request('payment_amount_max') !== '')
                            ₱{{ number_format((float) request('payment_amount_max'), 2) }}
                        @else
                            No Maximum
                        @endif

                    </span>

                </td>


                <!-- DATE FROM -->

                <td>

                    <span class="filter-label">
                        Submitted From
                    </span>

                    <span class="filter-value">

                        @if (request('payment_date_from'))
                            {{ \Carbon\Carbon::parse(request('payment_date_from'))->format('F d, Y') }}
                        @else
                            No Start Date
                        @endif

                    </span>

                </td>


                <!-- DATE TO -->

                <td>

                    <span class="filter-label">
                        Submitted To
                    </span>

                    <span class="filter-value">

                        @if (request('payment_date_to'))
                            {{ \Carbon\Carbon::parse(request('payment_date_to'))->format('F d, Y') }}
                        @else
                            No End Date
                        @endif

                    </span>

                </td>

            </tr>


            <!-- ROW 3 -->

            <tr>

                <!-- SORT -->

                <td>

                    <span class="filter-label">
                        Sort
                    </span>

                    <span class="filter-value">

                        @switch(request('payment_sort'))
                            @case('oldest')
                                Oldest
                            @break

                            @case('amount_desc')
                                Amount High-Low
                            @break

                            @case('amount_asc')
                                Amount Low-High
                            @break

                            @default
                                Newest
                        @endswitch

                    </span>

                </td>

                <td></td>

                <td></td>

                <td></td>

                <td></td>

            </tr>

        </table>

    </div>


    <!-- ===================================================== -->
    <!-- PAYMENT TABLE -->
    <!-- ===================================================== -->

    <table class="payment-table">

        <thead>

            <tr>

                <th style="width: 5%;">
                    #
                </th>

                <th style="width: 23%;">
                    Member
                </th>

                <th style="width: 10%;">
                    Year
                </th>

                <th style="width: 8%;">
                    Section
                </th>

                <th style="width: 15%;">
                    Fee Type
                </th>

                <th style="width: 12%;">
                    Payment Method
                </th>

                <th style="width: 11%;">
                    Amount
                </th>

                <th style="width: 10%;">
                    Date Submitted
                </th>

                <th style="width: 8%;">
                    Status
                </th>

            </tr>

        </thead>


        <tbody>

            @forelse($payments as $payment)

                @php

                    $profile = $payment->user?->memberProfile;

                    $memberName = trim(($profile?->first_name ?? '') . ' ' . ($profile?->last_name ?? ''));

                    $feeTypeLabel = match ($payment->fee_type) {
                        'membership' => 'Membership Fee',

                        'event' => 'Event Fee',

                        'merchandise' => 'Merchandise Fee',

                        default => ucwords(str_replace('_', ' ', $payment->fee_type)),
                    };

                    $paymentMethodLabel = match (strtolower($payment->payment_method ?? '')) {
                        'online' => 'Online',

                        'cash' => 'Cash',

                        default => $payment->payment_method ? ucfirst($payment->payment_method) : 'N/A',
                    };
                @endphp


                <tr>

                    <!-- NUMBER -->

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>


                    <!-- MEMBER -->

                    <td>

                        {{ $memberName ?: 'N/A' }}

                        <br>

                        <span style="font-size: 8px; color: #666;">

                            {{ $profile?->student_number ?? 'N/A' }}

                        </span>

                    </td>


                    <!-- YEAR -->

                    <td class="text-center">

                        {{ $profile?->year_level ?? 'N/A' }}

                    </td>


                    <!-- SECTION -->

                    <td class="text-center">

                        {{ $profile?->section ?? 'N/A' }}

                    </td>


                    <!-- FEE TYPE -->

                    <td>

                        {{ $feeTypeLabel }}

                    </td>


                    <!-- PAYMENT METHOD -->

                    <td class="text-center">

                        {{ $paymentMethodLabel }}

                    </td>


                    <!-- AMOUNT -->

                    <td class="text-center">

                        ₱{{ number_format($payment->amount, 2) }}

                    </td>


                    <!-- DATE SUBMITTED -->

                    <td class="text-center">

                        @if ($payment->created_at)
                            {{ $payment->created_at->format('F d, Y') }}
                        @else
                            N/A
                        @endif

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
                            {{ ucfirst(str_replace('_', ' ', $payment->payment_status)) }}
                        @endif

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


    <!-- ===================================================== -->
    <!-- SUMMARY -->
    <!-- ===================================================== -->

    <div class="summary">

        <p>

            Total Records:

            <strong>
                {{ $payments->count() }}
            </strong>

        </p>

        <p>

            Total Amount:

            <strong>
                ₱{{ number_format($payments->sum('amount'), 2) }}
            </strong>

        </p>

    </div>


</body>

</html>
