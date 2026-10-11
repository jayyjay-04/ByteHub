@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-6xl">

            {{-- PAGE HEADER --}}
            <div class="mb-8">

                <h1 class="text-2xl font-bold text-gray-800">
                    Admin Settings
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Manage administrative tools and system settings.
                </p>

            </div>


            {{-- SETTINGS GRID --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- BSIT STUDENT LIST --}}
                <a href="{{ route('admin.student-records.index') }}"
                    class="group rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-[#163f5c] hover:shadow-md">

                    <div class="flex items-start gap-4">

                        {{-- ICON --}}
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-[#e9f0f5] text-[#163f5c]">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />

                            </svg>

                        </div>


                        {{-- CONTENT --}}
                        <div class="min-w-0 flex-1">

                            <div class="flex items-center justify-between gap-3">

                                <h2 class="text-lg font-semibold text-gray-800 transition group-hover:text-[#163f5c]">
                                    BSIT Student List
                                </h2>

                                <svg class="h-5 w-5 shrink-0 text-gray-400 transition group-hover:translate-x-1 group-hover:text-[#163f5c]"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />

                                </svg>

                            </div>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Upload and manage the official BSIT student list used
                                during ByteHub registration.
                            </p>

                            <div class="mt-4">

                                <span
                                    class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-[#163f5c]">
                                    CSV Student Records
                                </span>

                            </div>

                        </div>

                    </div>

                </a>


                {{-- AUDIT TRAIL --}}
                <a href="{{ route('admin.audit-trail.index') }}"
                    class="group rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-[#163f5c] hover:shadow-md">

                    <div class="flex items-start gap-4">

                        {{-- ICON --}}
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-[#e9f0f5] text-[#163f5c] transition">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l3.414 3.414A1 1 0 0 1 17 7.414V19a2 2 0 0 1-2 2Z" />

                            </svg>

                        </div>


                        {{-- CONTENT --}}
                        <div class="min-w-0 flex-1">

                            <div class="flex items-center justify-between gap-3">

                                <h2 class="text-lg font-semibold text-gray-800 transition group-hover:text-[#163f5c]">
                                    Audit Trail
                                </h2>

                                <svg class="h-5 w-5 shrink-0 text-gray-400 transition group-hover:translate-x-1 group-hover:text-[#163f5c]"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />

                                </svg>

                            </div>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                View important system activities such as administrative
                                changes, approvals, updates, and other recorded actions.
                            </p>

                            <div class="mt-4">

                                <span
                                    class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-[#163f5c]">
                                    Activity Logs
                                </span>

                            </div>

                        </div>

                    </div>

                </a>

                {{-- ACADEMIC PERIOD --}}
                <a href="{{ route('admin.academic-periods.index') }}"
                    class="group rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-[#163f5c] hover:shadow-md">

                    <div class="flex items-start gap-4">

                        {{-- ICON --}}
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-[#e9f0f5] text-[#163f5c]">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6.75 3v2.25M17.25 3v2.25M3.75 9.75h16.5M5.25 5.25h13.5A1.5 1.5 0 0 1 20.25 6.75v12A1.5 1.5 0 0 1 18.75 20.25H5.25a1.5 1.5 0 0 1-1.5-1.5v-12a1.5 1.5 0 0 1 1.5-1.5Z" />

                            </svg>

                        </div>

                        {{-- CONTENT --}}
                        <div class="min-w-0 flex-1">

                            <div class="flex items-center justify-between gap-3">

                                <h2 class="text-lg font-semibold text-gray-800 transition group-hover:text-[#163f5c]">

                                    Academic Period

                                </h2>

                                <svg class="h-5 w-5 shrink-0 text-gray-400 transition group-hover:translate-x-1 group-hover:text-[#163f5c]"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />

                                </svg>

                            </div>

                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Manage academic years and semesters used for
                                membership history and archived member records.
                            </p>

                            <div class="mt-4">

                                <span
                                    class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-[#163f5c]">

                                    Academic Year & Semester

                                </span>

                            </div>

                        </div>

                    </div>

                </a>

            </div>

        </div>

    </div>
@endsection
