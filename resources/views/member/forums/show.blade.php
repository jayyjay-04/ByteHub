@extends('layouts.member')

@section('title', $forumPost->title)

@section('content')

    <div class="mx-auto flex h-[calc(100vh-120px)] w-full max-w-5xl flex-col overflow-hidden px-1 sm:px-2">

        <!-- BACK BUTTON -->

        <div class="mb-3 shrink-0 pt-1 sm:mb-5">

            <a href="{{ route('forums.index') }}"
                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 sm:gap-2 sm:rounded-xl sm:px-4 sm:text-sm">

                <img src="{{ asset('Images/Member-Side/Forums/back.png') }}" alt="Back" class="h-4 w-4 sm:h-5 sm:w-5">

                Back

            </a>

        </div>


        <!-- SCROLLABLE PAGE -->

        <div class="min-h-0 flex-1 overflow-y-auto overflow-x-hidden pr-0 sm:pr-2">

            @include('member.forums.partials.discussion-card')

            <div class="mt-5 sm:mt-8">

                @include('member.forums.partials.comments-section')

                @include('member.forums.partials.edit-comment')

            </div>

        </div>

    </div>

@endsection
