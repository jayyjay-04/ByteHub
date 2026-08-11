@php
    $reportedUser = null;
    $reportedPost = $report->post;

    if ($report->post) {
        $reportedUser = $report->post->user;
    } elseif ($report->comment) {
        $reportedUser = $report->comment->user;
    }

    $isUserSuspended = $reportedUser && $reportedUser->status === 'suspended';

    $postDeleted = $reportedPost && $reportedPost->trashed();
@endphp

<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">


    <div class="flex justify-between gap-6">


        <!-- LEFT CONTENT -->

        <div class="flex-1">


            <div class="flex items-center gap-2 mb-3">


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




            @if ($report->post)
                @if ($report->post->trashed())
                    <h2 class="text-lg font-bold text-red-600">
                        Deleted Post
                    </h2>
                @else
                    <h2 class="text-lg font-bold text-gray-900">
                        {{ $report->post->title }}
                    </h2>
                @endif



                <p class="mt-2 text-sm text-gray-600 line-clamp-3">

                    {{ $report->post->body ?? 'This post has been deleted.' }}

                </p>



                <div class="mt-4 flex items-center gap-3">


                    <div class="h-9 w-9 rounded-full bg-gray-200 flex items-center justify-center text-sm font-bold">

                        {{ strtoupper(substr($report->post->user->username, 0, 1)) }}

                    </div>


                    <div>


                        <p class="text-sm font-semibold text-gray-800">

                            {{ $report->post->user->username }}

                        </p>


                        <p class="text-xs text-gray-500">

                            {{ $report->post->category->name ?? 'No Category' }}

                        </p>


                    </div>


                </div>
            @elseif($report->comment)
                <h2 class="text-lg font-bold text-gray-900">

                    Reported Comment

                </h2>



                <p class="mt-2 text-sm text-gray-600 line-clamp-3">

                    {{ $report->comment->content }}

                </p>



                <div class="mt-4 flex items-center gap-3">


                    <div class="h-9 w-9 rounded-full bg-gray-200 flex items-center justify-center text-sm font-bold">

                        {{ strtoupper(substr($report->comment->user->username, 0, 1)) }}

                    </div>


                    <div>


                        <p class="text-sm font-semibold text-gray-800">

                            {{ $report->comment->user->username }}

                        </p>


                        <p class="text-xs text-gray-500">

                            Comment

                        </p>


                    </div>


                </div>
            @endif


        </div>





        <!-- RIGHT REPORT INFO -->


        <div class="w-64 border-l pl-6">


            <div class="space-y-4">


                <div>


                    <p class="text-xs text-gray-400">

                        Reason

                    </p>


                    <p class="mt-1 text-sm font-semibold capitalize">

                        {{ str_replace('_', ' ', $report->reason) }}

                    </p>


                </div>




                <div>


                    <p class="text-xs text-gray-400">

                        Reported By

                    </p>


                    <p class="mt-1 text-sm">

                        {{ $report->reporter->username }}

                    </p>


                </div>




                <div>

                    <p class="text-xs text-gray-400">
                        Report Status
                    </p>

                    <span class="inline-block mt-1 rounded-full bg-gray-100 px-3 py-1 text-xs capitalize">
                        {{ $report->status }}
                    </span>

                </div>

                @if ($reportedUser)

                    <div>

                        <p class="text-xs text-gray-400">
                            User Status
                        </p>

                        @if ($reportedUser->status === 'suspended')
                            <span
                                class="inline-block mt-1 rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">
                                Suspended
                            </span>
                        @else
                            <span
                                class="inline-block mt-1 rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                {{ ucfirst($reportedUser->status) }}
                            </span>
                        @endif

                    </div>

                @endif


            </div>



            <!-- ACTIONS -->


            <div class="mt-6 space-y-2">

                {{-- VIEW POST --}}
                @if ($report->post && !$report->post->trashed())

                    <a href="{{ route('forums.show', $report->post) }}"
                        class="block w-full rounded-lg border border-gray-300 py-2 text-center text-sm text-gray-700">

                        View Post

                    </a>
                @elseif ($report->comment && $report->comment->post)
                    @php
                        $commentPost = $report->comment->post;
                    @endphp

                    @if (!$commentPost->trashed())
                        <a href="{{ route('forums.show', $commentPost) }}"
                            class="block w-full rounded-lg border border-gray-300 py-2 text-center text-sm text-gray-700">

                            View Post

                        </a>
                    @endif

                @endif


                {{-- PENDING ACTIONS --}}
                @if ($report->status === 'pending')

                    <form method="POST" action="{{ route('admin.forums.moderation.hide', $report->id) }}">

                        @csrf

                        <button type="submit" class="w-full rounded-lg bg-yellow-500 py-2 text-sm text-white">

                            {{ $report->comment ? 'Hide Comment' : 'Hide Post' }}

                        </button>

                    </form>


                    <form method="POST" action="{{ route('admin.forums.moderation.delete', $report->id) }}">

                        @csrf

                        <button type="submit" class="w-full rounded-lg bg-red-600 py-2 text-sm text-white">

                            {{ $report->comment ? 'Delete Comment' : 'Delete Post' }}

                        </button>

                    </form>


                    {{-- SUSPEND USER --}}
                    @if ($isUserSuspended)
                        <div class="w-full rounded-lg bg-gray-100 py-2 text-center text-sm font-medium text-gray-600">

                            User Already Suspended

                        </div>
                    @else
                        <form method="POST" action="{{ route('admin.forums.moderation.suspend', $report->id) }}">

                            @csrf

                            <button type="submit" class="w-full rounded-lg bg-gray-800 py-2 text-sm text-white">

                                Suspend User

                            </button>

                        </form>
                    @endif

                @endif


                {{-- DELETED --}}
                @if ($report->status === 'deleted')
                    <div class="w-full rounded-lg bg-red-50 py-2 text-center text-sm font-medium text-red-600">

                        Post Deleted

                    </div>
                @endif


                {{-- HIDDEN --}}
                @if ($report->status === 'hidden')
                    <form method="POST" action="{{ route('admin.forums.moderation.restore', $report->id) }}">

                        @csrf

                        <button type="submit" class="w-full rounded-lg bg-green-600 py-2 text-sm text-white">

                            {{ $report->comment ? 'Restore Comment' : 'Restore Post' }}

                        </button>

                    </form>
                @endif

            </div>


        </div>



    </div>


</div>
