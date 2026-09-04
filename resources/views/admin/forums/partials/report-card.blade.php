@php
    $reportedUser = null;
    $reportedPost = $report->post;
    $reportedComment = $report->comment;

    /*
    |--------------------------------------------------------------------------
    | Determine Reported User
    |--------------------------------------------------------------------------
    */

    if ($reportedPost) {
        $reportedUser = $reportedPost->user;
    } elseif ($reportedComment) {
        $reportedUser = $reportedComment->user;
    }

    $isUserSuspended = $reportedUser?->status === 'suspended';

    $isPostReport = $reportedPost !== null;
    $isCommentReport = $reportedComment !== null;

    $isPostDeleted = $isPostReport && $reportedPost->trashed();
    $isCommentDeleted = $isCommentReport && $reportedComment->trashed();

    /*
    |--------------------------------------------------------------------------
    | Report Content For Details Modal
    |--------------------------------------------------------------------------
    */

    if ($isPostReport) {
        $reportContent = $isPostDeleted
            ? 'This post has been deleted.'
            : $reportedPost->body ?? 'No post content available.';

        $reportContentType = 'Post';
    } elseif ($isCommentReport) {
        $reportContent = $isCommentDeleted
            ? 'This comment has been deleted.'
            : $reportedComment->content ?? 'No comment content available.';

        $reportContentType = 'Comment';
    } else {
        $reportContent = 'No reported content available.';
        $reportContentType = 'Unknown';
    }

    /*
    |--------------------------------------------------------------------------
    | Action Taken Label
    |--------------------------------------------------------------------------
    */

    $actionTakenLabels = [
        'no_action' => 'No Action',
        'post_hidden' => 'Post Hidden',
        'post_deleted' => 'Post Deleted',
        'user_suspended' => 'User Suspended',
    ];

    $actionTakenLabel = $actionTakenLabels[$report->action_taken ?? 'no_action'] ?? 'No Action';

    /*
    |--------------------------------------------------------------------------
    | Report Status Label
    |--------------------------------------------------------------------------
    */

    $reportStatusLabels = [
        'pending' => 'Pending',
        'resolved' => 'Resolved',
        'dismissed' => 'Dismissed',
    ];

    $reportStatusLabel = $reportStatusLabels[$report->status] ?? ucfirst($report->status);

    /*
    |--------------------------------------------------------------------------
    | Report Modal Data
    |--------------------------------------------------------------------------
    */

    $reportModalData = [
        'content' => $reportContent,
        'contentType' => $reportContentType,
        'reason' => $report->reason,
        'status' => $reportStatusLabel,
        'actionTaken' => $actionTakenLabel,
        'description' => $report->description,
        'reporter' =>
            $report->reporter?->memberProfile?->fullName() ?? ($report->reporter?->username ?? 'Unknown User'),
        'reportedUser' => $reportedUser?->memberProfile?->fullName() ?? ($reportedUser?->username ?? 'Unknown User'),
    ];
@endphp


