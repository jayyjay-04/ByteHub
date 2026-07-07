@extends('layouts.member')

@section('title', 'Forums')

@section('content')

    <div class="max-w-7xl mx-auto">

        <!-- PAGE HEADER -->

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

            <div>

                <h1 class="text-3xl font-bold text-gray-800">

                    Discussion Forums

                </h1>

                <p class="text-sm text-gray-500 mt-1">

                    Connect, discuss, and collaborate with fellow BSIT students.

                </p>

            </div>

            <button id="createPostBtn"
                class="bg-[#123f5e] hover:bg-[#0f3650] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition">

                + Create Post

            </button>

        </div>

        <!-- SEARCH & FILTER -->

        <div class="bg-white rounded-xl border border-[#cfd9e5] p-4 shadow-sm">

            <div class="flex flex-col lg:flex-row gap-4 lg:items-center lg:justify-between">

                <!-- Search -->

                <form method="GET" action="{{ route('forums.index') }}" class="flex-1">

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search discussions..."
                        class="w-full border border-[#cfd9e5] rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

                </form>

                <!-- Categories -->

                <div class="flex flex-wrap gap-2">

                    <a href="{{ route('forums.index') }}"
                        class="{{ request('category') ? 'bg-white text-gray-700 border border-[#cfd9e5]' : 'bg-[#123f5e] text-white' }} px-4 py-2 rounded-full text-sm transition">

                        All

                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ route('forums.index', ['category' => $category->id]) }}"
                            class="{{ request('category') == $category->id ? 'bg-[#123f5e] text-white' : 'bg-white text-gray-700 border border-[#cfd9e5]' }} px-4 py-2 rounded-full text-sm transition hover:bg-[#123f5e] hover:text-white">

                            {{ $category->name }}

                        </a>
                    @endforeach

                </div>

            </div>

        </div>

        <!-- FORUM FEED -->

        <div class="mt-6">

            @include('member.forums.partials.forum-feed')

        </div>

    </div>

    @include('member.forums.partials.create-post')

    @push('scripts')
        @include('member.forums.scripts.forum-js')
    @endpush

@endsection
