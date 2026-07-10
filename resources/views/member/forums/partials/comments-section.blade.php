<div class="bg-white rounded-xl border border-[#cfd9e5] shadow-sm">

    <!-- HEADER -->

    <div class="px-6 py-5 border-b">

        <h2 class="text-xl font-semibold">

            Comments

        </h2>

        <p class="text-sm text-gray-500 mt-1">

            {{ $forumPost->comments->whereNull('parent_comment_id')->count() }}
            {{ Str::plural('Comment', $forumPost->comments->whereNull('parent_comment_id')->count()) }}

        </p>

    </div>

    <!-- CREATE COMMENT -->

    @if (!$forumPost->is_locked)
        <div class="p-6 border-b">

            <form action="{{ route('forums.comments.store', $forumPost) }}" method="POST">

                @csrf

                <textarea name="content" rows="4" required placeholder="Write a comment..."
                    class="w-full border border-[#cfd9e5] rounded-lg px-4 py-3 resize-none focus:ring-2 focus:ring-[#123f5e]"></textarea>

                <div class="mt-4 flex justify-end">

                    <button class="bg-[#123f5e] hover:bg-[#0f3650] text-white px-5 py-2 rounded-lg">

                        Post Comment

                    </button>

                </div>

            </form>

        </div>
    @endif

    <!-- COMMENT LIST -->

    @forelse($forumPost->comments->whereNull('parent_comment_id') as $comment)

        <div class="p-6 border-b last:border-b-0">

            <!-- COMMENT HEADER -->

            <div class="flex justify-between items-start">

                <div>

                    <h4 class="font-semibold text-gray-800">

                        {{ $comment->user->memberProfile->fullName() }}

                    </h4>

                    <p class="text-xs text-gray-500 mt-1">

                        {{ $comment->created_at->diffForHumans() }}

                        @if ($comment->is_edited)
                            • Edited
                        @endif

                    </p>

                </div>

            </div>

            <!-- COMMENT -->

            <div class="mt-4 text-sm text-gray-700">

                {{ $comment->content }}

            </div>

            <!-- ACTIONS -->

            <div class="flex items-center gap-5 mt-4 text-sm">

                @if (auth()->id() == $comment->user_id)
                    <button type="button" class="editCommentBtn text-[#123f5e] hover:underline"
                        data-id="{{ $comment->id }}" data-content="{{ $comment->content }}">

                        Edit

                    </button>
                @endif

                @if (auth()->id() == $comment->user_id || in_array(auth()->user()->role, ['admin', 'officer']))
                    <form action="{{ route('forums.comments.destroy', $comment) }}" method="POST"
                        onsubmit="return confirm('Delete this comment?')">

                        @csrf

                        @method('DELETE')

                        <button class="text-red-600 hover:underline">

                            Delete

                        </button>

                    </form>
                @endif

            </div>

            <!-- REPLY FORM -->

            @if (!$forumPost->is_locked)
                <form action="{{ route('forums.comments.reply', $comment) }}" method="POST" class="mt-5">

                    @csrf

                    <textarea name="content" rows="2" placeholder="Write a reply..."
                        class="w-full border rounded-lg px-3 py-2 text-sm resize-none"></textarea>

                    <div class="mt-2 flex justify-end">

                        <button class="bg-[#123f5e] text-white px-4 py-2 rounded-lg text-sm">

                            Reply

                        </button>

                    </div>

                </form>
            @endif

            <!-- REPLIES -->

            @foreach ($comment->replies as $reply)
                <div class="ml-10 mt-6 border-l-2 border-[#cfd9e5] pl-5">

                    <div class="flex justify-between items-start">

                        <div>

                            <h5 class="font-semibold text-sm text-gray-800">

                                {{ $reply->user->memberProfile->fullName() }}

                            </h5>

                            <p class="text-xs text-gray-500 mt-1">

                                {{ $reply->created_at->diffForHumans() }}

                                @if ($reply->is_edited)
                                    • Edited
                                @endif

                            </p>

                        </div>

                    </div>

                    <div class="mt-3 text-sm text-gray-700">

                        {{ $reply->content }}

                    </div>

                    <div class="flex items-center gap-5 mt-3 text-xs">

                        @if (auth()->id() == $reply->user_id)
                            <button type="button" class="editCommentBtn text-[#123f5e] hover:underline"
                                data-id="{{ $reply->id }}" data-content="{{ $reply->content }}">

                                Edit

                            </button>
                        @endif

                        @if (auth()->id() == $reply->user_id || in_array(auth()->user()->role, ['admin', 'officer']))
                            <form action="{{ route('forums.comments.destroy', $reply) }}" method="POST"
                                onsubmit="return confirm('Delete this reply?')">

                                @csrf

                                @method('DELETE')

                                <button class="text-red-600 hover:underline">

                                    Delete

                                </button>

                            </form>
                        @endif

                    </div>

                </div>
            @endforeach

        </div>

    @empty

        <div class="p-10 text-center text-gray-500">

            No comments yet. Be the first to join the discussion.

        </div>

    @endforelse

</div>
