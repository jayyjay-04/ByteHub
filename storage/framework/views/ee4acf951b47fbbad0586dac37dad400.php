<script>
    document.addEventListener('DOMContentLoaded', () => {

        const calendarBtn = document.getElementById('calendarBtn');
        const calendarDropdown = document.getElementById('calendarDropdown');

        const calendarGrid = document.getElementById('calendarGrid');
        const calendarMonth = document.getElementById('calendarMonth');

        const calendarPrev = document.getElementById('calendarPrev');
        const calendarNext = document.getElementById('calendarNext');

        const selectedDateTitle = document.getElementById('selectedDateTitle');
        const calendarEventList = document.getElementById('calendarEventList');

        if (
            !calendarBtn ||
            !calendarDropdown ||
            !calendarGrid ||
            !calendarMonth ||
            !calendarPrev ||
            !calendarNext ||
            !selectedDateTitle ||
            !calendarEventList
        ) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | CALENDAR EVENTS
        |--------------------------------------------------------------------------
        */

        const events = JSON.parse(
            calendarDropdown.dataset.events || '[]'
        );


        let today = new Date();

        let currentMonth = today.getMonth();

        let currentYear = today.getFullYear();


        /*
        |--------------------------------------------------------------------------
        | POSITION CALENDAR DROPDOWN
        |--------------------------------------------------------------------------
        */

        function positionCalendarDropdown() {

            const buttonRect =
                calendarBtn.getBoundingClientRect();


            const screenPadding = 12;


            const dropdownWidth = Math.min(
                315,
                window.innerWidth - (screenPadding * 2)
            );


            /*
            |--------------------------------------------------------------------------
            | Center dropdown under calendar icon
            |--------------------------------------------------------------------------
            */

            const buttonCenter =
                buttonRect.left + (buttonRect.width / 2);


            let left =
                buttonCenter - (dropdownWidth / 2);


            /*
            |--------------------------------------------------------------------------
            | Prevent left overflow
            |--------------------------------------------------------------------------
            */

            if (left < screenPadding) {

                left = screenPadding;

            }


            /*
            |--------------------------------------------------------------------------
            | Prevent right overflow
            |--------------------------------------------------------------------------
            */

            const maxLeft =
                window.innerWidth -
                dropdownWidth -
                screenPadding;


            if (left > maxLeft) {

                left = maxLeft;

            }


            /*
            |--------------------------------------------------------------------------
            | Apply Position
            |--------------------------------------------------------------------------
            */

            calendarDropdown.style.width =
                `${dropdownWidth}px`;

            calendarDropdown.style.left =
                `${left}px`;

            calendarDropdown.style.top =
                `${buttonRect.bottom + 12}px`;

        }


        /*
        |--------------------------------------------------------------------------
        | OPEN CALENDAR
        |--------------------------------------------------------------------------
        */

        calendarBtn.addEventListener('click', function(e) {

            e.stopPropagation();


            const isHidden =
                calendarDropdown.classList.contains('hidden');


            closeAllHeaderDropdowns();


            if (isHidden) {

                resetCalendarToToday();


                calendarDropdown.classList.remove('hidden');


                positionCalendarDropdown();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | PREVENT DROPDOWN FROM CLOSING
        |--------------------------------------------------------------------------
        */

        calendarDropdown.addEventListener('click', function(e) {

            e.stopPropagation();

        });


        /*
        |--------------------------------------------------------------------------
        | CLOSE WHEN CLICKING OUTSIDE
        |--------------------------------------------------------------------------
        */

        document.addEventListener('click', function() {

            if (!calendarDropdown.classList.contains('hidden')) {

                calendarDropdown.classList.add('hidden');

                resetCalendarToToday();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | FORMAT DATE
        |--------------------------------------------------------------------------
        */

        function formatDateKey(year, month, day) {

            return `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

        }


        /*
        |--------------------------------------------------------------------------
        | GET EVENTS FOR DATE
        |--------------------------------------------------------------------------
        */

        function getEventsForDate(dateKey) {

            return events.filter(event => event.date === dateKey);

        }


        /*
        |--------------------------------------------------------------------------
        | RESET CALENDAR TO TODAY
        |--------------------------------------------------------------------------
        */

        function resetCalendarToToday() {

            today = new Date();

            currentMonth = today.getMonth();

            currentYear = today.getFullYear();


            renderCalendar();


            const todayKey =
                formatDateKey(
                    today.getFullYear(),
                    today.getMonth(),
                    today.getDate()
                );


            renderEventList(
                todayKey,
                today.getDate(),
                getEventsForDate(todayKey)
            );

        }


        /*
        |--------------------------------------------------------------------------
        | RENDER CALENDAR
        |--------------------------------------------------------------------------
        */

        function renderCalendar() {

            calendarGrid.innerHTML = '';


            const firstDay =
                new Date(
                    currentYear,
                    currentMonth,
                    1
                ).getDay();


            const daysInMonth =
                new Date(
                    currentYear,
                    currentMonth + 1,
                    0
                ).getDate();


            const monthName =
                new Date(
                    currentYear,
                    currentMonth
                ).toLocaleString(
                    'default', {
                        month: 'long',
                        year: 'numeric'
                    }
                );


            calendarMonth.textContent =
                monthName;


            /*
            |--------------------------------------------------------------------------
            | EMPTY DAYS BEFORE MONTH START
            |--------------------------------------------------------------------------
            */

            for (
                let i = 0; i < firstDay; i++
            ) {

                const empty =
                    document.createElement('div');

                calendarGrid.appendChild(empty);

            }


            /*
            |--------------------------------------------------------------------------
            | DAYS
            |--------------------------------------------------------------------------
            */

            for (
                let day = 1; day <= daysInMonth; day++
            ) {

                const dateKey =
                    formatDateKey(
                        currentYear,
                        currentMonth,
                        day
                    );


                const dayEvents =
                    getEventsForDate(dateKey);


                const cell =
                    document.createElement('button');


                cell.type = 'button';


                cell.className =
                    'flex h-12 flex-col items-center justify-center rounded-lg transition hover:bg-gray-100';


                /*
                |--------------------------------------------------------------------------
                | DAY NUMBER
                |--------------------------------------------------------------------------
                */

                const number =
                    document.createElement('span');


                number.className =
                    'text-sm text-gray-700';


                number.textContent =
                    day;


                /*
                |--------------------------------------------------------------------------
                | TODAY
                |--------------------------------------------------------------------------
                */

                if (
                    day === today.getDate() &&
                    currentMonth === today.getMonth() &&
                    currentYear === today.getFullYear()
                ) {

                    number.classList.add(
                        'font-bold',
                        'text-[#123f5e]'
                    );

                }


                cell.appendChild(number);


                /*
                |--------------------------------------------------------------------------
                | EVENT DOT
                |--------------------------------------------------------------------------
                */

                if (dayEvents.length > 0) {

                    const dot =
                        document.createElement('span');


                    dot.className =
                        'mt-1 h-1.5 w-1.5 rounded-full bg-[#123f5e]';


                    cell.appendChild(dot);

                }


                /*
                |--------------------------------------------------------------------------
                | DATE CLICK
                |--------------------------------------------------------------------------
                */

                cell.addEventListener('click', () => {

                    renderEventList(
                        dateKey,
                        day,
                        dayEvents
                    );

                });


                calendarGrid.appendChild(cell);

            }

        }


        /*
        |--------------------------------------------------------------------------
        | RENDER EVENT LIST
        |--------------------------------------------------------------------------
        */

        function renderEventList(
            dateKey,
            day,
            dayEvents
        ) {

            const date =
                new Date(dateKey);


            selectedDateTitle.textContent =
                date.toLocaleDateString(
                    'en-US', {
                        month: 'long',
                        day: 'numeric',
                        year: 'numeric'
                    }
                );


            calendarEventList.innerHTML = '';


            /*
            |--------------------------------------------------------------------------
            | NO EVENTS
            |--------------------------------------------------------------------------
            */

            if (dayEvents.length === 0) {

                calendarEventList.innerHTML = `
                    <p class="text-xs text-gray-400">
                        No events.
                    </p>
                `;

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | EVENTS
            |--------------------------------------------------------------------------
            */

            dayEvents.forEach(event => {

                const item =
                    document.createElement('button');


                item.type = 'button';


                item.className =
                    'flex w-full items-center gap-2 rounded-lg border p-2 text-left transition hover:bg-gray-50';


                item.innerHTML = `
                    <img
                        src="${event.poster
                            ? '/storage/' + event.poster
                            : '/Images/events-imgs/events-banner.png'}"
                        class="h-10 w-10 shrink-0 rounded-lg object-cover"
                    >

                    <div class="min-w-0 flex-1">

                        <p class="truncate text-xs font-medium text-gray-800">
                            ${event.title}
                        </p>

                        <p class="text-[10px] text-gray-500">
                            ${event.time}
                        </p>

                    </div>
                `;


                item.addEventListener('click', () => {

                    window.location.href =
                        `/member/events?openEvent=${event.id}`;

                });


                calendarEventList.appendChild(item);

            });

        }


        /*
        |--------------------------------------------------------------------------
        | PREVIOUS MONTH
        |--------------------------------------------------------------------------
        */

        calendarPrev.addEventListener('click', () => {

            currentMonth--;


            if (currentMonth < 0) {

                currentMonth = 11;

                currentYear--;

            }


            renderCalendar();

        });


        /*
        |--------------------------------------------------------------------------
        | NEXT MONTH
        |--------------------------------------------------------------------------
        */

        calendarNext.addEventListener('click', () => {

            currentMonth++;


            if (currentMonth > 11) {

                currentMonth = 0;

                currentYear++;

            }


            renderCalendar();

        });


        /*
        |--------------------------------------------------------------------------
        | INITIAL CALENDAR
        |--------------------------------------------------------------------------
        */

        renderCalendar();


        const todayKey =
            formatDateKey(
                today.getFullYear(),
                today.getMonth(),
                today.getDate()
            );


        renderEventList(
            todayKey,
            today.getDate(),
            getEventsForDate(todayKey)
        );


        /*
        |--------------------------------------------------------------------------
        | WINDOW RESIZE
        |--------------------------------------------------------------------------
        */

        window.addEventListener('resize', function() {

            if (
                !calendarDropdown.classList.contains('hidden')
            ) {

                positionCalendarDropdown();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | WINDOW SCROLL
        |--------------------------------------------------------------------------
        */

        window.addEventListener('scroll', function() {

            if (
                !calendarDropdown.classList.contains('hidden')
            ) {

                positionCalendarDropdown();

            }

        });

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/scripts/calendar.blade.php ENDPATH**/ ?>