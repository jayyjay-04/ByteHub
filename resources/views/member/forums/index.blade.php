@extends('layouts.member')

@section('title', 'Forums')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <div id="forumScrollContainer"
        class="mx-auto h-[calc(100vh-120px)] w-full max-w-6xl overflow-y-auto overflow-x-hidden px-1 py-2 sm:px-2">

        <!-- SEARCH BAR + CREATE POST -->

        <div class="mb-4 flex w-full min-w-0 items-stretch gap-2 sm:mb-5 sm:gap-3">

            <!-- SEARCH -->

            <form method="GET" action="{{ route('forums.index') }}" class="min-w-0 flex-1">

                <div
                    class="flex h-10 w-full items-center overflow-hidden rounded-xl border border-[#cfd9e5] bg-white shadow-md">

                    <div class="shrink-0 px-3 text-[#123f5e] sm:px-4">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0a7 7 0 0114 0z" />

                        </svg>

                    </div>

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Find a topic"
                        class="h-full min-w-0 flex-1 border-0 bg-transparent px-1 text-xs focus:outline-none focus:ring-0 placeholder:text-gray-400 sm:text-sm">

                </div>

            </form>


            <!-- CREATE POST -->

            <button id="createPostBtn" type="button"
                class="flex h-10 shrink-0 items-center justify-center gap-1.5 rounded-xl bg-[#123f5e] px-3 text-xs font-medium text-white shadow-md transition hover:bg-[#0f3650] sm:gap-2 sm:px-6 sm:text-sm">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />

                </svg>

                <span class="whitespace-nowrap">
                    Create a post
                </span>

            </button>

        </div>


        <!-- FORUM FEED -->

        @include('member.forums.partials.forum-feed')

    </div>


    @include('member.forums.partials.create-post')

    @include('member.forums.partials.edit-post-modal')

    @include('member.forums.partials.report-modal')

    @include('member.forums.partials.delete-post-modal')

    @push('scripts')
        @include('member.forums.scripts.forum-js')
    @endpush

@endsection
