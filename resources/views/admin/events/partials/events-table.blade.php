<div class="bg-white border border-[#8ea5bb] rounded-xl overflow-hidden">

    <div class="h-[500px] overflow-y-auto">

        <table class="w-full text-xs">

            <thead class="bg-[#f8fafc] border-b border-[#8ea5bb] sticky top-0 z-10">

                <tr class="text-[#123f5e]">

                    <th class="px-5 py-4 text-left font-semibold">
                        Event
                    </th>

                    <th class="px-4 py-4 text-left font-semibold">
                        Date & Time
                    </th>

                    <th class="px-4 py-4 text-left font-semibold">
                        Venue
                    </th>

                    <th class="px-4 py-4 text-center font-semibold">
                        Pre-Registration
                    </th>

                    <th class="px-4 py-4 text-center font-semibold">
                        Registered
                    </th>

                    <th class="px-4 py-4 text-center font-semibold">
                        Status
                    </th>

                    <th class="px-4 py-4 text-center font-semibold">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($events as $event)
                    <tr class="border-b border-[#d6dde5] hover:bg-gray-50">

                        <!-- EVENT -->

                        <td class="px-5 py-4 w-[28%] align-top">

                            <p class="font-semibold text-[11px] uppercase text-gray-800">

                                {{ $event->title }}

                            </p>

                            <p class="text-[10px] text-gray-500 mt-1 line-clamp-2">

                                {{ Str::limit($event->description, 55) }}

                            </p>

                        </td>

                        <!-- DATE -->

                        <td class="px-4 py-4 align-top">

                            <div class="text-[11px] text-gray-700">

                                {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}

                            </div>

                            <div class="text-[10px] text-gray-500 mt-1">

                                {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}

                            </div>

                        </td>

                        <!-- VENUE -->

                        <td class="px-4 py-4 text-gray-600 align-top">

                            {{ $event->venue }}

                        </td>

                        <!-- PRE REG -->

                        <td class="px-4 py-4 text-center align-top">

                            @if ($event->registration_required)
                                <span class="px-3 py-1 text-[10px] rounded bg-green-100 text-green-700">

                                    {{ ucfirst($event->registration_status) }}

                                </span>

                                <div class="text-[10px] text-gray-500 mt-1">

                                    Close on

                                    {{ \Carbon\Carbon::parse($event->registration_deadline)->format('M d, Y') }}

                                </div>
                            @else
                                <span class="px-3 py-1 text-[10px] rounded bg-blue-100 text-blue-700">

                                    Open Attendance

                                </span>
                            @endif

                        </td>

                        <!-- REGISTERED -->

                        <td class="px-4 py-4 text-center align-top text-gray-600">

                            {{ $event->participantSlots() }}

                        </td>

                        <!-- STATUS -->

                        <td class="px-4 py-4 text-center align-top">

                            @if ($event->event_status == 'upcoming')
                                <span class="px-4 py-1 text-[10px] rounded bg-blue-100 text-blue-700">

                                    Upcoming

                                </span>
                            @elseif($event->event_status == 'present')
                                <span class="px-4 py-1 text-[10px] rounded bg-yellow-100 text-yellow-700">

                                    On-Going

                                </span>
                            @else
                                <span class="px-4 py-1 text-[10px] rounded bg-purple-100 text-purple-700">

                                    Finished

                                </span>
                            @endif

                        </td>

                        <!-- ACTIONS -->

                        <td class="px-4 py-4">

                            <div class="flex items-center justify-center gap-2">

                                <!-- View Participants -->

                                <button
                                    onclick="openParticipantsModal(

            {{ $event->id }},

            '{{ $event->title }}',

            '{{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}',

            '{{ $event->isFreeEvent() ? 'Free Event' : '₱' . $event->event_fee }}',

            '{{ $event->participantSlots() }}'

        )"
                                    class="w-8 h-8 rounded-lg border border-gray-200
        hover:bg-blue-50 transition
        flex items-center justify-center"
                                    title="View Participants">

                                    <span class="text-[11px] font-medium text-[#123f5e]">

                                        VP

                                    </span>

                                </button>

                                <!-- Edit Event -->

                                @if ($event->event_status !== 'finished')
                                    <button
                                        onclick="openEditModal(

                '{{ $event->id }}',

                @js($event->title),

                @js($event->description),

                @js($event->venue),

                '{{ $event->event_date }}',

                '{{ $event->event_time }}',

                '{{ $event->registration_required }}',

                '{{ $event->event_fee }}',

                '{{ $event->max_participants }}',

                '{{ $event->registration_deadline }}',

                '{{ $event->poster }}'

            )"
                                        class="w-8 h-8 rounded-lg border border-gray-200
            hover:bg-green-50 transition
            flex items-center justify-center"
                                        title="Edit Event">

                                        <span class="text-[11px] font-medium text-[#123f5e]">

                                            ED

                                        </span>

                                    </button>
                                @else
                                    <button disabled
                                        class="w-8 h-8 rounded-lg border border-gray-200
            bg-gray-50 cursor-not-allowed
            flex items-center justify-center opacity-50"
                                        title="Finished events cannot be edited">

                                        <span class="text-[11px] font-medium text-gray-400">

                                            ED

                                        </span>

                                    </button>
                                @endif

                                <!-- QR Attendance -->

                                @if ($event->event_status === 'present')
                                    <button
                                        onclick="openQrScannerModal(

                '{{ $event->id }}',

                '{{ $event->title }}'

            )"
                                        class="w-8 h-8 rounded-lg border border-gray-200
            hover:bg-yellow-50 transition
            flex items-center justify-center"
                                        title="Scan Attendance">

                                        <span class="text-[11px] font-medium text-[#123f5e]">

                                            QR

                                        </span>

                                    </button>
                                @else
                                    <button disabled
                                        class="w-8 h-8 rounded-lg border border-gray-200
            bg-gray-50 cursor-not-allowed
            flex items-center justify-center opacity-50"
                                        title="Attendance only available when event is on-going">

                                        <span class="text-[11px] font-medium text-gray-400">

                                            QR

                                        </span>

                                    </button>
                                @endif

                                <!-- More Actions -->

                                <div class="relative">

                                    <button onclick="toggleDropdown('{{ $event->id }}')"
                                        class="w-8 h-8 rounded-lg border border-gray-200
            hover:bg-gray-50 transition
            flex items-center justify-center"
                                        title="More Actions">

                                        <span class="text-[11px] font-medium text-[#123f5e]">

                                            •••

                                        </span>

                                    </button>

                                    <div id="dropdown-{{ $event->id }}"
                                        class="hidden absolute right-0 mt-2 w-36 bg-white border rounded-lg shadow-lg z-50">

                                        <form method="POST" action="{{ route('admin.events.destroy', $event->id) }}">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="w-full text-left px-4 py-2 text-xs hover:bg-red-50">

                                                Delete Event

                                            </button>

                                        </form>

                                        <button class="w-full text-left px-4 py-2 text-xs hover:bg-gray-50">

                                            Archive

                                        </button>

                                        <button class="w-full text-left px-4 py-2 text-xs hover:bg-gray-50">

                                            Duplicate

                                        </button>

                                        <button
                                            onclick="openEventDetailsModal(

                    '{{ $event->title }}',

                    @js($event->description),

                    '{{ $event->poster }}',

                    '{{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}',

                    '{{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}',

                    '{{ $event->venue }}',

                    '{{ $event->participantSlots() }}',

                    '{{ $event->registration_required ? ucfirst($event->registration_status) : 'Open Attendance' }}',

                    '{{ ucfirst($event->event_status) }}'

                )"
                                            class="w-full text-left px-4 py-2 text-xs hover:bg-blue-50">

                                            View Details

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-8 text-gray-400">

                            No events found.

                        </td>

                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>
    function toggleDropdown(eventId) {

        document
            .querySelectorAll('[id^="dropdown-"]')
            .forEach(dropdown => {

                if (dropdown.id !== 'dropdown-' + eventId) {

                    dropdown.classList.add('hidden');

                }

            });

        document
            .getElementById('dropdown-' + eventId)
            .classList.toggle('hidden');

    }

    document.addEventListener('click', function(event) {

        if (!event.target.closest('.relative')) {

            document
                .querySelectorAll('[id^="dropdown-"]')
                .forEach(dropdown => {

                    dropdown.classList.add('hidden');

                });

        }

    });
</script>
