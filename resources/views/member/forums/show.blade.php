@extends('layouts.member')

@section('title', $forumPost->title)

@section('content')

    <div class="max-w-5xl mx-auto">

        <!-- Back Button -->

        <div class="mb-5">

            <a href="{{ route('forums.index') }}" class="text-sm text-[#123f5e] hover:underline">

                ← Back to Discussions

            </a>

        </div>

        <!-- Discussion -->

        @include('member.forums.partials.discussion-card')

        <!-- Comments -->

        <div class="mt-6">

            @include('member.forums.partials.comments-section')
            @include('member.forums.partials.edit-comment')

        </div>

    </div>

@endsection
