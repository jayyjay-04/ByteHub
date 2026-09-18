@extends('layouts.dashboard')

@section('page-title', 'Events Management')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <!-- MAIN PAGE CONTAINER -->

    <div class="h-[calc(100vh-120px)] flex flex-col gap-3 sm:gap-4 overflow-y-auto overflow-x-hidden pr-1 sm:pr-2">

        <!-- HEADER -->

        <div class="flex-shrink-0">

            <h1 class="text-2xl sm:text-4xl font-bold text-gray-900">

                Events Management

            </h1>

            <p class="text-[11px] sm:text-base text-gray-500 mt-1">

                Create, edit, manage, and post organizational events.

            </p>

        </div>


        <!-- STATS -->

        <div class="flex-shrink-0">

            @include('admin.events.partials.stats-cards')

        </div>


        <!-- FILTER BAR -->

        <div class="bg-white border rounded-xl p-3 sm:p-3 shadow-sm flex-shrink-0">

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">

                <!-- FILTER LINKS -->

                <div
                    class="flex gap-4 sm:gap-6 text-[11px] sm:text-sm overflow-x-auto whitespace-nowrap pb-1 sm:pb-0 scrollbar-hide">

                    <a href="{{ route('admin.events.index') }}"
                        class="shrink-0 {{ !request('filter') ? 'font-semibold border-b-2 border-[#123f5e] pb-1 sm:pb-2 text-[#123f5e]' : 'text-gray-500' }}">

                        All Events

                    </a>


                    <a href="{{ route('admin.events.index', ['filter' => 'upcoming']) }}"
                        class="shrink-0 {{ request('filter') == 'upcoming'
                            ? 'font-semibold border-b-2 border-[#123f5e] pb-1 sm:pb-2 text-[#123f5e]'
                            : 'text-gray-500' }}">

                        Upcoming

                    </a>


                    <a href="{{ route('admin.events.index', ['filter' => 'present']) }}"
                        class="shrink-0 {{ request('filter') == 'present'
                            ? 'font-semibold border-b-2 border-[#123f5e] pb-1 sm:pb-2 text-[#123f5e]'
                            : 'text-gray-500' }}">

                        Present

                    </a>


                    <a href="{{ route('admin.events.index', ['filter' => 'finished']) }}"
                        class="shrink-0 {{ request('filter') == 'finished'
                            ? 'font-semibold border-b-2 border-[#123f5e] pb-1 sm:pb-2 text-[#123f5e]'
                            : 'text-gray-500' }}">

                        Finished

                    </a>

                </div>


                <!-- SEARCH + BUTTONS -->

                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 w-full sm:w-auto">

                    <!-- SEARCH -->

                    <form method="GET" class="w-full sm:w-auto">

                        @if (request('filter'))
                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                        @endif


                        <div class="relative w-full">

                            <img src="{{ asset('Images/event-mngt-imgs/search (1).png') }}" alt="Search"
                                class="absolute left-3 top-1/2 h-4 w-4 sm:h-5 sm:w-5 -translate-y-1/2 object-contain">

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search events..."
                                class="h-9 sm:h-10
                                       w-full sm:w-64
                                       rounded-lg
                                       border
                                       pl-9 sm:pl-11
                                       pr-4
                                       text-[11px] sm:text-sm
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-[#123f5e]/20">

                        </div>

                    </form>


                    <!-- MOBILE BUTTON ROW -->

                    <div class="flex items-center gap-2 w-full sm:w-auto">

                        <!-- CREATE EVENT -->

                        <button onclick="openCreateModal()"
                            class="flex flex-1 sm:flex-none
                                   h-9 sm:h-10
                                   items-center justify-center
                                   gap-1.5 sm:gap-2
                                   rounded-lg
                                   bg-[#123f5e]
                                   px-3 sm:px-4
                                   text-[10px] sm:text-sm
                                   text-white
                                   transition
                                   hover:bg-[#0f3650]
                                   whitespace-nowrap">

                            <img src="{{ asset('Images/event-mngt-imgs/plus.png') }}" alt="Create"
                                class="h-3.5 w-3.5 sm:h-4 sm:w-4 object-contain">

                            Create Event

                        </button>


                        <!-- ARCHIVED -->

                        <button type="button" onclick="openArchivedEventsModal()"
                            class="flex-1 sm:flex-none
                                   h-9 sm:h-10
                                   px-3 sm:px-5
                                   bg-[#9EB4C5]
                                   hover:bg-[#4D6E88]
                                   text-white
                                   rounded-lg
                                   text-[10px] sm:text-sm
                                   transition
                                   whitespace-nowrap">

                            Archived

                        </button>

                    </div>

                </div>

            </div>

        </div>


        <!-- TABLE SECTION -->

        <div class="flex-shrink-0 min-w-0">

            @include('admin.events.partials.events-table')

        </div>

        @if ($events->hasPages())
            <div class="px-4 pb-4">
                {{ $events->onEachSide(1)->links() }}
            </div>
        @endif


        <!-- MODALS -->

        @include('admin.events.partials.create-modal')

        @include('admin.events.partials.edit-modal')

        @include('admin.events.partials.participants-modal')

        @include('admin.events.partials.scan-modal')

        @include('admin.events.partials.event-details-modal')

        @include('admin.events.partials.report-modal')

        @include('admin.events.partials.archived-events-modal')


        <!-- SUCCESS ALERT -->

        <!-- Archived Payments Modal -->
        <div id="archivedPaymentsModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

            <div class="bg-white rounded-xl shadow-xl w-[1000px] max-h-[85vh] overflow-hidden flex flex-col">

                <!-- HEADER -->
                <div class="flex items-center justify-between px-6 py-4 border-b">

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            Archived Payments
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Restore archived payments or permanently delete them.
                        </p>
                    </div>

                    <button type="button" onclick="closeArchivedPaymentsModal()"
                        class="text-gray-500 hover:text-gray-700 text-2xl">
                        &times;
                    </button>

                </div>

                <!-- CONTENT -->
                <div id="archivedPaymentsContent" class="flex-1 overflow-y-auto p-6">
                    <div class="text-center text-gray-500 py-10">
                        Loading...
                    </div>
                </div>

            </div>

        </div>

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


    <script>
        function openArchivedEventsModal() {

            fetch("{{ route('admin.events.archived') }}")

                .then(response => response.text())

                .then(html => {

                    document
                        .getElementById("archivedEventsContent")
                        .innerHTML = html;

                    document
                        .getElementById("archivedEventsModal")
                        .classList
                        .remove("hidden");

                });

        }


        function closeArchivedEventsModal() {

            document
                .getElementById("archivedEventsModal")
                .classList
                .add("hidden");

        }
    </script>

@endsection
