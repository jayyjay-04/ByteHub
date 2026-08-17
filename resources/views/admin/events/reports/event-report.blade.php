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

        .details {
            margin-bottom: 18px;
            line-height: 1.8;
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

        .summary {
            margin-top: 18px;
            line-height: 1.8;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>

            CS-BYTE Organization

        </h2>

        <h3>

            {{ $type === 'attendance' ? 'Event Attendance Report' : 'Event Participant List' }}

        </h3>

        <p>

            Generated on {{ now()->format('F d, Y h:i A') }}

        </p>

    </div>

    <div class="details">

        <p>

            <strong>Event:</strong>

            {{ $event->title }}

        </p>

        <p>

            <strong>Date:</strong>

            {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}

        </p>

        <p>

            <strong>Venue:</strong>

            {{ $event->venue }}

        </p>

        <p>

            <strong>Event Fee:</strong>

            ₱{{ number_format($event->event_fee ?? 0, 2) }}

        </p>

    </div>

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

            @forelse($participants as $participant)
                <tr>

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $participant['membership_id'] ?? '-' }}

                    </td>

                    <td>

                        {{ $participant['student_number'] }}

                    </td>

                    <td>

                        {{ $participant['name'] }}

                    </td>

                    <td>

                        {{ $participant['date']->format('F d, Y') }}

                    </td>

                    <td>

                        @if (isset($participant['recorded_date']) && $participant['recorded_date'])
                            {{ $participant['recorded_date']->format('F d, Y') }}
                        @else
                            -
                        @endif

                    </td>

                    <td>
                        {{ $participant['recorded_time'] ? $participant['recorded_time']->format('h:i A') : '-' }}
                    </td>

                    <td class="text-center">

                        {{ ucfirst($participant['status']) }}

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

    @if ($type === 'attendance')
        <div class="summary">

            <p>

                <strong>Total Registered:</strong>

                {{ $participants->count() }}

            </p>

            <p>

                <strong>Total Attended:</strong>

                {{ $participants->where('status', 'attended')->count() }}

            </p>

            <p>

                <strong>Total Absent:</strong>

                {{ $participants->where('status', 'absent')->count() }}

            </p>

        </div>
    @endif

</body>

</html>
