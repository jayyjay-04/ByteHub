<div class="bg-white rounded-2xl border border-[#cfd9e5] shadow-sm overflow-hidden flex flex-col">

    @php

        $registration = $event->registrations->first();

    @endphp

    <!-- Poster -->

    <div class="h-56 bg-gray-100">

        @if ($event->poster)
            <img src="{{ asset('storage/' . $event->poster) }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400">

                No Poster

            </div>
        @endif

    </div>

    <!-- Content -->

    <div class="p-5 flex-1 flex flex-col">

        <div class="flex justify-between items-start gap-3">

            <h2 class="font-semibold text-lg">

                {{ $event->title }}

            </h2>

            <span
                class="text-xs px-3 py-1 rounded-full whitespace-nowrap

                @if ($event->event_status == 'upcoming') bg-blue-100 text-blue-700

                @elseif ($event->event_status == 'present')

                    bg-green-100 text-green-700

                @else

                    bg-gray-200 text-gray-700 @endif">

                {{ ucfirst($event->event_status) }}

            </span>

        </div>

        <p class="text-sm text-gray-500 mt-3 line-clamp-3">

            {{ $event->description }}

        </p>

        <div class="mt-5 space-y-2 text-sm">

            <div>

                <strong>Date:</strong>

                {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}

            </div>

            <div>

                <strong>Venue:</strong>

                {{ $event->venue }}

            </div>

            <div>

                <strong>Participants:</strong>

                {{ $event->participantSlots() }}

            </div>

        </div>

        <!-- Read More Button -->

        <button type="button"
            class="readMoreBtn mt-6 w-full py-3 rounded-xl

            @if ($event->event_status == 'finished') bg-gray-300 text-gray-600

            @elseif ($registration && $registration->status == 'registered')

                bg-green-600 text-white

            @elseif ($event->registration_status == 'closed')

                bg-gray-300 text-gray-600

            @else

                bg-[#123f5e] text-white @endif"
            data-id="{{ $event->id }}" data-title="{{ $event->title }}"
            data-description="{{ e($event->description) }}" data-date="{{ $event->event_date }}"
            data-time="{{ $event->event_time }}" data-venue="{{ $event->venue }}" data-poster="{{ $event->poster }}"
            data-status="{{ $event->event_status }}" data-registration="{{ $event->registration_status }}"
            data-required="{{ $event->registration_required }}" data-fee="{{ $event->event_fee }}"
            data-slots="{{ $event->participantSlots() }}"
            data-registered="{{ $registration && $registration->status == 'registered' ? 1 : 0 }}">

            @if ($event->event_status == 'finished')
                Event Finished
            @elseif ($registration && $registration->status == 'registered')
                Registered
            @elseif ($event->registration_status == 'closed')
                Registration Closed
            @else
                Read More
            @endif

        </button>

    </div>

</div>
