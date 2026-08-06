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

        const events = JSON.parse(calendarDropdown.dataset.events);

        let today = new Date();
        let currentMonth = today.getMonth();
        let currentYear = today.getFullYear();

        calendarBtn.addEventListener('click', function(e) {

            e.stopPropagation();

            const isHidden = calendarDropdown.classList.contains('hidden');

            closeAllHeaderDropdowns();

            if (isHidden) {

                resetCalendarToToday();

                calendarDropdown.classList.remove('hidden');

            }

        });

        calendarDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        document.addEventListener('click', function() {

            if (!calendarDropdown.classList.contains('hidden')) {

                calendarDropdown.classList.add('hidden');

                resetCalendarToToday();

            }

        });

        function formatDateKey(year, month, day) {
            return `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        }

        function getEventsForDate(dateKey) {
            return events.filter(event => event.date === dateKey);
        }

        function resetCalendarToToday() {

            today = new Date();

            currentMonth = today.getMonth();

            currentYear = today.getFullYear();

            renderCalendar();

            const todayKey = formatDateKey(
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

        function renderCalendar() {

            calendarGrid.innerHTML = '';

            const firstDay = new Date(currentYear, currentMonth, 1).getDay();
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

            const monthName = new Date(currentYear, currentMonth)
                .toLocaleString('default', {
                    month: 'long',
                    year: 'numeric'
                });

            calendarMonth.textContent = monthName;

            for (let i = 0; i < firstDay; i++) {
                const empty = document.createElement('div');
                calendarGrid.appendChild(empty);
            }

            for (let day = 1; day <= daysInMonth; day++) {

                const dateKey = formatDateKey(currentYear, currentMonth, day);
                const dayEvents = getEventsForDate(dateKey);

                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className =
                    'flex flex-col items-center justify-center h-12 rounded-lg hover:bg-gray-100 transition';

                const number = document.createElement('span');
                number.className = 'text-sm text-gray-700';
                number.textContent = day;

                if (
                    day === today.getDate() &&
                    currentMonth === today.getMonth() &&
                    currentYear === today.getFullYear()
                ) {
                    number.classList.add('font-bold', 'text-[#123f5e]');
                }

                cell.appendChild(number);

                if (dayEvents.length > 0) {
                    const dot = document.createElement('span');
                    dot.className = 'w-1.5 h-1.5 rounded-full bg-[#123f5e] mt-1';
                    cell.appendChild(dot);
                }

                cell.addEventListener('click', () => {
                    renderEventList(dateKey, day, dayEvents);
                });

                calendarGrid.appendChild(cell);
            }
        }

        function renderEventList(dateKey, day, dayEvents) {

            const date = new Date(dateKey);

            selectedDateTitle.textContent = date.toLocaleDateString('en-US', {
                month: 'long',
                day: 'numeric',
                year: 'numeric'
            });

            calendarEventList.innerHTML = '';

            if (dayEvents.length === 0) {
                calendarEventList.innerHTML = `
                <p class="text-sm text-gray-400">No events.</p>
            `;
                return;
            }

            dayEvents.forEach(event => {

                const item = document.createElement('button');
                item.type = 'button';
                item.className =
                    'w-full flex items-center gap-3 p-3 rounded-xl border hover:bg-gray-50 transition text-left';

                item.innerHTML = `
                <img src="${event.poster ? '/storage/' + event.poster : '/Images/events-imgs/events-banner.png'}"
                     class="w-12 h-12 rounded-lg object-cover">

                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-800 truncate">${event.title}</p>
                    <p class="text-xs text-gray-500">${event.time}</p>
                </div>
            `;

                item.addEventListener('click', () => {
                    window.location.href = `/member/events?openEvent=${event.id}`;
                });

                calendarEventList.appendChild(item);
            });
        }

        calendarPrev.addEventListener('click', () => {
            currentMonth--;

            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }

            renderCalendar();
        });

        calendarNext.addEventListener('click', () => {
            currentMonth++;

            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }

            renderCalendar();
        });

        renderCalendar();

        const todayKey = formatDateKey(
            today.getFullYear(),
            today.getMonth(),
            today.getDate()
        );

        renderEventList(
            todayKey,
            today.getDate(),
            getEventsForDate(todayKey)
        );
    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/scripts/calendar.blade.php ENDPATH**/ ?>