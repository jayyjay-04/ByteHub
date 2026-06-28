@extends('layouts.app')

@section('content')
    <div class="p-8">

        <!-- ALERT MESSAGES -->

        <x-alert-error />

        <x-alert-success />


        <!-- HEADER -->

        <div class="flex justify-between items-center mb-6">

            <div>

                <h1 class="text-4xl font-bold text-gray-800">

                    Events Management

                </h1>

                <p class="text-gray-500 mt-1">

                    Create, edit, manage, and post organizational events.

                </p>

            </div>

            <button onclick="openCreateModal()" class="bg-[#123f5e] text-white px-5 py-3 rounded-lg">

                + Create Events

            </button>

        </div>


        <!-- FILTER BAR -->

        <div class="bg-white border rounded-xl p-4 mb-5 flex justify-between items-center">

            <div class="flex gap-6 text-sm">

                <!-- ALL EVENTS -->

                <a href="{{ route('admin.events.index') }}"
                    class="{{ !request('filter') ? 'font-semibold border-b-2 border-[#123f5e] pb-2 text-[#123f5e]' : 'text-gray-500' }}">

                    All Events

                </a>


                <!-- UPCOMING -->

                <a href="{{ route('admin.events.index', ['filter' => 'upcoming']) }}"
                    class="{{ request('filter') == 'upcoming'
                        ? 'font-semibold border-b-2 border-[#123f5e] pb-2 text-[#123f5e]'
                        : 'text-gray-500' }}">

                    Upcoming

                </a>


                <!-- PRESENT -->

                <a href="{{ route('admin.events.index', ['filter' => 'present']) }}"
                    class="{{ request('filter') == 'present'
                        ? 'font-semibold border-b-2 border-[#123f5e] pb-2 text-[#123f5e]'
                        : 'text-gray-500' }}">

                    Present

                </a>


                <!-- FINISHED -->

                <a href="{{ route('admin.events.index', ['filter' => 'finished']) }}"
                    class="{{ request('filter') == 'finished'
                        ? 'font-semibold border-b-2 border-[#123f5e] pb-2 text-[#123f5e]'
                        : 'text-gray-500' }}">

                    Finished

                </a>

            </div>


            <!-- SEARCH -->

            <form method="GET">

                @if (request('filter'))
                    <input type="hidden" name="filter" value="{{ request('filter') }}">
                @endif

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events by title..."
                    class="border rounded-lg px-4 py-2 w-72">

            </form>

        </div>


        <!-- STATS -->

        @include('admin.events.partials.stats-cards')


        <!-- EVENTS TABLE -->

        @include('admin.events.partials.events-table')


        <!-- CREATE MODAL -->

        @include('admin.events.partials.create-modal')


        <!-- EDIT MODAL -->

        @include('admin.events.partials.edit-modal')


        <!-- VIEW PARTICIPANTS MODAL -->

        @include('admin.events.partials.participants-modal')


        <!-- QR SCANNER MODAL -->

        @include('admin.events.partials.scan-modal')

        <!-- VIEW EVENTS DETAILS MODAL -->

        @include('admin.events.partials.event-details-modal')

    </div>
@endsection
