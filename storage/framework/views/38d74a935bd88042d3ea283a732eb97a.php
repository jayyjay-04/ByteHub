<?php
    $calendarEventsData = $calendarEvents->map(function ($event) {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'date' => $event->event_date,
            'time' => \Carbon\Carbon::parse($event->event_time)->format('g:i A'),
            'venue' => $event->venue,
            'poster' => $event->poster,
        ];
    });
?>

<div id="calendarDropdown" data-events='<?php echo json_encode($calendarEventsData, 15, 512) ?>'
    class="hidden absolute right-0 mt-3 w-[420px] rounded-2xl bg-white border shadow-xl z-50">

    <!-- Header -->
    <div class="border-b px-5 py-4">
        <div class="flex items-center justify-between">

            <button id="calendarPrev" type="button" class="text-xl text-gray-500 hover:text-[#123f5e] transition">
                &#8249;
            </button>

            <h2 id="calendarMonth" class="font-semibold text-lg text-[#123f5e]">
            </h2>

            <button id="calendarNext" type="button" class="text-xl text-gray-500 hover:text-[#123f5e] transition">
                &#8250;
            </button>

        </div>
    </div>

    <!-- Weekdays -->
    <div class="grid grid-cols-7 px-4 pt-4 text-xs font-semibold text-center text-gray-500">
        <div>Sun</div>
        <div>Mon</div>
        <div>Tue</div>
        <div>Wed</div>
        <div>Thu</div>
        <div>Fri</div>
        <div>Sat</div>
    </div>

    <!-- Calendar -->
    <div id="calendarGrid" class="grid grid-cols-7 gap-y-2 px-4 py-4">
    </div>

    <div class="border-t"></div>

    <!-- Selected Date Events -->
    <div class="p-5">

        <h3 id="selectedDateTitle" class="font-semibold text-gray-700 mb-3">
            Select a date
        </h3>

        <div id="calendarEventList" class="space-y-3 max-h-56 overflow-y-auto">

            <p class="text-sm text-gray-400">
                No events.
            </p>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/calendar-dropdown.blade.php ENDPATH**/ ?>