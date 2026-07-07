@if ($posts->count())

    @foreach ($posts as $post)
        @include('member.forums.partials.post-card', [
            'post' => $post,
        ])
    @endforeach

    <div class="mt-8">

        {{ $posts->links() }}

    </div>
@else
    @include('member.forums.partials.empty-state')

@endif
