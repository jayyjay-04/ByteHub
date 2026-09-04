@extends('layouts.dashboard')

@section('page-title', 'Forum Moderation')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-2">

        <!-- HEADER -->

        <div class="flex-shrink-0">

            <h1 class="text-3xl font-bold text-gray-900">
                Forum Moderation
            </h1>

            <p class="mt-1 text-gray-500">
                Review reported forum content and take appropriate actions.
            </p>

        </div>


        <!-- TABS -->

        @include('admin.forums.partials.moderation-tabs')


        @if ($tab === 'suspended')

            <!-- SUSPENDED USERS -->

            <div class="flex-shrink-0 space-y-4">

                @forelse ($suspendedUsers as $user)
                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center justify-between gap-6">

                            <!-- USER INFORMATION -->

                            <div class="flex items-center gap-4">

                                <!-- AVATAR -->

                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-200 text-lg font-bold text-gray-700">

                                    {{ strtoupper(substr($user->username ?? 'U', 0, 1)) }}

                                </div>


                                <!-- DETAILS -->

                                <div>

                                    <h2 class="text-base font-bold text-gray-900">

                                        {{ $user->username }}

                                    </h2>

                                    <p class="text-sm text-gray-500">

                                        {{ $user->email }}

                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">

                                        Suspended
                                        {{ $user->updated_at?->format('F d, Y h:i A') }}

                                    </p>

                                </div>

                            </div>


                            <!-- STATUS + ACTION -->

                            <div class="flex items-center gap-4">

                                <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">

                                    Suspended

                                </span>


                                <form method="POST" action="{{ route('admin.forums.moderation.unsuspend', $user->id) }}">

                                    @csrf

                                    <button type="submit"
                                        class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">

                                        Unsuspend User

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="rounded-xl border border-dashed border-gray-300 bg-white py-12 text-center text-gray-500">

                        No suspended users found.

                    </div>
                @endforelse

            </div>
        @else
            <!-- MODERATION FILTERS -->

            <div class="flex-shrink-0 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <form method="GET" action="{{ route('admin.forums.moderation') }}" class="space-y-4">

                    <!-- Keep the current tab -->

                    <input type="hidden" name="tab" value="{{ $tab }}">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">

                        <!-- REPORT STATUS -->

                        <div>

                            <label for="report_status" class="mb-1.5 block text-sm font-medium text-gray-700">

                                Report Status

                            </label>

                            <select id="report_status" name="report_status"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                                <option value="all"
                                    {{ ($filters['report_status'] ?? 'all') === 'all' ? 'selected' : '' }}>
                                    All
                                </option>

                                <option value="pending"
                                    {{ ($filters['report_status'] ?? '') === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="resolved"
                                    {{ ($filters['report_status'] ?? '') === 'resolved' ? 'selected' : '' }}>
                                    Resolved
                                </option>

                                <option value="dismissed"
                                    {{ ($filters['report_status'] ?? '') === 'dismissed' ? 'selected' : '' }}>
                                    Dismissed
                                </option>

                            </select>

                        </div>


                        <!-- REPORT REASON -->

                        <div>

                            <label for="reason" class="mb-1.5 block text-sm font-medium text-gray-700">

                                Report Reason

                            </label>

                            <select id="reason" name="reason"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                                <option value="all" {{ ($filters['reason'] ?? 'all') === 'all' ? 'selected' : '' }}>
                                    All
                                </option>

                                <option value="spam" {{ ($filters['reason'] ?? '') === 'spam' ? 'selected' : '' }}>
                                    Spam
                                </option>

                                <option value="inappropriate"
                                    {{ ($filters['reason'] ?? '') === 'inappropriate' ? 'selected' : '' }}>
                                    Inappropriate
                                </option>

                                <option value="harassment"
                                    {{ ($filters['reason'] ?? '') === 'harassment' ? 'selected' : '' }}>
                                    Harassment
                                </option>

                                <option value="hate_speech"
                                    {{ ($filters['reason'] ?? '') === 'hate_speech' ? 'selected' : '' }}>
                                    Hate Speech
                                </option>

                                <option value="false_information"
                                    {{ ($filters['reason'] ?? '') === 'false_information' ? 'selected' : '' }}>
                                    False Information
                                </option>

                                <option value="other" {{ ($filters['reason'] ?? '') === 'other' ? 'selected' : '' }}>
                                    Other
                                </option>

                            </select>

                        </div>


                        <!-- ACTION TAKEN -->

                        <div>

                            <label for="action_taken" class="mb-1.5 block text-sm font-medium text-gray-700">

                                Action Taken

                            </label>

                            <select id="action_taken" name="action_taken"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                                <option value="all"
                                    {{ ($filters['action_taken'] ?? 'all') === 'all' ? 'selected' : '' }}>
                                    All
                                </option>

                                <option value="no_action"
                                    {{ ($filters['action_taken'] ?? '') === 'no_action' ? 'selected' : '' }}>
                                    No Action
                                </option>

                                <option value="post_hidden"
                                    {{ ($filters['action_taken'] ?? '') === 'post_hidden' ? 'selected' : '' }}>
                                    Post Hidden
                                </option>

                                <option value="post_deleted"
                                    {{ ($filters['action_taken'] ?? '') === 'post_deleted' ? 'selected' : '' }}>
                                    Post Deleted
                                </option>

                                <option value="user_suspended"
                                    {{ ($filters['action_taken'] ?? '') === 'user_suspended' ? 'selected' : '' }}>
                                    User Suspended
                                </option>

                            </select>

                        </div>


                        <!-- USER STATUS -->

                        <div>

                            <label for="user_status" class="mb-1.5 block text-sm font-medium text-gray-700">

                                User Status

                            </label>

                            <select id="user_status" name="user_status"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                                <option value="all"
                                    {{ ($filters['user_status'] ?? 'all') === 'all' ? 'selected' : '' }}>
                                    All
                                </option>

                                <option value="active"
                                    {{ ($filters['user_status'] ?? '') === 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="suspended"
                                    {{ ($filters['user_status'] ?? '') === 'suspended' ? 'selected' : '' }}>
                                    Suspended
                                </option>

                            </select>

                        </div>


                        <!-- DATE RANGE -->

                        <div class="grid grid-cols-2 gap-2">

                            <div>

                                <label for="date_from" class="mb-1.5 block text-sm font-medium text-gray-700">

                                    From

                                </label>

                                <input type="date" id="date_from" name="date_from"
                                    value="{{ $filters['date_from'] ?? '' }}"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                            </div>


                            <div>

                                <label for="date_to" class="mb-1.5 block text-sm font-medium text-gray-700">

                                    To

                                </label>

                                <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                            </div>

                        </div>

                    </div>


                    <!-- FILTER ACTIONS -->

                    @php
                        $filtersApplied =
                            ($filters['report_status'] ?? 'all') !== 'all' ||
                            ($filters['reason'] ?? 'all') !== 'all' ||
                            ($filters['action_taken'] ?? 'all') !== 'all' ||
                            ($filters['user_status'] ?? 'all') !== 'all' ||
                            !empty($filters['date_from']) ||
                            !empty($filters['date_to']);
                    @endphp

                    <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-4">

                        <!-- GENERATE PDF REPORT -->

                        <button type="submit" formaction="{{ route('admin.forums.moderation.reports.generate') }}"
                            formmethod="GET" formtarget="_blank"
                            class="rounded-lg border border-green-600 bg-white px-5 py-2.5 text-sm font-medium text-green-700 hover:bg-green-50">

                            Generate Report

                        </button>


                        <!-- APPLY / CLEAR FILTERS -->

                        <button type="submit" id="forumFilterButton"
                            class="rounded-lg bg-[#123f5e] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#0f344d]">

                            {{ $filtersApplied ? 'Clear Filters' : 'Apply Filters' }}

                        </button>

                    </div>

                </form>

            </div>


            <!-- REPORT LIST -->

            <div class="flex-shrink-0 space-y-4">

                @forelse ($reports as $report)
                    @include('admin.forums.partials.report-card', [
                        'report' => $report,
                    ])

                @empty

                    <div class="rounded-xl border border-dashed border-gray-300 bg-white py-12 text-center text-gray-500">

                        No reports found matching the selected filters.

                    </div>
                @endforelse

            </div>

        @endif

    </div>


    <!-- REPORT DETAILS MODAL -->

    @include('admin.forums.partials.report-details-modal')


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const forumFiltersForm = document.querySelector(
                'form[action="{{ route('admin.forums.moderation') }}"]'
            );

            const filterButton = document.getElementById('forumFilterButton');

            if (!forumFiltersForm || !filterButton) {
                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Current Filters Applied To The Page
            |--------------------------------------------------------------------------
            */

            const appliedFilters = {
                report_status: @json($filters['report_status'] ?? 'all'),
                reason: @json($filters['reason'] ?? 'all'),
                action_taken: @json($filters['action_taken'] ?? 'all'),
                user_status: @json($filters['user_status'] ?? 'all'),
                date_from: @json($filters['date_from'] ?? ''),
                date_to: @json($filters['date_to'] ?? '')
            };


            /*
            |--------------------------------------------------------------------------
            | Filter Fields
            |--------------------------------------------------------------------------
            */

            const filterFields = [
                'report_status',
                'reason',
                'action_taken',
                'user_status',
                'date_from',
                'date_to'
            ];


            /*
            |--------------------------------------------------------------------------
            | Get Current Filter Values
            |--------------------------------------------------------------------------
            */

            function getCurrentFilters() {

                const currentFilters = {};

                filterFields.forEach(function(field) {

                    const element = forumFiltersForm.querySelector(
                        '[name="' + field + '"]'
                    );

                    currentFilters[field] = element ?
                        element.value :
                        '';

                });

                return currentFilters;
            }


            /*
            |--------------------------------------------------------------------------
            | Check If Current Filters Match Applied Filters
            |--------------------------------------------------------------------------
            */

            function filtersMatch() {

                const currentFilters = getCurrentFilters();

                return filterFields.every(function(field) {

                    return String(currentFilters[field] ?? '') ===
                        String(appliedFilters[field] ?? '');

                });
            }


            /*
            |--------------------------------------------------------------------------
            | Update Apply / Clear Button
            |--------------------------------------------------------------------------
            */

            function updateFilterButton() {

                @if ($filtersApplied)

                    if (filtersMatch()) {

                        filterButton.textContent = 'Clear Filters';
                        filterButton.dataset.action = 'clear';

                    } else {

                        filterButton.textContent = 'Apply Filters';
                        filterButton.dataset.action = 'apply';

                    }
                @else

                    filterButton.textContent = 'Apply Filters';
                    filterButton.dataset.action = 'apply';
                @endif

            }


            /*
            |--------------------------------------------------------------------------
            | Detect Filter Changes
            |--------------------------------------------------------------------------
            */

            filterFields.forEach(function(field) {

                const element = forumFiltersForm.querySelector(
                    '[name="' + field + '"]'
                );

                if (!element) {
                    return;
                }

                element.addEventListener('change', updateFilterButton);

                element.addEventListener('input', updateFilterButton);

            });


            /*
            |--------------------------------------------------------------------------
            | Apply / Clear Filters
            |--------------------------------------------------------------------------
            */

            filterButton.addEventListener('click', function(event) {

                /*
                |--------------------------------------------------------------------------
                | Clear Filters
                |--------------------------------------------------------------------------
                */

                if (filterButton.dataset.action === 'clear') {

                    event.preventDefault();

                    window.location.href =
                        "{{ route('admin.forums.moderation') }}?tab=" +
                        encodeURIComponent(
                            @json($tab)
                        );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | Apply Filters
                |--------------------------------------------------------------------------
                */

                forumFiltersForm.submit();

            });


            /*
            |--------------------------------------------------------------------------
            | Initial Button State
            |--------------------------------------------------------------------------
            */

            updateFilterButton();

        });
    </script>
@endsection
