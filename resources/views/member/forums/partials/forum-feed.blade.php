@if ($posts->count())

    <div class="space-y-4">

        @foreach ($posts as $post)
            @include('member.forums.partials.post-card', [
                'post' => $post,
            ])
        @endforeach

    </div>


    <!-- PAGINATION -->

    <div class="mt-6 overflow-x-auto">

        {{ $posts->links() }}

    </div>
@else
    @include('member.forums.partials.empty-state')

@endif
