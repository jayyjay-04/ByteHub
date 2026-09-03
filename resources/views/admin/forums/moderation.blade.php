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
            <!-- REPORT LIST -->

            <div class="flex-shrink-0 space-y-4">

                @forelse ($reports as $report)
                    @include('admin.forums.partials.report-card', [
                        'report' => $report,
                    ])

                @empty

                    <div class="rounded-xl border border-dashed border-gray-300 bg-white py-12 text-center text-gray-500">

                        No reports found.

                    </div>
                @endforelse

            </div>

        @endif

    </div>


    <!-- REPORT DETAILS MODAL -->

    @include('admin.forums.partials.report-details-modal')

@endsection
