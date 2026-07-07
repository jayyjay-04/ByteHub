@extends('layouts.dashboard')

@section('page-title', 'Events Management')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <!-- MAIN PAGE CONTAINER -->

    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-2">

        <!-- HEADER -->

        <div class="flex-shrink-0">

            <h1 class="text-4xl font-bold text-gray-900">

                Events Management

            </h1>

            <p class="text-gray-500 mt-1">

                Create, edit, manage, and post organizational events.

            </p>

        </div>


        <!-- FILTER BAR -->

        <div class="bg-white border rounded-xl p-3 shadow-sm flex-shrink-0">

            <div class="flex justify-between items-center">

                <!-- FILTER LINKS -->

                <div class="flex gap-6 text-sm">

                    <a href="{{ route('admin.events.index') }}"
                        class="{{ !request('filter') ? 'font-semibold border-b-2 border-[#123f5e] pb-2 text-[#123f5e]' : 'text-gray-500' }}">

                        All Events

                    </a>


                    <a href="{{ route('admin.events.index', ['filter' => 'upcoming']) }}"
                        class="{{ request('filter') == 'upcoming'
                            ? 'font-semibold border-b-2 border-[#123f5e] pb-2 text-[#123f5e]'
                            : 'text-gray-500' }}">

                        Upcoming

                    </a>


                    <a href="{{ route('admin.events.index', ['filter' => 'present']) }}"
                        class="{{ request('filter') == 'present'
                            ? 'font-semibold border-b-2 border-[#123f5e] pb-2 text-[#123f5e]'
                            : 'text-gray-500' }}">

                        Present

                    </a>


                    <a href="{{ route('admin.events.index', ['filter' => 'finished']) }}"
                        class="{{ request('filter') == 'finished'
                            ? 'font-semibold border-b-2 border-[#123f5e] pb-2 text-[#123f5e]'
                            : 'text-gray-500' }}">

                        Finished

                    </a>

                </div>


                <!-- SEARCH + BUTTON -->

                <div class="flex items-center gap-3">

                    <form method="GET">

                        @if (request('filter'))
                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                        @endif

                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events..."
                            class="h-10 border rounded-lg px-4 text-sm w-64">

                    </form>


                    <button onclick="openCreateModal()" class="h-10 px-4 bg-[#123f5e] text-white rounded-lg text-sm">

                        + Create Event

                    </button>

                </div>

            </div>

        </div>


        <!-- STATS -->

        <div class="flex-shrink-0">

            @include('admin.events.partials.stats-cards')

        </div>


        <!-- TABLE SECTION -->

        <div class="flex-shrink-0">

            @include('admin.events.partials.events-table')

        </div>


        <!-- MODALS -->

        @include('admin.events.partials.create-modal')

        @include('admin.events.partials.edit-modal')

        @include('admin.events.partials.participants-modal')

        @include('admin.events.partials.scan-modal')

        @include('admin.events.partials.event-details-modal')


        <!-- SUCCESS ALERT -->

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const successAlert =
                    document.getElementById('successAlert');

                if (successAlert) {

                    setTimeout(() => {

                        successAlert.style.transition =
                            'opacity 0.5s ease';

                        successAlert.style.opacity = '0';

                        setTimeout(() => {

                            successAlert.remove();

                        }, 500);

                    }, 5000);

                }

            });
        </script>

    </div>

@endsection
