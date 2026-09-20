@if ($posts->count())

    <div id="forumFeed" class="space-y-4">

        @foreach ($posts as $post)
            @include('member.forums.partials.post-card', [
                'post' => $post,
            ])
        @endforeach

    </div>

    @if ($posts->hasMorePages())
        <div id="forumLoadMore" class="flex items-center justify-center py-6 text-sm text-gray-500">

            <div id="forumLoadingSpinner" class="hidden items-center gap-2">

                <svg class="h-5 w-5 animate-spin text-[#123f5e]" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">

                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4">
                    </circle>

                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                    </path>

                </svg>

                <span>Loading more posts...</span>

            </div>

        </div>
    @endif
@else
    @include('member.forums.partials.empty-state')

@endif
