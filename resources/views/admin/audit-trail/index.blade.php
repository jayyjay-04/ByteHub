@extends('layouts.app')

@section('content')

    <div class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-6xl">

            {{-- ============================================================= --}}
            {{-- PAGE HEADER --}}
            {{-- ============================================================= --}}

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                <div>

                    <h1 class="text-2xl font-bold text-gray-800">
                        Audit Trail
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Review important activities performed in ByteHub.
                    </p>

                </div>

                <a href="{{ route('admin.settings.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:border-[#163f5c] hover:text-[#163f5c]">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />

                    </svg>

                    Back to Settings

                </a>

            </div>

            {{-- ============================================================= --}}
            {{-- SUMMARY CARDS --}}
            {{-- ============================================================= --}}

            <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">

                {{-- TOTAL ACTIVITIES --}}

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Total Activities
                            </p>

                            <p class="mt-2 text-3xl font-bold text-gray-800">
                                {{ number_format($totalActivities) }}
                            </p>

                        </div>

                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#e9f0f5] text-[#163f5c]">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l3.414 3.414A1 1 0 0 1 17 7.414V19a2 2 0 0 1-2 2Z" />

                            </svg>

                        </div>

                    </div>

                </div>

                {{-- ACTIVITIES TODAY --}}

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Activities Today
                            </p>

                            <p class="mt-2 text-3xl font-bold text-gray-800">
                                {{ number_format($todayActivities) }}
                            </p>

                        </div>

                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#e9f0f5] text-[#163f5c]">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 2v2m12-2v2M3 8h18M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z" />

                            </svg>

                        </div>

                    </div>

                </div>

                {{-- LATEST ACTIVITY --}}

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <div class="flex items-center justify-between gap-4">

                        <div class="min-w-0">

                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Latest Activity
                            </p>

                            @if ($latestActivity)
                                <p class="mt-2 truncate text-sm font-semibold text-gray-800"
                                    title="{{ $latestActivity->action }}">

                                    {{ $latestActivity->action }}

                                </p>

                                <p class="mt-1 text-xs text-gray-500">

                                    {{ $latestActivity->created_at->format('M d, Y • g:i A') }}

                                </p>
                            @else
                                <p class="mt-2 text-sm text-gray-500">
                                    No activity yet.
                                </p>
                            @endif

                        </div>

                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-[#e9f0f5] text-[#163f5c]">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />

                            </svg>

                        </div>

                    </div>

                </div>

            </div>

            {{-- ============================================================= --}}
            {{-- FILTERS --}}
            {{-- ============================================================= --}}

            <div class="mb-5 rounded-xl border border-gray-200 bg-white shadow-sm">

                {{-- FILTER HEADER --}}

                <div class="border-b border-gray-100 px-5 py-4">

                    <div class="flex items-center gap-2">

                        <svg class="h-4 w-4 text-[#163f5c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4h18M6 9h12M10 14h4M11 19h2" />

                        </svg>

                        <h2 class="text-sm font-semibold text-gray-800">
                            Search & Filter
                        </h2>

                    </div>

                </div>

                <form method="GET" action="{{ route('admin.audit-trail.index') }}" class="p-5">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-12">

                        {{-- SEARCH --}}

                        <div class="lg:col-span-3">

                            <label for="search"
                                class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-500">

                                Search

                            </label>

                            <div class="relative">

                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">

                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z" />

                                    </svg>

                                </div>

                                <input id="search" type="text" name="search" value="{{ $search }}"
                                    placeholder="User or action..."
                                    class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-[#163f5c] focus:ring-1 focus:ring-[#163f5c]">

                            </div>

                        </div>

                        {{-- WHO --}}

                        <div class="lg:col-span-2">

                            <label for="who"
                                class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-500">

                                Who

                            </label>

                            <select id="who" name="who"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-[#163f5c] focus:ring-1 focus:ring-[#163f5c]">

                                <option value="all" {{ $who === 'all' ? 'selected' : '' }}>

                                    All

                                </option>

                                <option value="admin" {{ $who === 'admin' ? 'selected' : '' }}>

                                    Admin

                                </option>

                                <option value="officer" {{ $who === 'officer' ? 'selected' : '' }}>

                                    All Officers

                                </option>

                                <optgroup label="Officer Positions">

                                    <option value="president" {{ $who === 'president' ? 'selected' : '' }}>

                                        President

                                    </option>

                                    <option value="vice_president_internal"
                                        {{ $who === 'vice_president_internal' ? 'selected' : '' }}>

                                        Vice President Internal

                                    </option>

                                    <option value="secretary" {{ $who === 'secretary' ? 'selected' : '' }}>

                                        Secretary

                                    </option>

                                    <option value="treasurer" {{ $who === 'treasurer' ? 'selected' : '' }}>

                                        Treasurer

                                    </option>

                                    <option value="pro" {{ $who === 'pro' ? 'selected' : '' }}>

                                        PRO

                                    </option>

                                </optgroup>

                            </select>

                        </div>

                        {{-- FROM DATE --}}

                        <div class="lg:col-span-2">

                            <label for="date_from"
                                class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-500">

                                From Date

                            </label>

                            <div class="relative">

                                <input id="date_from" type="date" name="date_from" value="{{ $dateFrom ?? '' }}"
                                    max="{{ now()->format('Y-m-d') }}"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-[#163f5c] focus:ring-1 focus:ring-[#163f5c]">

                            </div>

                        </div>

                        {{-- TO DATE --}}

                        <div class="lg:col-span-2">

                            <label for="date_to"
                                class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-500">

                                To Date

                            </label>

                            <div class="relative">

                                <input id="date_to" type="date" name="date_to" value="{{ $dateTo ?? '' }}"
                                    max="{{ now()->format('Y-m-d') }}"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-[#163f5c] focus:ring-1 focus:ring-[#163f5c]">

                            </div>

                        </div>

                        {{-- SORT --}}

                        <div class="lg:col-span-2">

                            <label for="sort"
                                class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-500">

                                Sort By

                            </label>

                            <select id="sort" name="sort"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-[#163f5c] focus:ring-1 focus:ring-[#163f5c]">

                                <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>
                                    Latest Time
                                </option>

                                <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>
                                    Earliest Time
                                </option>

                                <option value="actor_asc" {{ $sort === 'actor_asc' ? 'selected' : '' }}>
                                    User A-Z
                                </option>

                                <option value="actor_desc" {{ $sort === 'actor_desc' ? 'selected' : '' }}>
                                    User Z-A
                                </option>

                                <option value="action_asc" {{ $sort === 'action_asc' ? 'selected' : '' }}>
                                    Action A-Z
                                </option>

                                <option value="action_desc" {{ $sort === 'action_desc' ? 'selected' : '' }}>
                                    Action Z-A
                                </option>

                            </select>

                        </div>

                        {{-- APPLY --}}

                        <div class="flex items-end lg:col-span-1">

                            <button type="submit"
                                class="w-full rounded-lg bg-[#163f5c] px-3 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#12344b]">

                                Apply

                            </button>

                        </div>

                    </div>

                    {{-- VALIDATION ERRORS --}}

                    @if ($errors->any())
                        <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3">

                            @foreach ($errors->all() as $error)
                                <p class="text-sm text-red-700">
                                    {{ $error }}
                                </p>
                            @endforeach

                        </div>
                    @endif

                    {{-- RESET FILTERS --}}

                    @if ($search !== '' || $sort !== 'newest' || $who !== 'all' || !empty($dateFrom) || !empty($dateTo))
                        <div
                            class="mt-4 flex flex-col gap-2 border-t border-gray-100 pt-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="text-xs text-gray-500">
                                Filters are currently applied.
                            </p>

                            <a href="{{ route('admin.audit-trail.index') }}"
                                class="text-sm font-semibold text-[#163f5c] transition hover:underline">

                                Clear all filters

                            </a>

                        </div>
                    @endif

                </form>

            </div>

            {{-- ============================================================= --}}
            {{-- ACTIVITY TABLE --}}
            {{-- ============================================================= --}}

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                {{-- TABLE HEADER --}}

                <div
                    class="flex flex-col gap-3 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>

                        <h2 class="text-sm font-semibold text-gray-800">
                            Activity Records
                        </h2>

                        <p class="mt-0.5 text-xs text-gray-500">

                            {{ number_format($auditLogs->total()) }}

                            {{ $auditLogs->total() === 1 ? 'record' : 'records' }}

                            found

                        </p>

                    </div>

                    {{-- CURRENT DATE RANGE BADGE --}}

                    @if (!empty($dateFrom) || !empty($dateTo))
                        <div>

                            <span
                                class="inline-flex items-center rounded-full bg-[#e9f0f5] px-3 py-1 text-xs font-semibold text-[#163f5c]">

                                @if (!empty($dateFrom) && !empty($dateTo))
                                    {{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }}

                                    <span class="mx-1">
                                        -
                                    </span>

                                    {{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}
                                @elseif (!empty($dateFrom))
                                    From
                                    {{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }}
                                @elseif (!empty($dateTo))
                                    Until
                                    {{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}
                                @endif

                            </span>

                        </div>
                    @endif

                </div>

                <div class="h-[420px] overflow-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="sticky top-0 z-10 bg-gray-50">

                            <tr>

                                <th
                                    class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">

                                    User

                                </th>

                                <th
                                    class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">

                                    Action

                                </th>

                                <th
                                    class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">

                                    Date

                                </th>

                                <th
                                    class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">

                                    Time

                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">

                            @forelse ($auditLogs as $log)
                                <tr class="transition hover:bg-gray-50">

                                    {{-- USER --}}

                                    <td class="whitespace-nowrap px-6 py-4">

                                        <div class="flex items-center gap-3">

                                            <div
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#e9f0f5] text-xs font-bold text-[#163f5c]">

                                                @if ($log->actor === 'Admin')
                                                    A
                                                @else
                                                    {{ strtoupper(substr($log->actor, 0, 1)) }}
                                                @endif

                                            </div>

                                            <div>

                                                <p class="text-sm font-semibold text-gray-800">
                                                    {{ $log->actor }}
                                                </p>

                                                @if ($log->user)
                                                    <p class="mt-0.5 text-xs capitalize text-gray-400">
                                                        {{ $log->user->role }}
                                                    </p>
                                                @endif

                                            </div>

                                        </div>

                                    </td>

                                    {{-- ACTION --}}

                                    <td class="px-6 py-4">

                                        <span
                                            class="inline-flex rounded-md bg-gray-100 px-2.5 py-1 text-sm font-medium text-gray-700">

                                            {{ $log->action }}

                                        </span>

                                    </td>

                                    {{-- DATE --}}

                                    <td class="whitespace-nowrap px-6 py-4">

                                        <p class="text-sm font-medium text-gray-700">

                                            {{ $log->created_at->format('M d, Y') }}

                                        </p>

                                        <p class="mt-0.5 text-xs text-gray-400">

                                            {{ $log->created_at->diffForHumans() }}

                                        </p>

                                    </td>

                                    {{-- TIME --}}

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">

                                        <div class="flex items-center gap-2">

                                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />

                                            </svg>

                                            {{ $log->created_at->format('g:i A') }}

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="px-6 py-16 text-center">

                                        <div
                                            class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">

                                            <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l3.414 3.414A1 1 0 0 1 17 7.414V19a2 2 0 0 1-2 2Z" />

                                            </svg>

                                        </div>

                                        <h3 class="mt-4 text-sm font-semibold text-gray-700">
                                            No audit records found
                                        </h3>

                                        <p class="mt-1 text-sm text-gray-400">

                                            @if ($search !== '' || $who !== 'all' || !empty($dateFrom) || !empty($dateTo))
                                                No activities match the selected filters.
                                            @else
                                                Recorded ByteHub activities will appear here.
                                            @endif

                                        </p>

                                        @if ($search !== '' || $who !== 'all' || !empty($dateFrom) || !empty($dateTo))
                                            <a href="{{ route('admin.audit-trail.index') }}"
                                                class="mt-4 inline-flex rounded-lg bg-[#163f5c] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#12344b]">

                                                Clear Filters

                                            </a>
                                        @endif

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- ============================================================= --}}
            {{-- PAGINATION --}}
            {{-- ============================================================= --}}

            @if ($auditLogs->hasPages())
                <div class="mt-6">

                    {{ $auditLogs->links() }}

                </div>
            @endif

        </div>

    </div>

@endsection
