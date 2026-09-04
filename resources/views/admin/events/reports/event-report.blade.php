<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>
        {{ $type === 'attendance' ? 'Event Attendance Report' : 'Event Participant List' }}
    </title>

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

        .details {
            border: 1px solid #999;
            padding: 8px 10px;
            margin-bottom: 15px;
        }

        .details-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .details-row {
            width: 100%;
        }

        .detail {
            display: inline-block;
            width: 22%;
            margin-right: 2%;
            vertical-align: top;
        }

        .detail-label {
            font-size: 8px;
            color: #666;
            margin-bottom: 2px;
        }

        .detail-value {
            font-size: 9px;
            font-weight: bold;
        }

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

        .summary {
            margin-top: 12px;
            font-size: 10px;
            text-align: right;
        }

        .summary p {
            margin-bottom: 3px;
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
            {{ $type === 'attendance' ? 'Event Attendance Report' : 'Event Participant List' }}
        </h3>

        <p>
            As of {{ now()->format('F d, Y h:i A') }}
        </p>

    </div>


    <!-- EVENT DETAILS -->

    <div class="details">

        <div class="details-title">
            Event Details
        </div>

        <div class="details-row">


            <!-- EVENT -->

            <div class="detail">

                <div class="detail-label">
                    Event
                </div>

                <div class="detail-value">
                    {{ $event->title }}
                </div>

            </div>


            <!-- DATE -->

            <div class="detail">

                <div class="detail-label">
                    Date
                </div>

                <div class="detail-value">

                    {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}

                </div>

            </div>


            <!-- VENUE -->

            <div class="detail">

                <div class="detail-label">
                    Venue
                </div>

                <div class="detail-value">
                    {{ $event->venue }}
                </div>

            </div>


            <!-- EVENT FEE -->

            <div class="detail">

                <div class="detail-label">
                    Event Fee
                </div>

                <div class="detail-value">

                    @if ($event->event_fee && $event->event_fee > 0)
                        ₱{{ number_format($event->event_fee, 2) }}
                    @else
                        Free
                    @endif

                </div>

            </div>


        </div>

    </div>


    <!-- APPLIED FILTERS -->

    <div class="filters">

        <div class="filters-title">
            Applied Filters
        </div>

        <div class="filter-row">


            <!-- YEAR -->

            <div class="filter">

                <div class="filter-label">
                    Year Level
                </div>

                <div class="filter-value">

                    {{ request('year_level') ?: 'All Years' }}

                </div>

            </div>


            <!-- SECTION -->

            <div class="filter">

                <div class="filter-label">
                    Section
                </div>

                <div class="filter-value">

                    {{ request('section') ?: 'All Sections' }}

                </div>

            </div>


            <!-- DATE -->

            <div class="filter">

                <div class="filter-label">
                    Registered Date
                </div>

                <div class="filter-value">

                    @if (request('registered_date'))
                        {{ \Carbon\Carbon::parse(request('registered_date'))->format('F d, Y') }}
                    @else
                        All Dates
                    @endif

                </div>

            </div>


            <!-- STATUS -->

            <div class="filter">

                <div class="filter-label">
                    Status
                </div>

                <div class="filter-value">

                    @if (request('status'))
                        {{ ucfirst(request('status')) }}
                    @else
                        All Status
                    @endif

                </div>

            </div>


            <!-- SORT -->

            <div class="filter">

                <div class="filter-label">
                    Sort
                </div>

                <div class="filter-value">

                    {{ request('sort') === 'za' ? 'Z-A' : 'A-Z' }}

                </div>

            </div>


        </div>

    </div>


    <!-- PARTICIPANT TABLE -->

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Membership ID</th>

                <th>Student No.</th>

                <th>Full Name</th>

                <th>Registered Date</th>

                <th>Recorded Date</th>

                <th>Recorded Time</th>

                <th>Status</th>

            </tr>

        </thead>


        <tbody>

            @forelse ($participants as $participant)
                <tr>


                    <!-- NUMBER -->

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>


                    <!-- MEMBERSHIP ID -->

                    <td>

                        {{ $participant['membership_id'] ?? '-' }}

                    </td>


                    <!-- STUDENT NUMBER -->

                    <td>

                        {{ $participant['student_number'] ?? '-' }}

                    </td>


                    <!-- FULL NAME -->

                    <td>

                        {{ $participant['name'] ?? '-' }}

                    </td>


                    <!-- REGISTERED DATE -->

                    <td class="text-center">

                        @if (isset($participant['date']) && $participant['date'])
                            {{ \Carbon\Carbon::parse($participant['date'])->format('F d, Y') }}
                        @else
                            -
                        @endif

                    </td>


                    <!-- RECORDED DATE -->

                    <td class="text-center">

                        @if (isset($participant['recorded_date']) && $participant['recorded_date'])
                            {{ \Carbon\Carbon::parse($participant['recorded_date'])->format('F d, Y') }}
                        @else
                            -
                        @endif

                    </td>


                    <!-- RECORDED TIME -->

                    <td class="text-center">

                        @if (isset($participant['recorded_time']) && $participant['recorded_time'])
                            {{ $participant['recorded_time'] }}
                        @else
                            -
                        @endif

                    </td>


                    <!-- STATUS -->

                    <td class="text-center">

                        {{ ucfirst($participant['status'] ?? '-') }}

                    </td>


                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center">

                        No participants found.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>


    <!-- SUMMARY -->

    <div class="summary">


        @if ($type === 'attendance')
            <p>

                <strong>Total Records:</strong>

                {{ $participants->count() }}

            </p>


            <p>

                <strong>Total Present:</strong>

                {{ $participants->where('status', 'present')->count() }}

            </p>


            <p>

                <strong>Total Absent:</strong>

                {{ $participants->where('status', 'absent')->count() }}

            </p>


            <p>

                <strong>Total Registered:</strong>

                {{ $participants->where('status', 'registered')->count() }}

            </p>
        @else
            <p>

                <strong>Total Participants:</strong>

                {{ $participants->count() }}

            </p>
        @endif


    </div>


</body>

</html>
