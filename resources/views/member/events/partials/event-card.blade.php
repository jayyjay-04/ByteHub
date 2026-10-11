@php
    use Illuminate\Support\Facades\Storage;
@endphp

<div class="flex h-full flex-col overflow-hidden rounded-2xl bg-white shadow-md">

    @php

        /*
        |--------------------------------------------------------------------------
        | Current Member Registration
        |--------------------------------------------------------------------------
        */

        $registration = $event->registrations->first();

        /*
        |--------------------------------------------------------------------------
        | Attendance
        |--------------------------------------------------------------------------
        |
        | In the current ByteHub attendance flow,
        | an Attendance record means that the member
        | was recorded as present.
        |
        */

        $hasAttendance = $event->attendances->isNotEmpty();

        /*
        |--------------------------------------------------------------------------
        | Evaluation
        |--------------------------------------------------------------------------
        */

        $hasEvaluation = $event->evaluations->isNotEmpty();

        /*
        |--------------------------------------------------------------------------
        | Event Data Passed To JavaScript
        |--------------------------------------------------------------------------
        */

        $eventData = [
            'data-id' => $event->id,

            'data-title' => $event->title,

            'data-description' => e($event->description),

            'data-date' => $event->event_date,

            'data-time' => $event->event_time,

            'data-venue' => $event->venue,

            'data-poster' => $event->poster ? Storage::disk(config('filesystems.default'))->url($event->poster) : '',

            'data-status' => $event->event_status,

            'data-registration' => $event->registration_status,

            'data-required' => $event->registration_required ? 1 : 0,

            'data-fee' => $event->event_fee,

            'data-registration-fee-deadline' => $event->registration_fee_deadline,

            'data-slots' => $event->participantSlots(),

            'data-registered' => $registration && $registration->status === 'registered' ? 1 : 0,

            /*
            |--------------------------------------------------------------------------
            | Evaluation Data
            |--------------------------------------------------------------------------
            */

            'data-attended' => $hasAttendance ? 1 : 0,

            'data-evaluated' => $hasEvaluation ? 1 : 0,

            'data-evaluation-url' => route('member.events.evaluation', $event),

            'data-certificate-url' => route('member.events.certificate', $event),
        ];

    @endphp

    <!-- POSTER -->

    <button type="button"
        class="readMoreBtn flex h-44 w-full cursor-pointer items-center justify-center overflow-hidden bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#123f5e] focus:ring-inset"
        @foreach ($eventData as $attribute => $value)
            {{ $attribute }}="{{ $value }}" @endforeach>

        @if ($event->poster)
            <img src="{{ Storage::disk(config('filesystems.default'))->url($event->poster) }}" alt="{{ $event->title }}"
                class="h-full w-full object-cover transition duration-300 hover:scale-105">
        @else
            <span class="text-sm font-medium text-gray-400">

                No Poster

            </span>
        @endif

    </button>

    <!-- CONTENT -->

    <div class="flex flex-1 flex-col px-3 py-4">

        <h2 class="line-clamp-2 text-[15px] font-semibold leading-tight text-gray-900">

            {{ $event->title }}

        </h2>

        <p class="mt-2 line-clamp-2 flex-1 text-[12px] leading-5 text-gray-600">

            {{ $event->description }}

        </p>

        <div class="mt-4 flex justify-end">

            <button type="button"
                class="readMoreBtn inline-flex items-center gap-1 rounded-md bg-[#123f5e] px-2.5 py-1 text-[10px] text-white transition hover:bg-[#0f3650]"
                @foreach ($eventData as $attribute => $value)
                    {{ $attribute }}="{{ $value }}" @endforeach>

                <svg xmlns="http://www.w3.org/2000/svg" class="h-2.5 w-2.5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14 3h7v7m0-7L10 14m-4-7H3v14h14v-3" />

                </svg>

                Read More

            </button>

        </div>

    </div>

</div>
