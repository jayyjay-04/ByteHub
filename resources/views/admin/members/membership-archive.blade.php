@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-7xl">

            {{-- PAGE HEADER --}}
            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <div>

                    <h1 class="text-2xl font-bold text-gray-800">
                        Membership Archive
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        View historical CS BYTE membership records by academic year and semester.
                    </p>

                </div>

                <a href="{{ route('admin.members.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">

                    Back to Members

                </a>

            </div>


            {{-- SELECTED PERIOD --}}
            <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Selected Academic Period
                        </p>

                        @if ($selectedPeriod)
                            <h2 class="mt-1 text-xl font-bold text-gray-800">

                                {{ $selectedPeriod->academic_year }}
                                —
                                {{ $selectedPeriod->semester }}

                            </h2>
                        @else
                            <h2 class="mt-1 text-xl font-bold text-gray-800">
                                No Academic Period Selected
                            </h2>
                        @endif

                    </div>

                    @if ($selectedPeriod?->is_active)
                        <span
                            class="inline-flex w-fit rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">

                            Current Active Period

                        </span>
                    @endif

                </div>

            </div>


            {{-- STATS --}}
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <p class="text-sm font-medium text-gray-500">
                        Total Members
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-800">
                        {{ $totalMembers }}
                    </p>

                </div>


                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <p class="text-sm font-medium text-gray-500">
                        Active
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-800">
                        {{ $activeMembers }}
                    </p>

                </div>


                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <p class="text-sm font-medium text-gray-500">
                        Officers
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-800">
                        {{ $officers }}
                    </p>

                </div>


                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <p class="text-sm font-medium text-gray-500">
                        Regular Members
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-800">
                        {{ $regularMembers }}
                    </p>

                </div>

            </div>


            {{-- FILTERS --}}
            <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <form method="GET" action="{{ route('admin.members.membership-archive') }}">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">

                        {{-- ACADEMIC PERIOD --}}
                        <div>

                            <label for="academic_period_id" class="mb-2 block text-sm font-medium text-gray-700">

                                Academic Period

                            </label>

                            <select id="academic_period_id" name="academic_period_id"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#163f5c] focus:outline-none focus:ring-1 focus:ring-[#163f5c]">

                                @foreach ($periods as $period)
                                    <option value="{{ $period->id }}" @selected((string) request('academic_period_id', $selectedPeriod?->id) === (string) $period->id)>

                                        {{ $period->academic_year }}
                                        —
                                        {{ $period->semester }}

                                        @if ($period->is_active)
                                            (Active)
                                        @endif

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- SEARCH --}}
                        <div>

                            <label for="search" class="mb-2 block text-sm font-medium text-gray-700">

                                Search

                            </label>

                            <input type="text" id="search" name="search" value="{{ request('search') }}"
                                placeholder="Name, student no., member ID"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#163f5c] focus:outline-none focus:ring-1 focus:ring-[#163f5c]">

                        </div>


                        {{-- YEAR LEVEL --}}
                        <div>

                            <label for="year_level" class="mb-2 block text-sm font-medium text-gray-700">

                                Year Level

                            </label>

                            <select id="year_level" name="year_level"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">

                                <option value="">
                                    All Year Levels
                                </option>

                                @foreach (['1', '2', '3', '4'] as $year)
                                    <option value="{{ $year }}" @selected(request('year_level') === $year)>

                                        Year {{ $year }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- SECTION --}}
                        <div>

                            <label for="section" class="mb-2 block text-sm font-medium text-gray-700">

                                Section

                            </label>

                            <select id="section" name="section"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">

                                <option value="">
                                    All Sections
                                </option>

                                @foreach ($sections as $section)
                                    <option value="{{ $section }}" @selected(request('section') === $section)>

                                        {{ $section }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- ROLE --}}
                        <div>

                            <label for="role" class="mb-2 block text-sm font-medium text-gray-700">

                                Role

                            </label>

                            <select id="role" name="role"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">

                                <option value="">
                                    All Roles
                                </option>

                                <option value="member" @selected(request('role') === 'member')>

                                    Member

                                </option>

                                <option value="officer" @selected(request('role') === 'officer')>

                                    Officer

                                </option>

                            </select>

                        </div>


                        {{-- STATUS --}}
                        <div>

                            <label for="status" class="mb-2 block text-sm font-medium text-gray-700">

                                Status

                            </label>

                            <select id="status" name="status"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">

                                <option value="">
                                    All Statuses
                                </option>

                                <option value="active" @selected(request('status') === 'active')>

                                    Active

                                </option>

                                <option value="inactive" @selected(request('status') === 'inactive')>

                                    Inactive

                                </option>

                                <option value="suspended" @selected(request('status') === 'suspended')>

                                    Suspended

                                </option>

                            </select>

                        </div>


                        {{-- SORT --}}
                        <div>

                            <label for="sort" class="mb-2 block text-sm font-medium text-gray-700">

                                Sort

                            </label>

                            <select id="sort" name="sort"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">

                                <option value="az" @selected(request('sort', 'az') === 'az')>

                                    Name A–Z

                                </option>

                                <option value="za" @selected(request('sort') === 'za')>

                                    Name Z–A

                                </option>

                                <option value="newest" @selected(request('sort') === 'newest')>

                                    Newest Record

                                </option>

                                <option value="oldest" @selected(request('sort') === 'oldest')>

                                    Oldest Record

                                </option>

                            </select>

                        </div>

                    </div>


                    <div class="mt-5 flex flex-wrap gap-3">

                        <button type="submit"
                            class="rounded-lg bg-[#163f5c] px-5 py-2 text-sm font-medium text-white transition hover:bg-[#12354d]">

                            Apply Filters

                        </button>

                        <a href="{{ route('admin.members.membership-archive') }}"
                            class="rounded-lg border border-gray-300 bg-white px-5 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">

                            Reset

                        </a>

                    </div>

                </form>

            </div>


            {{-- TABLE --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                            <tr>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Member
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Student Number
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Member ID
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Year / Section
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Role
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Status
                                </th>

                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Membership Period
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-200 bg-white">

                            @forelse ($members as $member)
                                <tr class="hover:bg-gray-50">

                                    {{-- MEMBER --}}
                                    <td class="whitespace-nowrap px-5 py-4">

                                        <p class="text-sm font-semibold text-gray-800">

                                            {{ $member->last_name }},
                                            {{ $member->first_name }}

                                            @if ($member->middle_name)
                                                {{ substr($member->middle_name, 0, 1) }}.
                                            @endif

                                        </p>

                                    </td>


                                    {{-- STUDENT NUMBER --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">

                                        {{ $member->student_number }}

                                    </td>


                                    {{-- MEMBER ID --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">

                                        {{ $member->membership_id ?: '—' }}

                                    </td>


                                    {{-- YEAR / SECTION --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">

                                        @if ($member->year_level)
                                            Year {{ $member->year_level }}
                                        @else
                                            —
                                        @endif

                                        @if ($member->section)
                                            / {{ $member->section }}
                                        @endif

                                    </td>


                                    {{-- ROLE --}}
                                    <td class="whitespace-nowrap px-5 py-4">

                                        @if ($member->role === 'officer')
                                            <div>

                                                <span
                                                    class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">

                                                    Officer

                                                </span>

                                                @if ($member->officer_position)
                                                    <p class="mt-1 text-xs text-gray-500">

                                                        {{ \Illuminate\Support\Str::headline($member->officer_position) }}

                                                    </p>
                                                @endif

                                            </div>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">

                                                Member

                                            </span>
                                        @endif

                                    </td>


                                    {{-- STATUS --}}
                                    <td class="whitespace-nowrap px-5 py-4">

                                        @if ($member->status === 'active')
                                            <span
                                                class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">

                                                Active

                                            </span>
                                        @elseif ($member->status === 'suspended')
                                            <span
                                                class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">

                                                Suspended

                                            </span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">

                                                {{ ucfirst($member->status) }}

                                            </span>
                                        @endif

                                    </td>


                                    {{-- MEMBERSHIP PERIOD --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">

                                        <div>

                                            @if ($member->membership_started_at)
                                                {{ $member->membership_started_at->format('M d, Y') }}
                                            @else
                                                —
                                            @endif

                                        </div>

                                        <div class="mt-1 text-xs text-gray-400">

                                            to

                                            @if ($member->membership_expires_at)
                                                {{ $member->membership_expires_at->format('M d, Y') }}
                                            @else
                                                —
                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7" class="px-6 py-12 text-center">

                                        <p class="text-sm font-medium text-gray-700">
                                            No membership records found.
                                        </p>

                                        <p class="mt-1 text-sm text-gray-500">
                                            Try selecting a different academic period or adjusting the filters.
                                        </p>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- PAGINATION --}}
                @if ($members->hasPages())
                    <div class="border-t border-gray-200 px-5 py-4">

                        {{ $members->links() }}

                    </div>
                @endif

            </div>

        </div>

    </div>
@endsection
