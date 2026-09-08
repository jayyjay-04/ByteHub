<?php
    use Illuminate\Support\Facades\Storage;

    $calendarEventsData = $calendarEvents->map(function ($event) {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'date' => $event->event_date,
            'time' => \Carbon\Carbon::parse($event->event_time)->format('g:i A'),
            'venue' => $event->venue,
            'poster' => $event->poster ? Storage::disk('public-bucket')->url($event->poster) : null,
        ];
    });
?>


<!-- CALENDAR DROPDOWN -->
<div id="calendarDropdown" data-events='<?php echo json_encode($calendarEventsData, 15, 512) ?>'
    class="hidden fixed z-50 w-[315px] max-w-[calc(100vw-1.5rem)] overflow-hidden rounded-xl border bg-white shadow-xl">

    <!-- HEADER -->
    <div class="border-b px-4 py-3">

        <div class="flex items-center justify-between">

            <button id="calendarPrev" type="button" class="text-lg text-gray-500 transition hover:text-[#123f5e]">

                &#8249;

            </button>


            <h2 id="calendarMonth" class="text-sm font-semibold text-[#123f5e]">

            </h2>


            <button id="calendarNext" type="button" class="text-lg text-gray-500 transition hover:text-[#123f5e]">

                &#8250;

            </button>

        </div>

    </div>


    <!-- WEEKDAYS -->
    <div class="grid grid-cols-7 px-3 pt-3 text-[9px] font-semibold text-center text-gray-500">

        <div>Sun</div>
        <div>Mon</div>
        <div>Tue</div>
        <div>Wed</div>
        <div>Thu</div>
        <div>Fri</div>
        <div>Sat</div>

    </div>


    <!-- CALENDAR -->
    <div id="calendarGrid" class="grid grid-cols-7 gap-y-1.5 px-3 py-3">

    </div>


    <div class="border-t"></div>


    <!-- SELECTED DATE EVENTS -->
    <div class="p-4">

        <h3 id="selectedDateTitle" class="mb-2 text-sm font-semibold text-gray-700">

            Select a date

        </h3>


        <div id="calendarEventList" class="max-h-42 space-y-2 overflow-y-auto">

            <p class="text-xs text-gray-400">

                No events.

            </p>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/calendar-dropdown.blade.php ENDPATH**/ ?>