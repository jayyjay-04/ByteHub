@extends('layouts.dashboard')

@section('page-title', 'Academic Period Management')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <div class="flex flex-col gap-5">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

            <div>

                <h1 class="text-4xl font-bold text-gray-900">
                    Academic Period Management
                </h1>

                <p class="mt-1 text-gray-500">
                    Manage the academic year and semester used for membership history and archives.
                </p>

            </div>

            <a href="{{ route('admin.settings.index') }}"
                class="inline-flex h-10 items-center justify-center rounded-lg border border-gray-300 bg-white px-5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                Back to Settings
            </a>

        </div>


        {{-- ACTIVE PERIOD --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <p class="text-sm font-medium text-gray-500">
                        Current Active Academic Period
                    </p>

                    @if ($activePeriod)

                        <h2 class="mt-1 text-xl font-bold text-gray-900">

                            {{ $activePeriod->academic_year }}
                            —
                            {{ $activePeriod->semester }}

                        </h2>

                        <p class="mt-2 text-sm text-gray-500">

                            @if ($activePeriod->start_date)
                                {{ $activePeriod->start_date->format('M d, Y') }}
                            @else
                                No start date
                            @endif

                            <span class="mx-1">
                                to
                            </span>

                            @if ($activePeriod->end_date)
                                {{ $activePeriod->end_date->format('M d, Y') }}
                            @else
                                No end date
                            @endif

                        </p>
                    @else
                        <h2 class="mt-1 text-xl font-bold text-gray-900">
                            No Active Academic Period
                        </h2>

                        <p class="mt-2 text-sm text-gray-500">
                            Create an academic period below, then set it as active.
                        </p>

                    @endif

                </div>


                @if ($activePeriod)
                    <span
                        class="inline-flex w-fit items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                        Active
                    </span>
                @endif

            </div>

        </div>


        {{-- MAIN CONTENT --}}
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">

            {{-- CREATE ACADEMIC PERIOD --}}
            <div class="xl:col-span-1">

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <div>

                        <h2 class="text-lg font-bold text-gray-900">
                            Add Academic Period
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Create a new academic year and semester.
                        </p>

                    </div>


                    <form action="{{ route('admin.academic-periods.store') }}" method="POST" class="mt-6 space-y-5">

                        @csrf


                        {{-- ACADEMIC YEAR --}}
                        <div>

                            <label for="academic_year" class="mb-2 block text-sm font-medium text-gray-700">
                                Academic Year
                            </label>

                            <input type="text" id="academic_year" name="academic_year" value="{{ old('academic_year') }}"
                                placeholder="2026-2027" maxlength="9" required
                                class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                            <p class="mt-1 text-xs text-gray-400">
                                Example: 2026-2027
                            </p>

                        </div>


                        {{-- SEMESTER --}}
                        <div>

                            <label for="semester" class="mb-2 block text-sm font-medium text-gray-700">
                                Semester
                            </label>

                            <select id="semester" name="semester" required
                                class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                                <option value="">
                                    Select Semester
                                </option>

                                <option value="1st Semester" @selected(old('semester') === '1st Semester')>
                                    1st Semester
                                </option>

                                <option value="2nd Semester" @selected(old('semester') === '2nd Semester')>
                                    2nd Semester
                                </option>

                                <option value="Summer" @selected(old('semester') === 'Summer')>
                                    Summer
                                </option>

                            </select>

                        </div>


                        {{-- START DATE --}}
                        <div>

                            <label for="start_date" class="mb-2 block text-sm font-medium text-gray-700">
                                Start Date
                            </label>

                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}"
                                class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>


                        {{-- END DATE --}}
                        <div>

                            <label for="end_date" class="mb-2 block text-sm font-medium text-gray-700">
                                End Date
                            </label>

                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}"
                                class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                        </div>


                        {{-- CREATE BUTTON --}}
                        <button type="submit"
                            class="h-10 w-full rounded-lg bg-[#123f5e] px-5 text-sm font-medium text-white transition hover:bg-[#0f3650]">
                            Add Academic Period
                        </button>

                    </form>

                </div>

            </div>


            {{-- ACADEMIC PERIOD LIST --}}
            <div class="xl:col-span-2">

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                    {{-- LIST HEADER --}}
                    <div class="border-b border-gray-200 px-5 py-4">

                        <h2 class="text-lg font-bold text-gray-900">
                            Academic Periods
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Set the academic year and semester currently used by the system.
                        </p>

                    </div>


                    @if ($academicPeriods->isEmpty())

                        {{-- EMPTY STATE --}}
                        <div class="px-6 py-16 text-center">

                            <div class="mx-auto flex max-w-md flex-col items-center">

                                <svg class="h-12 w-12 text-gray-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M6.75 3v2.25M17.25 3v2.25M3.75 9.75h16.5M5.25 5.25h13.5A1.5 1.5 0 0 1 20.25 6.75v12A1.5 1.5 0 0 1 18.75 20.25H5.25a1.5 1.5 0 0 1-1.5-1.5v-12a1.5 1.5 0 0 1 1.5-1.5Z" />
                                </svg>

                                <p class="mt-4 text-sm font-semibold text-gray-700">
                                    No academic periods found
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Create your first academic period using the form.
                                </p>

                            </div>

                        </div>
                    @else
                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-200">

                                <thead class="bg-gray-50">

                                    <tr>

                                        <th
                                            class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Academic Period
                                        </th>

                                        <th
                                            class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Start Date
                                        </th>

                                        <th
                                            class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            End Date
                                        </th>

                                        <th
                                            class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Status
                                        </th>

                                        <th
                                            class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Actions
                                        </th>

                                    </tr>

                                </thead>


                                <tbody class="divide-y divide-gray-200 bg-white">

                                    @foreach ($academicPeriods as $period)
                                        <tr class="transition hover:bg-gray-50">

                                            {{-- PERIOD --}}
                                            <td class="whitespace-nowrap px-5 py-4">

                                                <div>

                                                    <p class="text-sm font-semibold text-gray-900">
                                                        {{ $period->academic_year }}
                                                    </p>

                                                    <p class="mt-1 text-sm text-gray-500">
                                                        {{ $period->semester }}
                                                    </p>

                                                </div>

                                            </td>


                                            {{-- START DATE --}}
                                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">

                                                @if ($period->start_date)
                                                    {{ $period->start_date->format('M d, Y') }}
                                                @else
                                                    —
                                                @endif

                                            </td>


                                            {{-- END DATE --}}
                                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">

                                                @if ($period->end_date)
                                                    {{ $period->end_date->format('M d, Y') }}
                                                @else
                                                    —
                                                @endif

                                            </td>


                                            {{-- STATUS --}}
                                            <td class="whitespace-nowrap px-5 py-4">

                                                @if ($period->is_active)
                                                    <span
                                                        class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                        Active
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                                        Inactive
                                                    </span>
                                                @endif

                                            </td>


                                            {{-- ACTIONS --}}
                                            <td class="whitespace-nowrap px-5 py-4 text-right">

                                                @if ($period->is_active)
                                                    <span class="text-xs font-medium text-gray-400">
                                                        Current Period
                                                    </span>
                                                @else
                                                    <div class="flex justify-end gap-2">

                                                        {{-- SET ACTIVE --}}
                                                        <form
                                                            action="{{ route('admin.academic-periods.activate', $period) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Set {{ $period->academic_year }} - {{ $period->semester }} as the active academic period? Current active members and officers will be added to this period archive.');">

                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit"
                                                                class="h-9 rounded-lg bg-[#123f5e] px-4 text-xs font-medium text-white transition hover:bg-[#0f3650]">
                                                                Set Active
                                                            </button>

                                                        </form>


                                                        {{-- DELETE --}}
                                                        <form
                                                            action="{{ route('admin.academic-periods.destroy', $period) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Delete this academic period?');">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                class="h-9 rounded-lg border border-red-200 bg-white px-4 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                                                Delete
                                                            </button>

                                                        </form>

                                                    </div>
                                                @endif

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

@endsection
