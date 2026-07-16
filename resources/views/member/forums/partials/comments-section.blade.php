<!-- COMMENTS SECTION -->

<div class="mt-8">

    <!-- HEADER -->

    <h3 class="text-[18px] font-semibold text-gray-800 mb-4">

        Comments ({{ $forumPost->comments->whereNull('parent_comment_id')->count() }})

    </h3>

    <!-- CREATE COMMENT -->

    @if (!$forumPost->is_locked)
        <div class="flex items-center gap-3 mb-8">

            <div
                class="w-10 h-10 rounded-full bg-[#123f5e] text-white flex items-center justify-center font-semibold text-sm shrink-0">

                {{ strtoupper(substr(auth()->user()->memberProfile->first_name ?? 'U', 0, 1)) }}
                {{ strtoupper(substr(auth()->user()->memberProfile->last_name ?? 'N', 0, 1)) }}

            </div>

            <form action="{{ route('forums.comments.store', $forumPost) }}" method="POST"
                class="flex-1 flex items-center gap-2">

                @csrf

                <input type="text" name="content" required autocomplete="off" placeholder="Join the discussion"
                    class="flex-1 h-11 rounded-xl border border-gray-300 px-4 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                <button
                    class="h-11 px-5 rounded-xl bg-[#123f5e] hover:bg-[#0f3650] text-white text-sm font-medium transition">

                    Post Reply

                </button>

            </form>

        </div>
    @endif

    <!-- COMMENTS -->

    @forelse ($forumPost->comments->whereNull('parent_comment_id') as $comment)

        @php

            $initials =
                strtoupper(substr($comment->user->memberProfile->first_name ?? 'U', 0, 1)) .
                strtoupper(substr($comment->user->memberProfile->last_name ?? 'N', 0, 1));

            $studentNumber = $comment->user->memberProfile->student_number ?? '--------';

            $isOwner = auth()->id() == $comment->user_id;

        @endphp

        <div class="bg-white rounded-[22px] shadow-md px-5 py-5 mb-5">

            <!-- COMMENT HEADER -->

            <div class="flex justify-between items-start">

                <div class="flex items-start gap-3">

                    <div
                        class="w-10 h-10 rounded-full bg-[#123f5e] text-white flex items-center justify-center text-sm font-semibold shrink-0">

                        {{ $initials }}

                    </div>

                    <div>

                        <div class="flex items-center gap-2">

                            <span class="text-[15px] text-gray-700 font-medium">

                                {{ $studentNumber }}

                            </span>

                        </div>

                        <p class="text-[11px] text-gray-400 mt-0.5">

                            {{ $comment->created_at->diffForHumans() }}

                            @if ($comment->is_edited)
                                • Edited
                            @endif

                        </p>

                    </div>

                </div>

                @if (!$isOwner)
                    <div class="flex items-center">

                        <button type="button" onclick="openReportModal({{ $comment->id }})"
                            class="text-red-500 hover:text-red-600 transition">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 3v18m0-18h9l-1 3h6l-2 5h-8l1-3H5" />

                            </svg>

                        </button>

                    </div>
                @endif

            </div>

            <!-- COMMENT BODY -->

            <div class="mt-4 ml-[52px]">

                <p class="text-[15px] leading-7 text-gray-700">

                    {{ $comment->content }}

                </p>

            </div>

            <!-- COMMENT ACTIONS -->

            <div class="mt-4 ml-[52px] flex items-center gap-5">

                <button type="button"
                    class="replyToggle flex items-center gap-2 text-[#123f5e] text-sm hover:underline">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h10V6l8 6-8 6v-4H3v-4z" />

                    </svg>

                    Reply

                </button>

                @if (!$forumPost->is_locked)
                    <div class="replyForm hidden mt-4 w-full">

                        <form action="{{ route('forums.comments.reply', $comment) }}" method="POST">

                            @csrf

                            <div class="flex items-start gap-3">

                                <div
                                    class="w-9 h-9 rounded-full bg-[#123f5e] text-white flex items-center justify-center text-xs font-semibold shrink-0">

                                    {{ strtoupper(substr(auth()->user()->memberProfile->first_name ?? 'U', 0, 1)) }}
                                    {{ strtoupper(substr(auth()->user()->memberProfile->last_name ?? 'N', 0, 1)) }}

                                </div>

                                <div class="flex-1">

                                    <textarea name="content" rows="2" required placeholder="Write a reply..."
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-[#123f5e]"></textarea>

                                    <div class="flex justify-end mt-3">

                                        <button
                                            class="bg-[#123f5e] hover:bg-[#0f3650] text-white rounded-xl px-5 py-2 text-sm transition">

                                            Reply

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>
                @endif

            </div>

            <!-- REPLIES -->

            @foreach ($comment->replies as $reply)
                @php

                    $replyInitials =
                        strtoupper(substr($reply->user->memberProfile->first_name ?? 'U', 0, 1)) .
                        strtoupper(substr($reply->user->memberProfile->last_name ?? 'N', 0, 1));

                    $replyStudentNumber = $reply->user->memberProfile->student_number ?? '--------';

                    $replyOwner = auth()->id() == $reply->user_id;

                @endphp

                <div class="ml-12 mt-5 border-l-2 border-gray-200 pl-6">

                    <div class="flex justify-between items-start">

                        <div class="flex items-start gap-3">

                            <div
                                class="w-9 h-9 rounded-full bg-[#123f5e] text-white flex items-center justify-center text-xs font-semibold">

                                {{ $replyInitials }}

                            </div>

                            <div>

                                <div class="text-sm font-medium text-gray-700">

                                    {{ $replyStudentNumber }}

                                </div>

                                <div class="text-[11px] text-gray-400 mt-1">

                                    {{ $reply->created_at->diffForHumans() }}

                                    @if ($reply->is_edited)
                                        • Edited
                                    @endif

                                </div>

                            </div>

                        </div>

                        @if (!$replyOwner)
                            <div class="flex items-center">

                                <button type="button" onclick="openReportModal({{ $reply->id }})"
                                    class="text-red-500 hover:text-red-600 transition">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 3v18m0-18h9l-1 3h6l-2 5h-8l1-3H5" />

                                    </svg>

                                </button>

                            </div>
                        @endif

                    </div>

                    <!-- REPLY BODY -->

                    <div class="mt-4 ml-[48px]">

                        <p class="text-[15px] leading-7 text-gray-700">

                            {{ $reply->content }}

                        </p>

                    </div>

                </div>
            @endforeach

        </div>

    @empty

        <div class="py-16 flex flex-col items-center justify-center text-center">

            <div class="w-16 h-16 rounded-full bg-[#eef3f7] flex items-center justify-center mb-4">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-[#123f5e]" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h8M8 14h5m7-2a9 9 0 11-18 0a9 9 0 0118 0z" />

                </svg>

            </div>

            <h4 class="text-lg font-semibold text-gray-700">

                No comments yet

            </h4>

            <p class="text-sm text-gray-500 mt-2">

                Be the first to join this discussion.

            </p>

        </div>

    @endforelse

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('.replyToggle').forEach(button => {

            button.addEventListener('click', function() {

                const form = this.closest('div').querySelector('.replyForm');

                if (!form) return;

                form.classList.toggle('hidden');

            });

        });


        document.addEventListener('click', function() {

            document.querySelectorAll('.commentMenu').forEach(menu => {

                menu.classList.add('hidden');

            });

        });

    });
</script>
