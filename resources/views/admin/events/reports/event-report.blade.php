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

        /*
        |--------------------------------------------------------------------------
        | Header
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
        | Event Details
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | Applied Filters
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
        | Participant Table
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
        | Summary
        |--------------------------------------------------------------------------
        */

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


    <!--
    |--------------------------------------------------------------------------
    | HEADER
    |--------------------------------------------------------------------------
    -->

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


    <!--
    |--------------------------------------------------------------------------
    | EVENT DETAILS
    |--------------------------------------------------------------------------
    -->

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


    <!--
    |--------------------------------------------------------------------------
    | APPLIED FILTERS
    |--------------------------------------------------------------------------
    |
    | These values correspond to the filters actually submitted
    | to EventController@report().
    |
    -->

    <div class="filters">

        <div class="filters-title">
            Applied Filters
        </div>

        <div class="filter-row">


            <!-- YEAR LEVEL -->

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


            <!-- REGISTRATION STATUS -->

            <div class="filter">

                <div class="filter-label">
                    Registration Status
                </div>

                <div class="filter-value">

                    @if (request('registration_status'))
                        {{ request('registration_status') === 'pre-registered' ? 'Pre-registered' : 'Registered' }}
                    @else
                        All Registration Status
                    @endif

                </div>

            </div>


            <!-- ATTENDANCE STATUS -->

            <div class="filter">

                <div class="filter-label">
                    Attendance Status
                </div>

                <div class="filter-value">

                    @if (request('attendance_status'))
                        {{ ucfirst(request('attendance_status')) }}
                    @else
                        All Attendance Status
                    @endif

                </div>

            </div>


            <!-- SORT -->

            <div class="filter">

                <div class="filter-label">
                    Sort
                </div>

                <div class="filter-value">

                    @if (request('sort') === 'oldest')
                        Oldest to Newest
                    @else
                        Newest to Oldest
                    @endif

                </div>

            </div>


        </div>

    </div>


    <!--
    |--------------------------------------------------------------------------
    | SEARCH FILTER
    |--------------------------------------------------------------------------
    |
    | Search is not one of the dropdown filters, but it is still
    | an applied participant filter and should appear in the report.
    |
    -->

    @if (request('search'))
        <div class="filters">

            <div class="filter-row">

                <div class="filter">

                    <div class="filter-label">
                        Search
                    </div>

                    <div class="filter-value">
                        {{ request('search') }}
                    </div>

                </div>

            </div>

        </div>
    @endif


    <!--
    |--------------------------------------------------------------------------
    | PARTICIPANT TABLE
    |--------------------------------------------------------------------------
    |
    | Required columns:
    |
    | Student No.
    | Name
    | Year Level
    | Section
    | Registration Status
    | Attendance Status
    | Check-in Time
    |
    -->

    <table>

        <thead>

            <tr>

                <th>
                    Student No.
                </th>

                <th>
                    Name
                </th>

                <th>
                    Year Level
                </th>

                <th>
                    Section
                </th>

                <th>
                    Registration Status
                </th>

                <th>
                    Attendance Status
                </th>

                <th>
                    Check-in Time
                </th>

            </tr>

        </thead>


        <tbody>

            @forelse ($participants as $participant)
                <tr>


                    <!-- STUDENT NUMBER -->

                    <td>

                        {{ $participant['student_number'] ?? '-' }}

                    </td>


                    <!-- NAME -->

                    <td>

                        {{ $participant['name'] ?? '-' }}

                    </td>


                    <!-- YEAR LEVEL -->

                    <td class="text-center">

                        {{ $participant['year_level'] ?? '-' }}

                    </td>


                    <!-- SECTION -->

                    <td class="text-center">

                        {{ $participant['section'] ?? '-' }}

                    </td>


                    <!-- REGISTRATION STATUS -->

                    <td class="text-center">

                        {{ $participant['registration_status'] ?? '-' }}

                    </td>


                    <!-- ATTENDANCE STATUS -->

                    <td class="text-center">

                        {{ $participant['attendance_status'] ?? '-' }}

                    </td>


                    <!-- CHECK-IN TIME -->

                    <td class="text-center">

                        {{ $participant['check_in_time'] ?? '-' }}

                    </td>


                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center">

                        No participants found.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>


    <!--
    |--------------------------------------------------------------------------
    | SUMMARY
    |--------------------------------------------------------------------------
    -->

    <div class="summary">

        <p>

            <strong>
                Total Participants:
            </strong>

            {{ $participants->count() }}

        </p>


        <p>

            <strong>
                Total Registered:
            </strong>

            {{ $participants->where('registration_status', 'Registered')->count() }}

        </p>


        <p>

            <strong>
                Total Pre-registered:
            </strong>

            {{ $participants->where('registration_status', 'Pre-registered')->count() }}

        </p>


        <p>

            <strong>
                Total Present:
            </strong>

            {{ $participants->where('attendance_status', 'Present')->count() }}

        </p>


        <p>

            <strong>
                Total Absent:
            </strong>

            {{ $participants->where('attendance_status', 'Absent')->count() }}

        </p>

    </div>


</body>

</html>
