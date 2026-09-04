<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Forum Moderation Report</title>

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
        | Moderation Table
        |--------------------------------------------------------------------------
        */

        .moderation-table {
            width: 100%;
            border-collapse: collapse;
        }

        .moderation-table th,
        .moderation-table td {
            border: 1px solid #444;
            padding: 5px;
            font-size: 8px;
            vertical-align: middle;
        }

        .moderation-table th {
            background: #e5e7eb;
            font-weight: bold;
            text-align: center;
        }

        .moderation-table td {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .content-cell {
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .muted {
            color: #666;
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
            Forum Moderation Report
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

                <!-- REPORT STATUS -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Report Status
                    </span>

                    <span class="filter-value">
                        {{ $filters['report_status'] ?? 'All' }}
                    </span>

                </td>


                <!-- REPORT REASON -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Report Reason
                    </span>

                    <span class="filter-value">
                        {{ $filters['reason'] ?? 'All' }}
                    </span>

                </td>


                <!-- ACTION TAKEN -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Action Taken
                    </span>

                    <span class="filter-value">
                        {{ $filters['action_taken'] ?? 'All' }}
                    </span>

                </td>


                <!-- USER STATUS -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        User Status
                    </span>

                    <span class="filter-value">
                        {{ $filters['user_status'] ?? 'All' }}
                    </span>

                </td>


                <!-- DATE FROM -->

                <td style="width: 20%;">

                    <span class="filter-label">
                        Date From
                    </span>

                    <span class="filter-value">
                        {{ $filters['date_from'] ?? 'All' }}
                    </span>

                </td>

            </tr>


            <!-- ROW 2 -->

            <tr>

                <!-- DATE TO -->

                <td>

                    <span class="filter-label">
                        Date To
                    </span>

                    <span class="filter-value">
                        {{ $filters['date_to'] ?? 'All' }}
                    </span>

                </td>


                <!-- REPORT TYPE -->

                <td>

                    <span class="filter-label">
                        Report Type
                    </span>

                    <span class="filter-value">
                        All Forum Reports
                    </span>

                </td>


                <!-- SORT -->

                <td>

                    <span class="filter-label">
                        Sort
                    </span>

                    <span class="filter-value">
                        Newest
                    </span>

                </td>


                <!-- RECORDS -->

                <td>

                    <span class="filter-label">
                        Records
                    </span>

                    <span class="filter-value">
                        {{ $reports->count() }}
                    </span>

                </td>


                <!-- ORGANIZATION -->

                <td>

                    <span class="filter-label">
                        Organization
                    </span>

                    <span class="filter-value">
                        CS-BYTE
                    </span>

                </td>

            </tr>

        </table>

    </div>


    <!-- ===================================================== -->
    <!-- MODERATION TABLE -->
    <!-- ===================================================== -->

    <table class="moderation-table">

        <thead>

            <tr>

                <th style="width: 3%;">
                    #
                </th>

                <th style="width: 7%;">
                    Report Date
                </th>

                <th style="width: 9%;">
                    Reporter
                </th>

                <th style="width: 10%;">
                    Reported User
                </th>

                <th style="width: 5%;">
                    Type
                </th>

                <th style="width: 7%;">
                    Category
                </th>

                <th style="width: 21%;">
                    Content
                </th>

                <th style="width: 8%;">
                    Reason
                </th>

                <th style="width: 7%;">
                    Status
                </th>

                <th style="width: 8%;">
                    Action Taken
                </th>

                <th style="width: 8%;">
                    Reviewed By
                </th>

                <th style="width: 7%;">
                    Reviewed Date
                </th>

            </tr>

        </thead>


        <tbody>

            @forelse ($reports as $report)

                @php

                    /*
                    |--------------------------------------------------------------------------
                    | Determine Reported Content
                    |--------------------------------------------------------------------------
                    */

                    $post = $report->post;
                    $comment = $report->comment;

                    $isPost = $post !== null;
                    $isComment = $comment !== null;

                    $reportedUser = $isPost ? $post->user : ($isComment ? $comment->user : null);

                    /*
                    |--------------------------------------------------------------------------
                    | Determine Category
                    |--------------------------------------------------------------------------
                    */

                    $category = null;

                    if ($isPost) {
                        $category = $post->category;
                    } elseif ($isComment && $comment->post) {
                        $category = $comment->post->category;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Determine Content
                    |--------------------------------------------------------------------------
                    */

                    if ($isPost) {
                        $content = $post->body ?? '';

                        if (!empty($post->title)) {
                            $content = $post->title . ': ' . $content;
                        }
                    } elseif ($isComment) {
                        $content = $comment->content ?? '';
                    } else {
                        $content = 'Content unavailable';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Reporter Name
                    |--------------------------------------------------------------------------
                    */

                    $reporterProfile = $report->reporter?->memberProfile;

                    $reporterName = trim(
                        ($reporterProfile?->first_name ?? '') . ' ' . ($reporterProfile?->last_name ?? ''),
                    );

                    if (!$reporterName) {
                        $reporterName = $report->reporter?->username ?? 'N/A';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Reported User Name
                    |--------------------------------------------------------------------------
                    */

                    $reportedProfile = $reportedUser?->memberProfile;

                    $reportedUserName = trim(
                        ($reportedProfile?->first_name ?? '') . ' ' . ($reportedProfile?->last_name ?? ''),
                    );

                    if (!$reportedUserName) {
                        $reportedUserName = $reportedUser?->username ?? 'N/A';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Reason Label
                    |--------------------------------------------------------------------------
                    */

                    $reasonLabel = match ($report->reason) {
                        'spam' => 'Spam',

                        'inappropriate' => 'Inappropriate',

                        'harassment' => 'Harassment',

                        'hate_speech' => 'Hate Speech',

                        'false_information' => 'False Information',

                        'other' => 'Other',

                        default => ucfirst(str_replace('_', ' ', $report->reason ?? 'N/A')),
                    };

                    /*
                    |--------------------------------------------------------------------------
                    | Status Label
                    |--------------------------------------------------------------------------
                    */

                    $statusLabel = match ($report->status) {
                        'pending' => 'Pending',

                        'resolved' => 'Resolved',

                        'dismissed' => 'Dismissed',

                        default => ucfirst(str_replace('_', ' ', $report->status ?? 'N/A')),
                    };

                    /*
                    |--------------------------------------------------------------------------
                    | Action Label
                    |--------------------------------------------------------------------------
                    */

                    $actionLabel = match ($report->action_taken) {
                        'no_action' => 'No Action',

                        'post_hidden' => 'Post Hidden',

                        'post_deleted' => 'Post Deleted',

                        'user_suspended' => 'User Suspended',

                        default => $report->action_taken
                            ? ucfirst(str_replace('_', ' ', $report->action_taken))
                            : 'No Action',
                    };

                    /*
                    |--------------------------------------------------------------------------
                    | Reviewer
                    |--------------------------------------------------------------------------
                    */

                    $reviewerName = $report->reviewer?->username ?? 'N/A';
                @endphp


                <tr>

                    <!-- NUMBER -->

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>


                    <!-- REPORT DATE -->

                    <td class="text-center">

                        @if ($report->created_at)
                            {{ $report->created_at->format('M d, Y') }}

                            <br>

                            <span style="font-size: 7px; color: #666;">

                                {{ $report->created_at->format('h:i A') }}

                            </span>
                        @else
                            N/A
                        @endif

                    </td>


                    <!-- REPORTER -->

                    <td>

                        {{ $reporterName }}

                        <br>

                        @if ($reporterProfile?->student_number)
                            <span style="font-size: 7px; color: #666;">

                                {{ $reporterProfile->student_number }}

                            </span>
                        @endif

                    </td>


                    <!-- REPORTED USER -->

                    <td>

                        {{ $reportedUserName }}

                        <br>

                        @if ($reportedProfile?->student_number)
                            <span style="font-size: 7px; color: #666;">

                                {{ $reportedProfile->student_number }}

                            </span>
                        @endif

                    </td>


                    <!-- TYPE -->

                    <td class="text-center">

                        @if ($isPost)
                            Post
                        @elseif ($isComment)
                            Comment
                        @else
                            N/A
                        @endif

                    </td>


                    <!-- CATEGORY -->

                    <td>

                        {{ $category?->name ?? 'N/A' }}

                    </td>


                    <!-- CONTENT -->

                    <td class="content-cell">

                        @if ($isPost && $post->trashed())
                            <span style="color: #666;">
                                [Deleted Post]
                            </span>
                        @elseif ($isComment && $comment->trashed())
                            <span style="color: #666;">
                                [Deleted Comment]
                            </span>
                        @else
                            {{ \Illuminate\Support\Str::limit(strip_tags($content), 250) }}
                        @endif

                    </td>


                    <!-- REASON -->

                    <td>

                        {{ $reasonLabel }}

                        @if ($report->description)
                            <br>

                            <span style="font-size: 7px; color: #666;">

                                {{ \Illuminate\Support\Str::limit(strip_tags($report->description), 100) }}

                            </span>
                        @endif

                    </td>


                    <!-- STATUS -->

                    <td class="text-center">

                        {{ $statusLabel }}

                    </td>


                    <!-- ACTION TAKEN -->

                    <td>

                        {{ $actionLabel }}

                    </td>


                    <!-- REVIEWED BY -->

                    <td>

                        {{ $reviewerName }}

                    </td>


                    <!-- REVIEWED DATE -->

                    <td class="text-center">

                        @if ($report->reviewed_at)
                            {{ \Carbon\Carbon::parse($report->reviewed_at)->format('M d, Y') }}

                            <br>

                            <span style="font-size: 7px; color: #666;">

                                {{ \Carbon\Carbon::parse($report->reviewed_at)->format('h:i A') }}

                            </span>
                        @else
                            <span style="color: #999;">
                                Not reviewed
                            </span>
                        @endif

                    </td>

                </tr>


            @empty

                <tr>

                    <td colspan="12" class="text-center">

                        No forum moderation records found.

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
                {{ $reports->count() }}
            </strong>

        </p>

    </div>


</body>

</html>
