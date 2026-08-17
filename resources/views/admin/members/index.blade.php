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

        <div class="bg-white border rounded-xl p-3 shadow-sm flex-shrink-0">

            <form method="GET">

                <div class="flex flex-wrap items-center gap-3">



                    <!-- SEARCH -->

                    <div class="flex-1 min-w-[260px]">

                        <div class="relative">

                            <img src="{{ asset('Images/event-mngt-imgs/search (1).png') }}" alt="Search"
                                class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search name, email, or student ID..."
                                class="w-full h-10 border rounded-lg pl-11 pr-4 text-sm">

                        </div>

                    </div>

                    <!-- YEAR -->

                    <select name="year_level" class="h-10 w-28 border rounded-lg px-3 text-sm">

                        <option value="" {{ request('year_level') == '' ? 'selected' : '' }}>

                            All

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

                    <select name="section" class="h-10 w-24 border rounded-lg px-3 text-sm">

                        <option value="" {{ request('section') == '' ? 'selected' : '' }}>

                            All

                        </option>

                        <option value="A" {{ request('section') == 'A' ? 'selected' : '' }}>

                            A

                        </option>

                        <option value="B" {{ request('section') == 'B' ? 'selected' : '' }}>

                            B

                        </option>

                        <option value="C" {{ request('section') == 'C' ? 'selected' : '' }}>

                            C

                        </option>

                        <option value="D" {{ request('section') == 'D' ? 'selected' : '' }}>

                            D

                        </option>

                    </select>

                    <!-- ROLE -->

                    <select name="role" class="h-10 w-28 border rounded-lg px-3 text-sm">

                        <option value="" {{ request('role') == '' ? 'selected' : '' }}>

                            All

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

                    <select name="status" class="h-10 w-28 border rounded-lg px-3 text-sm">

                        <option value="" {{ request('status') == '' ? 'selected' : '' }}>

                            All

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

                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>

                            Expired

                        </option>

                    </select>

                    <!-- APPLY -->

                    <button type="submit" class="h-10 px-5 bg-[#123f5e] text-white rounded-lg text-sm">

                        Apply Filters

                    </button>

                    <button type="button" onclick="openArchivedModal()"
                        class="h-10 px-5 bg-[#9EB4C5] hover:bg-[#4D6E88] text-white rounded-lg text-sm">

                        Archived

                    </button>

                    <button type="button" onclick="openReportModal()"
                        class="h-10 px-5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm">

                        Create Report

                    </button>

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

        <!-- Report Modal -->

        @include('admin.members.partials.report-modal')

        <!-- Archived Modal -->

        @include('admin.members.partials.archived-members-modal')

    </div>

    <script>
        function openReportModal() {

            document.getElementById('reportModal').classList.remove('hidden');

        }

        function closeReportModal() {

            document.getElementById('reportModal').classList.add('hidden');

        }

        document.addEventListener('DOMContentLoaded', () => {

            const reportType = document.getElementById('reportType');
            const registrationFilter = document.getElementById('registrationFilter');

            if (!reportType) return;

            function toggleFilter() {

                if (reportType.value === 'registration') {

                    registrationFilter.classList.remove('hidden');

                } else {

                    registrationFilter.classList.add('hidden');

                }

            }

            toggleFilter();

            reportType.addEventListener('change', toggleFilter);

        });
    </script>

    <script>
        function openArchivedModal() {

            fetch("{{ route('admin.members.archived') }}")
                .then(response => response.text())
                .then(html => {

                    document.getElementById('archivedMembersContent').innerHTML = html;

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
    </script>

@endsection
