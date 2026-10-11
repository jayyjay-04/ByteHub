@extends('layouts.dashboard')

@section('page-title', 'Members Management')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-hidden">

        <!-- HEADER -->

        <div>

            <h1 class="text-4xl font-bold text-gray-900">
                Members Management
            </h1>

            <p class="text-gray-500 mt-1">
                View, search, and manage all users.
            </p>

        </div>


        <!-- FILTERS -->

        <div class="flex-shrink-0 rounded-xl border bg-white p-3 shadow-sm">

            <form method="GET" id="memberFiltersForm">

                <div class="flex flex-wrap items-center gap-3">

                    <!-- SEARCH -->

                    <div class="w-full min-w-[230px] lg:w-[270px]">

                        <div class="relative">

                            <img src="{{ asset('Images/event-mngt-imgs/search (1).png') }}" alt="Search"
                                class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search name, email, or student ID..."
                                class="h-10 w-full rounded-lg border pl-11 pr-4 text-sm">

                        </div>

                    </div>


                    <!-- YEAR -->

                    <select name="year_level" id="yearLevelFilter"
                        class="h-10 w-full rounded-lg border px-3 text-sm sm:w-[150px]">

                        <option value="">
                            All Year Levels
                        </option>

                        <option value="1st Year" {{ request('year_level') == '1st Year' ? 'selected' : '' }}>
                            1st Year
                        </option>

                        <option value="2nd Year" {{ request('year_level') == '2nd Year' ? 'selected' : '' }}>
                            2nd Year
                        </option>

                        <option value="3rd Year" {{ request('year_level') == '3rd Year' ? 'selected' : '' }}>
                            3rd Year
                        </option>

                        <option value="4th Year" {{ request('year_level') == '4th Year' ? 'selected' : '' }}>
                            4th Year
                        </option>

                    </select>


                    <!-- SECTION -->

                    <select name="section" id="sectionFilter"
                        class="h-10 w-full rounded-lg border px-3 text-sm sm:w-[135px]">

                        <option value="">
                            All Sections
                        </option>

                        @foreach ($sections as $section)
                            <option value="{{ $section }}" {{ request('section') === $section ? 'selected' : '' }}>
                                {{ $section }}
                            </option>
                        @endforeach

                    </select>


                    <!-- ROLE -->

                    <select name="role" id="roleFilter" class="h-10 w-full rounded-lg border px-3 text-sm sm:w-[130px]">

                        <option value="" {{ request('role') == '' ? 'selected' : '' }}>
                            All Roles
                        </option>

                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="officer" {{ request('role') == 'officer' ? 'selected' : '' }}>
                            Officer
                        </option>

                        <option value="member" {{ request('role') == 'member' ? 'selected' : '' }}>
                            Member
                        </option>

                        <option value="applicant" {{ request('role') == 'applicant' ? 'selected' : '' }}>
                            Applicant
                        </option>

                    </select>


                    <!-- STATUS -->

                    <select name="status" id="statusFilter"
                        class="h-10 w-full rounded-lg border px-3 text-sm sm:w-[140px]">

                        <option value="" {{ request('status') == '' ? 'selected' : '' }}>
                            All Statuses
                        </option>

                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>
                            Suspended
                        </option>

                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>


                    <!-- SORT -->

                    <select name="sort" id="sortFilter" class="h-10 w-full rounded-lg border px-3 text-sm sm:w-[150px]">

                        <option value="az" {{ request('sort', 'az') === 'az' ? 'selected' : '' }}>
                            A-Z
                        </option>

                        <option value="za" {{ request('sort', 'az') === 'za' ? 'selected' : '' }}>
                            Z-A
                        </option>

                        <option value="oldest" {{ request('sort', 'az') === 'oldest' ? 'selected' : '' }}>
                            Oldest to Newest
                        </option>

                        <option value="newest" {{ request('sort', 'az') === 'newest' ? 'selected' : '' }}>
                            Newest to Oldest
                        </option>

                    </select>


                    <!-- ACTION BUTTONS -->

                    <div class="ml-auto flex flex-wrap items-center gap-3">

                        <!-- APPLY / CLEAR FILTERS -->

                        <button type="button" id="filterButton"
                            class="h-10 whitespace-nowrap rounded-lg bg-[#123f5e] px-5 text-sm text-white transition hover:bg-[#0f3650]">
                            Apply Filters
                        </button>


                        <!-- CREATE REPORT -->

                        <a href="{{ route('admin.members.reports.generate', request()->except('page')) }}" target="_blank"
                            class="flex h-10 items-center whitespace-nowrap rounded-lg bg-green-600 px-5 text-sm text-white transition hover:bg-green-700">
                            Create Report
                        </a>


                        <!-- MEMBERSHIP ARCHIVE -->

                        <a href="{{ route('admin.members.membership-archive') }}"
                            class="flex h-10 items-center whitespace-nowrap rounded-lg bg-[#123f5e] px-5 text-sm text-white transition hover:bg-[#0f3650]">
                            Membership Archive
                        </a>


                        <!-- ARCHIVED ACCOUNTS -->

                        <button type="button" onclick="openArchivedModal()"
                            class="h-10 whitespace-nowrap rounded-lg bg-[#9EB4C5] px-5 text-sm text-white transition hover:bg-[#4D6E88]">
                            Archived
                        </button>

                    </div>

                </div>

            </form>

        </div>


        <!-- TABLE AREA -->

        <div class="flex-1 overflow-hidden">

            @include('admin.members.partials.members-table')

        </div>


        <!-- PAGINATION -->

        <div class="flex justify-end flex-shrink-0">

            {{ $members->links() }}

        </div>


        <!-- EDIT MODAL -->

        @include('admin.members.partials.edit-member-modal')


        <!-- VIEW MODAL -->

        @include('admin.members.partials.view-member-modal')


        <!-- ARCHIVED MODAL -->

        @include('admin.members.partials.archived-members-modal')

    </div>


    <script>
        /*
            |--------------------------------------------------------------------------
            | Archived Members Modal
            |--------------------------------------------------------------------------
            */

        function openArchivedModal() {

            fetch("{{ route('admin.members.archived') }}")

                .then(response => response.text())

                .then(html => {

                    document
                        .getElementById('archivedMembersContent')
                        .innerHTML = html;

                    document
                        .getElementById('archivedMembersModal')
                        .classList
                        .remove('hidden');

                });

        }


        function closeArchivedModal() {

            document
                .getElementById('archivedMembersModal')
                .classList
                .add('hidden');

        }


        /*
        |--------------------------------------------------------------------------
        | Filter Elements
        |--------------------------------------------------------------------------
        */

        const memberFiltersForm =
            document.getElementById('memberFiltersForm');

        const yearLevelFilter =
            document.getElementById('yearLevelFilter');

        const sectionFilter =
            document.getElementById('sectionFilter');

        const sortFilter =
            document.getElementById('sortFilter');

        const filterButton =
            document.getElementById('filterButton');


        /*
        |--------------------------------------------------------------------------
        | Determine Active Filters
        |--------------------------------------------------------------------------
        |
        | A-Z is the default sort, so sort=az does NOT count as an
        | active filter.
        |
        */

        const params =
            new URLSearchParams(window.location.search);

        const hasActiveFilters =
            params.has('search') ||
            params.has('year_level') ||
            params.has('section') ||
            params.has('role') ||
            params.has('status') ||
            params.get('sort') === 'za' ||
            params.get('sort') === 'oldest' ||
            params.get('sort') === 'newest';


        /*
        |--------------------------------------------------------------------------
        | Initial Button State
        |--------------------------------------------------------------------------
        */

        if (hasActiveFilters) {

            filterButton.textContent = 'Clear Filters';

        } else {

            filterButton.textContent = 'Apply Filters';

        }


        /*
        |--------------------------------------------------------------------------
        | Detect Filter Changes
        |--------------------------------------------------------------------------
        |
        | If Clear Filters is currently displayed and the user changes
        | any filter, change the button back to Apply Filters.
        |
        */

        const filterInputs =
            memberFiltersForm.querySelectorAll(
                'input, select'
            );

        filterInputs.forEach(input => {

            input.addEventListener(
                'change',
                function() {

                    filterButton.textContent =
                        'Apply Filters';

                }
            );

            input.addEventListener(
                'input',
                function() {

                    filterButton.textContent =
                        'Apply Filters';

                }
            );

        });


        /*
        |--------------------------------------------------------------------------
        | Year Level → Section
        |--------------------------------------------------------------------------
        |
        | Changing Year Level clears the Section selection because the
        | available sections depend on the selected Year Level.
        |
        */

        yearLevelFilter.addEventListener(
            'change',
            function() {

                sectionFilter.value = '';

                filterButton.textContent =
                    'Apply Filters';

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Apply / Clear Filters
        |--------------------------------------------------------------------------
        */

        filterButton.addEventListener(
            'click',
            function() {

                /*
                |--------------------------------------------------------------------------
                | Clear Filters
                |--------------------------------------------------------------------------
                */

                if (
                    this.textContent.trim() ===
                    'Clear Filters'
                ) {

                    window.location.href =
                        "{{ route('admin.members.index') }}?sort=az";

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | Apply Filters
                |--------------------------------------------------------------------------
                */

                memberFiltersForm.submit();

            }
        );
    </script>

@endsection
