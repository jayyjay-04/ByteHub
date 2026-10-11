@extends('layouts.dashboard')

@section('page-title', 'Event Evaluation Results')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <div class="mx-auto h-[calc(100vh-120px)] max-w-7xl overflow-y-auto overflow-x-hidden pr-1 sm:pr-2">

        <!-- BACK -->

        <div class="mb-4">

            <a href="{{ route('admin.events.index', ['filter' => 'finished']) }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-[#123f5e] transition hover:underline">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />

                </svg>

                Back to Events Management

            </a>

        </div>

        <!-- HEADER -->

        <div class="mb-5 overflow-hidden rounded-2xl bg-[#123f5e] px-5 py-5 text-white shadow-md sm:px-7">

            <p class="text-[10px] font-semibold uppercase tracking-wider text-blue-200">

                Event Evaluation Results

            </p>

            <h1 class="mt-1 text-xl font-bold sm:text-2xl">

                {{ $event->title }}

            </h1>

            <div class="mt-3 flex flex-wrap gap-x-6 gap-y-2 text-xs text-blue-100">

                <span>

                    {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}

                </span>

                @if ($event->venue)
                    <span>

                        {{ $event->venue }}

                    </span>
                @endif

            </div>

        </div>

        <!-- SUMMARY CARDS -->

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

            <!-- ATTENDEES -->

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <p class="text-[11px] font-medium uppercase tracking-wide text-gray-400">

                    Total Attendees

                </p>

                <p class="mt-2 text-3xl font-bold text-gray-800">

                    {{ $totalAttendees }}

                </p>

            </div>

            <!-- EVALUATIONS -->

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <p class="text-[11px] font-medium uppercase tracking-wide text-gray-400">

                    Evaluations Submitted

                </p>

                <p class="mt-2 text-3xl font-bold text-gray-800">

                    {{ $totalEvaluations }}

                </p>

            </div>

            <!-- RESPONSE RATE -->

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <p class="text-[11px] font-medium uppercase tracking-wide text-gray-400">

                    Response Rate

                </p>

                <p class="mt-2 text-3xl font-bold text-gray-800">

                    {{ number_format($responseRate, 1) }}%

                </p>

            </div>

        </div>

        <!-- AVERAGE RATINGS -->

        <div class="mt-5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-5">

                <h2 class="text-base font-semibold text-gray-800">

                    Average Ratings

                </h2>

                <p class="mt-1 text-[11px] text-gray-500">

                    Ratings are based on a scale of 1 to 5.

                </p>

            </div>

            @if ($totalEvaluations > 0)
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                    <!-- OVERALL -->

                    <div class="rounded-xl bg-gray-50 p-4">

                        <p class="text-[11px] text-gray-500">

                            Overall Satisfaction

                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#123f5e]">

                            {{ number_format($averages['overall'], 2) }}

                            <span class="text-xs font-normal text-gray-400">

                                / 5

                            </span>

                        </p>

                    </div>

                    <!-- RELEVANCE -->

                    <div class="rounded-xl bg-gray-50 p-4">

                        <p class="text-[11px] text-gray-500">

                            Event Relevance

                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#123f5e]">

                            {{ number_format($averages['relevance'], 2) }}

                            <span class="text-xs font-normal text-gray-400">

                                / 5

                            </span>

                        </p>

                    </div>

                    <!-- ORGANIZATION -->

                    <div class="rounded-xl bg-gray-50 p-4">

                        <p class="text-[11px] text-gray-500">

                            Organization

                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#123f5e]">

                            {{ number_format($averages['organization'], 2) }}

                            <span class="text-xs font-normal text-gray-400">

                                / 5

                            </span>

                        </p>

                    </div>

                    <!-- SPEAKER -->

                    <div class="rounded-xl bg-gray-50 p-4">

                        <p class="text-[11px] text-gray-500">

                            Speaker / Activity

                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#123f5e]">

                            {{ number_format($averages['speaker'], 2) }}

                            <span class="text-xs font-normal text-gray-400">

                                / 5

                            </span>

                        </p>

                    </div>

                </div>
            @else
                <div class="rounded-xl bg-gray-50 px-5 py-10 text-center">

                    <p class="text-sm font-medium text-gray-500">

                        No evaluations have been submitted yet.

                    </p>

                </div>
            @endif

        </div>

        <!-- RATING DISTRIBUTION -->

        @if ($totalEvaluations > 0)

            <div class="mt-5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

                <h2 class="text-base font-semibold text-gray-800">

                    Rating Distribution

                </h2>

                <div class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-2">

                    @php
                        $ratingSections = [
                            'overall_rating' => 'Overall Satisfaction',
                            'relevance_rating' => 'Event Relevance',
                            'organization_rating' => 'Organization',
                            'speaker_rating' => 'Speaker / Activity',
                        ];
                    @endphp

                    @foreach ($ratingSections as $field => $label)
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">

                            <p class="mb-3 text-xs font-semibold text-gray-700">

                                {{ $label }}

                            </p>

                            <div class="space-y-2">

                                @for ($rating = 5; $rating >= 1; $rating--)
                                    @php

                                        $count = $ratingDistribution[$field][$rating];

                                        $percentage = $totalEvaluations > 0 ? ($count / $totalEvaluations) * 100 : 0;

                                    @endphp

                                    <div class="flex items-center gap-3">

                                        <span class="w-8 shrink-0 text-[10px] text-gray-500">

                                            {{ $rating }} / 5

                                        </span>

                                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-200">

                                            <div class="h-full rounded-full bg-[#123f5e]"
                                                style="width: {{ $percentage }}%">
                                            </div>

                                        </div>

                                        <span class="w-6 text-right text-[10px] text-gray-500">

                                            {{ $count }}

                                        </span>

                                    </div>
                                @endfor

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        @endif

        <!-- RESPONSES -->

        <div class="mt-5 rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4 sm:px-6">

                <h2 class="text-base font-semibold text-gray-800">

                    Evaluation Responses

                </h2>

                <p class="mt-1 text-[11px] text-gray-500">

                    Individual ratings and submitted comments.

                </p>

            </div>

            @forelse ($evaluations as $evaluation)
                @php

                    $profile = $evaluation->user?->memberProfile;

                    $name = $profile ? $profile->fullName() : $evaluation->user?->username ?? 'Member';

                @endphp

                <div class="border-b border-gray-100 px-5 py-5 last:border-b-0 sm:px-6">

                    <!-- MEMBER -->

                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">

                        <div>

                            <p class="text-sm font-semibold text-gray-800">

                                {{ $name }}

                            </p>

                            <p class="mt-0.5 text-[10px] text-gray-400">

                                Submitted
                                {{ $evaluation->submitted_at?->format('F d, Y h:i A') }}

                            </p>

                        </div>

                        <div class="text-[10px] text-gray-400">

                            Response #{{ $loop->iteration }}

                        </div>

                    </div>

                    <!-- RATINGS -->

                    <div class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-4">

                        <div class="rounded-lg bg-gray-50 px-3 py-2">

                            <p class="text-[9px] uppercase text-gray-400">

                                Overall

                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-700">

                                {{ $evaluation->overall_rating }} / 5

                            </p>

                        </div>

                        <div class="rounded-lg bg-gray-50 px-3 py-2">

                            <p class="text-[9px] uppercase text-gray-400">

                                Relevance

                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-700">

                                {{ $evaluation->relevance_rating }} / 5

                            </p>

                        </div>

                        <div class="rounded-lg bg-gray-50 px-3 py-2">

                            <p class="text-[9px] uppercase text-gray-400">

                                Organization

                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-700">

                                {{ $evaluation->organization_rating }} / 5

                            </p>

                        </div>

                        <div class="rounded-lg bg-gray-50 px-3 py-2">

                            <p class="text-[9px] uppercase text-gray-400">

                                Speaker / Activity

                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-700">

                                {{ $evaluation->speaker_rating }} / 5

                            </p>

                        </div>

                    </div>

                    <!-- COMMENT -->

                    <div class="mt-4">

                        <p class="text-[10px] font-semibold uppercase tracking-wide text-gray-400">

                            Comments / Suggestions

                        </p>

                        @if ($evaluation->comments)
                            <p
                                class="mt-2 whitespace-pre-line rounded-lg bg-gray-50 px-4 py-3 text-xs leading-5 text-gray-600">

                                {{ $evaluation->comments }}

                            </p>
                        @else
                            <p class="mt-2 text-xs italic text-gray-400">

                                No comment submitted.

                            </p>
                        @endif

                    </div>

                </div>

            @empty

                <div class="px-5 py-16 text-center">

                    <p class="text-sm font-medium text-gray-500">

                        No evaluation responses available.

                    </p>

                    <p class="mt-1 text-xs text-gray-400">

                        Responses will appear here after attendees submit their evaluations.

                    </p>

                </div>
            @endforelse

        </div>

        <div class="h-6"></div>

    </div>

@endsection
