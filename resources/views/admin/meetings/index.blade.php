@extends('layouts.dashboard')

@section('page-title', 'Meetings & Announcements')

@section('content')

    <x-alert-success />

    <x-alert-error />

    @php
        $canManageMeetings =
            auth()->user()->role === 'admin' || in_array(auth()->user()->officer_position, ['president', 'secretary']);

        $canViewMeetings =
            auth()->user()->role === 'admin' || in_array(auth()->user()->officer_position, ['president', 'secretary']);
    @endphp

    <div class="h-[calc(100vh-120px)] flex flex-col gap-5 overflow-y-auto overflow-x-hidden pr-2">

        <!-- HEADER -->

        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-3xl font-bold text-gray-800">

                    Meetings & Announcements

                </h1>

                <p class="mt-2 text-gray-500">

                    Manage virtual meetings and organization announcements.

                </p>

            </div>

        </div>


        <!-- MODULE TABS -->

        <div class="flex justify-center">

            <div class="flex w-[420px] rounded-xl border border-gray-200 bg-white p-1 shadow-sm">

                <!-- MEETINGS TAB -->

                <button type="button" id="meetingsTabButton"
                    onclick="{{ $canViewMeetings ? "switchManagementTab('meetings')" : 'showNoAccessMessage()' }}"
                    class="flex-1 rounded-lg px-5 py-2.5 text-sm font-semibold transition
                    {{ $canViewMeetings ? 'bg-[#123f5e] text-white' : 'text-gray-500 hover:text-[#123f5e]' }}">

                    Meetings

                </button>


                <!-- ANNOUNCEMENTS TAB -->

                <button type="button" id="announcementsTabButton" onclick="switchManagementTab('announcements')"
                    class="flex-1 rounded-lg px-5 py-2.5 text-sm font-semibold transition
                    {{ !$canViewMeetings ? 'bg-[#123f5e] text-white' : 'text-gray-500 hover:text-[#123f5e]' }}">

                    Announcements

                </button>

            </div>

        </div>


        <!-- ================================================================ -->
        <!-- MEETINGS TAB -->
        <!-- ================================================================ -->

        <div id="meetingsManagementTab" class="{{ $canViewMeetings ? 'space-y-5' : 'hidden space-y-5' }}">

            <!-- HEADER -->

            <div class="flex items-center justify-between">

                <div>

                    <h2 class="text-xl font-semibold text-gray-800">

                        Meetings

                    </h2>

                    <p class="mt-1 text-sm text-gray-500">

                        Post and manage virtual meeting links for scheduled discussions.

                    </p>

                </div>

                @if ($canManageMeetings)
                    <button type="button" onclick="openCreateMeetingModal()"
                        class="rounded-xl bg-[#123f5e] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f3650]">

                        + Create Meeting Link

                    </button>
                @endif

            </div>


            <!-- MEETING FILTERS -->

            <form method="GET" class="rounded-2xl border border-gray-200 bg-white px-6 py-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-12">

                        <button type="submit" name="status" value="all"
                            class="pb-3 text-sm transition
                            {{ request('status', 'all') == 'all'
                                ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                                : 'text-gray-500' }}">

                            All Links

                        </button>

                        <button type="submit" name="status" value="upcoming"
                            class="pb-3 text-sm transition
                            {{ request('status') == 'upcoming'
                                ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                                : 'text-gray-500' }}">

                            Upcoming

                        </button>

                        <button type="submit" name="status" value="ongoing"
                            class="pb-3 text-sm transition
                            {{ request('status') == 'ongoing'
                                ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                                : 'text-gray-500' }}">

                            On-going

                        </button>

                        <button type="submit" name="status" value="finished"
                            class="pb-3 text-sm transition
                            {{ request('status') == 'finished'
                                ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                                : 'text-gray-500' }}">

                            Finished

                        </button>

                    </div>


                    <!-- SEARCH -->

                    <div class="relative">

                        <img src="{{ asset('Images/event-mngt-imgs/search (1).png') }}" alt="Search"
                            class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search meeting title..." onchange="this.form.submit()"
                            class="h-11 w-72 rounded-lg border border-gray-300 pl-11 pr-4 text-sm focus:border-[#123f5e] focus:outline-none">

                    </div>

                </div>

            </form>


            <!-- MEETINGS -->

            <div class="space-y-4">

                @forelse($meetings as $meeting)
                    @include('admin.meetings.partials.meeting-card', [
                        'canManageMeetings' => $canManageMeetings,
                    ])

                @empty

                    <div class="rounded-2xl border border-dashed border-gray-300 bg-white py-20 text-center">

                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-gray-300" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2v12a2 2 0 002 2z" />

                        </svg>

                        <h2 class="mt-5 text-xl font-semibold text-gray-700">

                            No Meeting Links

                        </h2>

                        <p class="mt-2 text-gray-500">

                            Create your first meeting link.

                        </p>

                    </div>
                @endforelse

            </div>

        </div>


        <!-- ================================================================ -->
        <!-- ANNOUNCEMENTS TAB -->
        <!-- ================================================================ -->

        <div id="announcementsManagementTab" class="{{ !$canViewMeetings ? 'space-y-5' : 'hidden space-y-5' }}">

            <!-- HEADER -->

            <div class="flex items-center justify-between">

                <div>

                    <h2 class="text-xl font-semibold text-gray-800">

                        Announcements

                    </h2>

                    <p class="mt-1 text-sm text-gray-500">

                        Create and manage announcements for organization members.

                    </p>

                </div>


                <button type="button" onclick="openCreateAnnouncementModal()"
                    class="rounded-xl bg-[#123f5e] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f3650]">

                    + Create Announcement

                </button>

            </div>


            <!-- ANNOUNCEMENTS -->

            <div class="space-y-4">

                @forelse($announcements as $announcement)
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-start justify-between gap-5">

                            <!-- CONTENT -->

                            <div class="min-w-0 flex-1">

                                <div class="flex items-center gap-2">

                                    <h3 class="text-lg font-semibold text-gray-800">

                                        {{ $announcement->title }}

                                    </h3>


                                    @if ($announcement->pinned)
                                        <span
                                            class="rounded-full bg-yellow-100 px-2.5 py-1 text-[10px] font-semibold text-yellow-700">

                                            Pinned

                                        </span>
                                    @endif

                                </div>


                                <div class="mt-2 flex items-center gap-2">

                                    <span
                                        class="rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-600">

                                        {{ ucfirst($announcement->category) }}

                                    </span>

                                    @if ($announcement->meeting_id)
                                        <span
                                            class="rounded-full bg-blue-100 px-2.5 py-1 text-[10px] font-semibold text-blue-700">

                                            Meeting Announcement

                                        </span>
                                    @endif

                                </div>


                                <p class="mt-3 line-clamp-2 text-sm text-gray-600">

                                    {{ $announcement->body }}

                                </p>


                                <div class="mt-3 text-xs text-gray-400">

                                    Posted
                                    {{ $announcement->created_at->format('M d, Y h:i A') }}

                                    @if ($announcement->creator)
                                        by

                                        {{ optional($announcement->creator->memberProfile)->fullName() ?? $announcement->creator->username }}
                                    @endif

                                </div>

                            </div>


                            <!-- ACTIONS -->

                            <div class="flex shrink-0 items-center gap-2">

                                <!-- EDIT -->

                                @if (!$announcement->meeting_id)
                                    <button type="button"
                                        class="editAnnouncementBtn rounded-lg border border-gray-200 px-3 py-2 text-xs text-gray-600 transition hover:bg-gray-50"
                                        data-id="{{ $announcement->id }}" data-title="{{ $announcement->title }}"
                                        data-category="{{ $announcement->category }}"
                                        data-body="{{ $announcement->body }}"
                                        data-pinned="{{ $announcement->pinned ? 1 : 0 }}">

                                        Edit

                                    </button>
                                @endif


                                <!-- PIN -->

                                <form action="{{ route('announcements.toggle-pin', $announcement) }}" method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="rounded-lg border border-gray-200 px-3 py-2 text-xs text-gray-600 transition hover:bg-gray-50">

                                        {{ $announcement->pinned ? 'Unpin' : 'Pin' }}

                                    </button>

                                </form>


                                <!-- DELETE -->

                                <form action="{{ route('announcements.destroy', $announcement) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this announcement?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="rounded-lg border border-red-200 px-3 py-2 text-xs text-red-600 transition hover:bg-red-50">

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="rounded-2xl border border-dashed border-gray-300 bg-white py-20 text-center">

                        <h2 class="text-xl font-semibold text-gray-700">

                            No Announcements

                        </h2>

                        <p class="mt-2 text-gray-500">

                            Create your first announcement.

                        </p>

                    </div>
                @endforelse

            </div>

        </div>

    </div>


    <!-- MEETING MODALS -->

    @if ($canManageMeetings)
        @include('admin.meetings.partials.create-modal')

        @include('admin.meetings.partials.edit-modal')
    @endif


    <!-- ANNOUNCEMENT MODALS -->

    @include('admin.meetings.partials.create-announcement-modal')

    @include('admin.meetings.partials.edit-announcement-modal')


    <!-- SCRIPTS -->

    @include('admin.meetings.partials.scripts')


    <!-- PRO MEETING ACCESS RESTRICTION -->

    @if (!$canViewMeetings)
        <script>
            function showNoAccessMessage() {
                alert('You do not have access to this feature.');
            }
        </script>
    @endif

@endsection
