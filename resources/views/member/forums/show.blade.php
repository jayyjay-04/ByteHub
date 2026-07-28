@extends('layouts.member')

@section('title', $forumPost->title)

@section('content')

    <div class="max-w-5xl mx-auto h-[calc(100vh-120px)] flex flex-col">

        <!-- Back Button -->

        <div class="mb-5 shrink-0">

            <a href="{{ route('forums.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-gray-200 shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 transition">

                <img src="{{ asset('Images/Member-Side/Forums/back.png') }}" alt="Back" class="w-5 h-5">

                Back

            </a>

        </div>

        <!-- Scrollable Page -->

        <div class="flex-1 overflow-y-auto pr-2">

            @include('member.forums.partials.discussion-card')

            <div class="mt-8">

                @include('member.forums.partials.comments-section')

                @include('member.forums.partials.edit-comment')

            </div>

        </div>

    </div>

@endsection