<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

    <div class="flex justify-between gap-6">

        <!-- LEFT CONTENT -->

        <div class="flex-1">

            <!-- REPORT HEADER -->

            <div class="mb-3 flex items-center gap-2">

                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-600">
                    Reported
                </span>

                @if ($isUserSuspended)
                    <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">
                        User Suspended
                    </span>
                @endif

                <span class="text-xs text-gray-400">
                    {{ $report->created_at->format('F d, Y h:i A') }}
                </span>

            </div>


            <!-- REPORTED POST -->

            @if ($isPostReport)

                @if ($isPostDeleted)
                    <h2 class="text-lg font-bold text-red-600">
                        Deleted Post
                    </h2>

                    <p class="mt-2 text-sm italic text-gray-500">
                        This post has been deleted.
                    </p>
                @else
                    <h2 class="text-lg font-bold text-gray-900">
                        {{ $reportedPost->title }}
                    </h2>

                    <p class="mt-2 line-clamp-3 text-sm text-gray-600">
                        {{ $reportedPost->body }}
                    </p>
                @endif


                <!-- POST AUTHOR -->

                <div class="mt-4 flex items-center gap-3">

                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-200 text-sm font-bold">

                        {{ strtoupper(substr($reportedUser?->username ?? 'U', 0, 1)) }}

                    </div>

                    <div>

                        {{ $reportedUser?->memberProfile?->fullName() ?? ($reportedUser?->username ?? 'Unknown User') }}

                        <p class="text-xs text-gray-500">
                            {{ $reportedPost->category?->name ?? 'No Category' }}
                        </p>

                    </div>

                </div>


                <!-- REPORTED COMMENT -->
            @elseif ($isCommentReport)
                @if ($isCommentDeleted)
                    <h2 class="text-lg font-bold text-red-600">
                        Deleted Comment
                    </h2>

                    <p class="mt-2 text-sm italic text-gray-500">
                        This comment has been deleted.
                    </p>
                @else
                    <h2 class="text-lg font-bold text-gray-900">
                        Reported Comment
                    </h2>

                    <p class="mt-2 line-clamp-3 text-sm text-gray-600">
                        {{ $reportedComment->content }}
                    </p>
                @endif


                <!-- COMMENT AUTHOR -->

                <div class="mt-4 flex items-center gap-3">

                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-200 text-sm font-bold">

                        {{ strtoupper(substr($reportedUser?->username ?? 'U', 0, 1)) }}

                    </div>

                    <div>

                        <p class="text-sm font-semibold text-gray-800">
                            {{ $reportedUser?->username ?? 'Unknown User' }}
                        </p>

                        <p class="text-xs text-gray-500">
                            {{ $reportedComment->post?->category?->name ?? 'No Category' }}
                        </p>

                    </div>

                </div>

            @endif

        </div>


        <!-- RIGHT REPORT INFO -->

        <div class="w-64 border-l pl-6">

            <div class="space-y-4">

                <!-- REASON -->

                <div>

                    <p class="text-xs text-gray-400">
                        Reason
                    </p>

                    @php
                        $reasonLabels = [
                            'spam' => 'Spam',
                            'inappropriate' => 'Inappropriate',
                            'harassment' => 'Harassment',
                            'hate_speech' => 'Hate Speech',
                            'false_information' => 'False Information',
                            'other' => 'Other',
                        ];
                    @endphp

                    <p class="mt-1 text-sm font-semibold">
                        {{ $reasonLabels[$report->reason] ?? ucfirst(str_replace('_', ' ', $report->reason)) }}
                    </p>

                </div>


                <!-- REPORTED BY -->

                <div>

                    <p class="text-xs text-gray-400">
                        Reported By
                    </p>

                    <{{ $report->reporter?->memberProfile?->fullName() ?? ($report->reporter?->username ?? 'Unknown User') }}
                        </div>


                        <!-- REPORT STATUS -->

                        <div>

                            <p class="text-xs text-gray-400">
                                Report Status
                            </p>

                            @if ($report->status === 'pending')
                                <span
                                    class="mt-1 inline-block rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">

                                    Pending

                                </span>
                            @elseif ($report->status === 'resolved')
                                <span
                                    class="mt-1 inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">

                                    Resolved

                                </span>
                            @elseif ($report->status === 'dismissed')
                                <span
                                    class="mt-1 inline-block rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">

                                    Dismissed

                                </span>
                            @else
                                <span class="mt-1 inline-block rounded-full bg-gray-100 px-3 py-1 text-xs capitalize">

                                    {{ $reportStatusLabel }}

                                </span>
                            @endif

                        </div>


                        <!-- ACTION TAKEN -->

                        <div>

                            <p class="text-xs text-gray-400">
                                Action Taken
                            </p>

                            @if ($report->action_taken === 'no_action')
                                <span
                                    class="mt-1 inline-block rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">

                                    No Action

                                </span>
                            @elseif ($report->action_taken === 'post_hidden')
                                <span
                                    class="mt-1 inline-block rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">

                                    Post Hidden

                                </span>
                            @elseif ($report->action_taken === 'post_deleted')
                                <span
                                    class="mt-1 inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">

                                    Post Deleted

                                </span>
                            @elseif ($report->action_taken === 'user_suspended')
                                <span
                                    class="mt-1 inline-block rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">

                                    User Suspended

                                </span>
                            @endif

                        </div>


                        <!-- USER STATUS -->

                        @if ($reportedUser)

                            <div>

                                <p class="text-xs text-gray-400">
                                    User Status
                                </p>

                                @if ($reportedUser->status === 'suspended')
                                    <span
                                        class="mt-1 inline-block rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">

                                        Suspended

                                    </span>
                                @else
                                    <span
                                        class="mt-1 inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">

                                        {{ ucfirst($reportedUser->status) }}

                                    </span>
                                @endif

                            </div>

                        @endif

                </div>


                <!-- ACTIONS -->

                <div class="mt-6 space-y-2">

                    <!-- VIEW DETAILS -->

                    <button type="button" onclick='openReportModal(@json($reportModalData))'
                        class="w-full rounded-lg border border-gray-300 py-2 text-sm text-gray-700 hover:bg-gray-50">

                        View Report Details

                    </button>


                    <!-- VIEW POST -->

                    @if ($isPostReport && !$isPostDeleted)

                        <a href="{{ route('forums.show', $reportedPost) }}"
                            class="block w-full rounded-lg border border-gray-300 py-2 text-center text-sm text-gray-700 hover:bg-gray-50">

                            View Post

                        </a>
                    @elseif ($isCommentReport && $reportedComment->post)
                        @php
                            $commentPost = $reportedComment->post;
                        @endphp

                        @if (!$commentPost->trashed())
                            <a href="{{ route('forums.show', $commentPost) }}"
                                class="block w-full rounded-lg border border-gray-300 py-2 text-center text-sm text-gray-700 hover:bg-gray-50">

                                View Post

                            </a>
                        @endif

                    @endif


                    <!-- PENDING ACTIONS -->

                    @if ($report->status === 'pending')

                        <!-- HIDE -->

                        <form method="POST" action="{{ route('admin.forums.moderation.hide', $report->id) }}">

                            @csrf

                            <button type="submit"
                                class="w-full rounded-lg bg-yellow-500 py-2 text-sm text-white hover:bg-yellow-600">

                                {{ $isCommentReport ? 'Hide Comment' : 'Hide Post' }}

                            </button>

                        </form>


                        <!-- DELETE -->

                        <form method="POST" action="{{ route('admin.forums.moderation.delete', $report->id) }}">

                            @csrf

                            <button type="submit"
                                class="w-full rounded-lg bg-red-600 py-2 text-sm text-white hover:bg-red-700">

                                {{ $isCommentReport ? 'Delete Comment' : 'Delete Post' }}

                            </button>

                        </form>


                        <!-- SUSPEND USER -->

                        @if ($isUserSuspended)
                            <div
                                class="w-full rounded-lg bg-gray-100 py-2 text-center text-sm font-medium text-gray-600">

                                User Already Suspended

                            </div>
                        @elseif ($reportedUser)
                            <form method="POST" action="{{ route('admin.forums.moderation.suspend', $report->id) }}">

                                @csrf

                                <button type="submit"
                                    class="w-full rounded-lg bg-gray-800 py-2 text-sm text-white hover:bg-gray-900">

                                    Suspend User

                                </button>

                            </form>
                        @endif


                        <!-- DISMISS -->

                        <form method="POST" action="{{ route('admin.forums.moderation.dismiss', $report->id) }}">

                            @csrf

                            <button type="submit"
                                class="w-full rounded-lg border border-gray-300 bg-white py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">

                                Dismiss Report

                            </button>

                        </form>

                    @endif


                    <!-- RESOLVED ACTION -->

                    @if ($report->status === 'resolved')

                        @if ($report->action_taken === 'post_hidden')

                            @if (
                                ($isPostReport && !$isPostDeleted && $reportedPost->moderation_status === 'hidden') ||
                                    ($isCommentReport && !$isCommentDeleted && $reportedComment->moderation_status === 'hidden'))
                                <form method="POST"
                                    action="{{ route('admin.forums.moderation.restore', $report->id) }}">

                                    @csrf

                                    <button type="submit"
                                        class="w-full rounded-lg bg-green-600 py-2 text-sm text-white hover:bg-green-700">

                                        {{ $isCommentReport ? 'Restore Comment' : 'Restore Post' }}

                                    </button>

                                </form>
                            @endif
                        @elseif ($report->action_taken === 'post_deleted')
                            <div class="w-full rounded-lg bg-red-50 py-2 text-center text-sm font-medium text-red-600">

                                {{ $isCommentReport ? 'Comment Deleted' : 'Post Deleted' }}

                            </div>
                        @elseif ($report->action_taken === 'user_suspended')
                            <div
                                class="w-full rounded-lg bg-gray-100 py-2 text-center text-sm font-medium text-gray-700">

                                User Suspended

                            </div>
                        @elseif ($report->action_taken === 'no_action')
                            <div
                                class="w-full rounded-lg bg-gray-100 py-2 text-center text-sm font-medium text-gray-600">

                                No Action Taken

                            </div>

                        @endif

                    @endif


                    <!-- DISMISSED -->

                    @if ($report->status === 'dismissed')
                        <div class="w-full rounded-lg bg-gray-100 py-2 text-center text-sm font-medium text-gray-600">

                            Report Dismissed

                        </div>
                    @endif

                </div>

            </div>

        </div>

    </div>
