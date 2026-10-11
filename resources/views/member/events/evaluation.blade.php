@extends('layouts.member')

@section('title', 'Event Evaluation')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <div class="mx-auto h-[calc(100vh-120px)] max-w-4xl overflow-y-auto px-2 py-4">

        <!-- BACK -->

        <div class="mb-4">

            <a href="{{ route('member.events.index', ['status' => 'finished']) }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-[#123f5e] hover:underline">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />

                </svg>

                Back to Finished Events

            </a>

        </div>

        <!-- EVENT HEADER -->

        <div class="mb-5 overflow-hidden rounded-2xl bg-[#123f5e] px-5 py-5 text-white shadow-md sm:px-7">

            <p class="text-[10px] font-semibold uppercase tracking-wider text-blue-200">

                Event Evaluation

            </p>

            <h1 class="mt-1 text-xl font-bold sm:text-2xl">

                {{ $event->title }}

            </h1>

            <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-xs text-blue-100">

                <span>
                    Date:
                    {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}
                </span>

                @if ($event->venue)
                    <span>
                        Venue:
                        {{ $event->venue }}
                    </span>
                @endif

            </div>

        </div>

        <!-- INTRO -->

        <div class="mb-5 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <h2 class="text-sm font-semibold text-gray-800">

                Tell us about your experience

            </h2>

            <p class="mt-1 text-xs leading-5 text-gray-500">

                Your feedback helps CS BYTE improve future events.
                Rate each statement from 1 to 5.

            </p>

            <div class="mt-3 flex flex-wrap gap-3 text-[10px] text-gray-500">

                <span>
                    1 = Very Poor
                </span>

                <span>
                    2 = Poor
                </span>

                <span>
                    3 = Fair
                </span>

                <span>
                    4 = Good
                </span>

                <span>
                    5 = Excellent
                </span>

            </div>

        </div>

        <!-- FORM -->

        <form method="POST" action="{{ route('member.events.evaluation.store', $event) }}"
            class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            @csrf

            <div class="space-y-7 p-5 sm:p-7">

                <!-- QUESTION 1 -->

                <div>

                    <label class="block text-sm font-semibold text-gray-800">

                        1. How satisfied are you with the overall event?

                        <span class="text-red-500">
                            *
                        </span>

                    </label>

                    <div class="mt-3 flex flex-wrap gap-2">

                        @for ($rating = 1; $rating <= 5; $rating++)
                            <label class="cursor-pointer">

                                <input type="radio" name="overall_rating" value="{{ $rating }}" class="peer sr-only"
                                    {{ old('overall_rating') == $rating ? 'checked' : '' }} required>

                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-300 text-sm font-semibold text-gray-600 transition peer-checked:border-[#123f5e] peer-checked:bg-[#123f5e] peer-checked:text-white hover:border-[#123f5e]">

                                    {{ $rating }}

                                </span>

                            </label>
                        @endfor

                    </div>

                    @error('overall_rating')
                        <p class="mt-2 text-xs text-red-600">

                            {{ $message }}

                        </p>
                    @enderror

                </div>

                <!-- QUESTION 2 -->

                <div>

                    <label class="block text-sm font-semibold text-gray-800">

                        2. How relevant was the event to you?

                        <span class="text-red-500">
                            *
                        </span>

                    </label>

                    <div class="mt-3 flex flex-wrap gap-2">

                        @for ($rating = 1; $rating <= 5; $rating++)
                            <label class="cursor-pointer">

                                <input type="radio" name="relevance_rating" value="{{ $rating }}"
                                    class="peer sr-only" {{ old('relevance_rating') == $rating ? 'checked' : '' }}
                                    required>

                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-300 text-sm font-semibold text-gray-600 transition peer-checked:border-[#123f5e] peer-checked:bg-[#123f5e] peer-checked:text-white hover:border-[#123f5e]">

                                    {{ $rating }}

                                </span>

                            </label>
                        @endfor

                    </div>

                    @error('relevance_rating')
                        <p class="mt-2 text-xs text-red-600">

                            {{ $message }}

                        </p>
                    @enderror

                </div>

                <!-- QUESTION 3 -->

                <div>

                    <label class="block text-sm font-semibold text-gray-800">

                        3. How well was the event organized?

                        <span class="text-red-500">
                            *
                        </span>

                    </label>

                    <div class="mt-3 flex flex-wrap gap-2">

                        @for ($rating = 1; $rating <= 5; $rating++)
                            <label class="cursor-pointer">

                                <input type="radio" name="organization_rating" value="{{ $rating }}"
                                    class="peer sr-only" {{ old('organization_rating') == $rating ? 'checked' : '' }}
                                    required>

                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-300 text-sm font-semibold text-gray-600 transition peer-checked:border-[#123f5e] peer-checked:bg-[#123f5e] peer-checked:text-white hover:border-[#123f5e]">

                                    {{ $rating }}

                                </span>

                            </label>
                        @endfor

                    </div>

                    @error('organization_rating')
                        <p class="mt-2 text-xs text-red-600">

                            {{ $message }}

                        </p>
                    @enderror

                </div>

                <!-- QUESTION 4 -->

                <div>

                    <label class="block text-sm font-semibold text-gray-800">

                        4. How would you rate the speaker or activity?

                        <span class="text-red-500">
                            *
                        </span>

                    </label>

                    <div class="mt-3 flex flex-wrap gap-2">

                        @for ($rating = 1; $rating <= 5; $rating++)
                            <label class="cursor-pointer">

                                <input type="radio" name="speaker_rating" value="{{ $rating }}"
                                    class="peer sr-only" {{ old('speaker_rating') == $rating ? 'checked' : '' }} required>

                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-300 text-sm font-semibold text-gray-600 transition peer-checked:border-[#123f5e] peer-checked:bg-[#123f5e] peer-checked:text-white hover:border-[#123f5e]">

                                    {{ $rating }}

                                </span>

                            </label>
                        @endfor

                    </div>

                    @error('speaker_rating')
                        <p class="mt-2 text-xs text-red-600">

                            {{ $message }}

                        </p>
                    @enderror

                </div>

                <!-- COMMENTS -->

                <div>

                    <label for="comments" class="block text-sm font-semibold text-gray-800">

                        5. Comments / Suggestions

                    </label>

                    <p class="mt-1 text-[11px] text-gray-500">

                        Optional

                    </p>

                    <textarea id="comments" name="comments" rows="5" maxlength="1000"
                        placeholder="Share your comments, suggestions, or recommendations..."
                        class="mt-3 w-full resize-none rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]">{{ old('comments') }}</textarea>

                    <div class="mt-1 flex justify-between text-[10px] text-gray-400">

                        <span>
                            Maximum 1,000 characters
                        </span>

                    </div>

                    @error('comments')
                        <p class="mt-2 text-xs text-red-600">

                            {{ $message }}

                        </p>
                    @enderror

                </div>

                <!-- CERTIFICATE NOTICE -->

                <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">

                    <div class="flex items-start gap-3">

                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-[#123f5e]"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />

                        </svg>

                        <div>

                            <p class="text-xs font-semibold text-[#123f5e]">

                                Certificate Eligibility

                            </p>

                            <p class="mt-1 text-[11px] leading-5 text-gray-600">

                                After submitting this evaluation,
                                your certificate of participation
                                will become available immediately.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ACTIONS -->

            <div class="flex items-center justify-end gap-3 border-t bg-gray-50 px-5 py-4 sm:px-7">

                <a href="{{ route('member.events.index', ['status' => 'finished']) }}"
                    class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100">

                    Cancel

                </a>

                <button type="submit"
                    class="rounded-lg bg-[#123f5e] px-5 py-2.5 text-xs font-medium text-white transition hover:bg-[#0f3650]">

                    Submit Evaluation

                </button>

            </div>

        </form>

    </div>

@endsection
