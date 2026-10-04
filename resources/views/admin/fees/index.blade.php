@extends('layouts.app')

@section('content')
    <x-alert-error />

    <x-alert-success />

    <div class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-6xl">

            {{-- PAGE HEADER --}}
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <h1 class="text-2xl font-bold text-gray-800">
                        BSIT Student List
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Upload and manage the official BSIT student records used for registration verification.
                    </p>

                </div>

                <a href="{{ route('admin.settings.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                    Back to Admin Settings
                </a>

            </div>


            {{-- CSV UPLOAD CARD --}}
            <div class="mb-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <div class="mb-5">

                    <h2 class="text-lg font-semibold text-gray-800">
                        Upload Student CSV
                    </h2>

                    <p class="mt-1 text-sm leading-6 text-gray-500">
                        Upload the official BSIT student list. Student numbers from this list will be used
                        to verify students during registration.
                    </p>

                </div>


                <form action="{{ route('admin.student-records.import') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                        {{-- FILE INPUT --}}
                        <div>

                            <label for="csv_file" class="mb-2 block text-sm font-medium text-gray-700">
                                CSV File
                                <span class="text-red-500">*</span>
                            </label>

                            <input id="csv_file" type="file" name="csv_file" accept=".csv,text/csv" required
                                class="block w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-700
                                    file:mr-4 file:border-0 file:bg-[#163f5c] file:px-4 file:py-2.5
                                    file:text-sm file:font-medium file:text-white
                                    hover:file:bg-[#12344c]">

                            <p class="mt-2 text-xs text-gray-500">
                                Accepted file type: CSV only.
                            </p>

                        </div>


                        {{-- REQUIRED FORMAT --}}
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">

                            <p class="text-sm font-semibold text-gray-700">
                                Required CSV columns
                            </p>

                            <p class="mt-2 break-all font-mono text-xs text-gray-600">
                                student_number,first_name,middle_name,last_name,year_level,section
                            </p>

                            <p class="mt-3 text-xs leading-5 text-gray-500">
                                The first row of your CSV must contain these column names.
                            </p>

                        </div>

                    </div>


                    <div class="mt-6 flex justify-end">

                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-[#163f5c] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#12344c]">
                            Upload CSV
                        </button>

                    </div>

                </form>

            </div>


            {{-- STUDENT RECORDS TABLE --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                {{-- TABLE HEADER --}}
                <div class="border-b border-gray-200 px-6 py-4">

                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <h2 class="text-lg font-semibold text-gray-800">
                                Student Records
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Official student records currently stored in ByteHub.
                            </p>

                        </div>

                        <div class="text-sm text-gray-500">

                            Total:

                            <span class="font-semibold text-gray-700">
                                {{ $students->total() }}
                            </span>

                        </div>

                    </div>

                </div>


                {{-- TABLE --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                            <tr>

                                <th
                                    class="whitespace-nowrap px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Student Number
                                </th>

                                <th
                                    class="whitespace-nowrap px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Name
                                </th>

                                <th
                                    class="whitespace-nowrap px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Year Level
                                </th>

                                <th
                                    class="whitespace-nowrap px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Section
                                </th>

                                <th
                                    class="whitespace-nowrap px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-200 bg-white">

                            @forelse ($students as $student)
                                <tr class="transition hover:bg-gray-50">

                                    {{-- STUDENT NUMBER --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800">

                                        {{ $student->student_number }}

                                    </td>


                                    {{-- STUDENT NAME --}}
                                    <td class="px-6 py-4 text-sm text-gray-700">

                                        {{ $student->first_name }}

                                        @if ($student->middle_name)
                                            {{ $student->middle_name }}
                                        @endif

                                        {{ $student->last_name }}

                                    </td>


                                    {{-- YEAR LEVEL --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">

                                        {{ $student->year_level }}

                                    </td>


                                    {{-- SECTION --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">

                                        {{ $student->section }}

                                    </td>


                                    {{-- ACTIONS --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-center">

                                        <form action="{{ route('admin.student-records.destroy', $student->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this student record?');"
                                            class="inline-block">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-600 transition hover:border-red-300 hover:bg-red-100 hover:text-red-700">

                                                {{-- DELETE ICON --}}
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 7h12m-9 0V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m-7 0 1 13h6l1-13M10 11v5m4-5v5" />

                                                </svg>

                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="px-6 py-12 text-center">

                                        <div class="mx-auto max-w-sm">

                                            <svg class="mx-auto h-10 w-10 text-gray-300" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />

                                            </svg>

                                            <p class="mt-3 text-sm font-medium text-gray-600">
                                                No student records found.
                                            </p>

                                            <p class="mt-1 text-xs text-gray-400">
                                                Upload a CSV file to add the official BSIT student list.
                                            </p>

                                        </div>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- PAGINATION --}}
                @if ($students->hasPages())
                    <div class="border-t border-gray-200 px-6 py-4">

                        {{ $students->links() }}

                    </div>
                @endif

            </div>

        </div>

    </div>
@endsection
