<header class="h-16 bg-white border-b flex items-center justify-between px-6">

    <div class="flex items-center">

        <img src="{{ asset('Images/Logos/ByteHub logo_Colored.png') }}" alt="ByteHub Logo" class="h-8">

    </div>

    <div class="flex items-center gap-6">

        <!-- Announcement -->

        <button id="announcementBtn" class="transition">

            <img id="announcementIcon" src="{{ asset('Images/header-imgs/announcement_unselected.png') }}"
                alt="Announcement" class="w-6 h-6 object-contain">

        </button>

        <!-- Calendar -->

        <button id="calendarBtn" class="transition">

            <img id="calendarIcon" src="{{ asset('Images/header-imgs/calendar_unselected.png') }}" alt="Calendar"
                class="w-6 h-6 object-contain">

        </button>

        <!-- Notification -->

        <button id="notificationBtn" class="relative transition">

            <img id="notificationIcon" src="{{ asset('Images/header-imgs/notification_unselected.png') }}"
                alt="Notification" class="w-6 h-6 object-contain">

            <!-- Notification Badge -->

            <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full">
            </span>

        </button>

        <!-- Divider -->

        <div class="w-px h-6 bg-gray-300"></div>

        <!-- Profile Initials -->

        <div class="relative">

            <button id="profileButton" onclick="toggleProfileMenu()"
                class="w-9 h-9 rounded-full bg-[#123f5e] text-white text-sm font-semibold flex items-center justify-center">

                {{ strtoupper(substr(auth()->user()->memberProfile->first_name ?? 'J', 0, 1)) }}
                {{ strtoupper(substr(auth()->user()->memberProfile->last_name ?? 'L', 0, 1)) }}

            </button>

            <!-- Dropdown -->

            <div id="profileMenu" class="hidden absolute right-0 mt-2 w-50 bg-white rounded-lg shadow-lg border z-50">

                <div class="px-4 py-3 border-b">

                    <p class="text-sm font-medium text-gray-800">

                        {{ auth()->user()->memberProfile->first_name ?? 'User' }}

                    </p>

                    <p class="text-xs text-gray-500">

                        {{ auth()->user()->email }}

                    </p>

                </div>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                        class="w-full text-left px-4 py-3 text-sm text-red-500 hover:bg-gray-50 rounded-b-lg">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</header>

<script>
    function resetHeaderIcons() {

        document.getElementById('announcementIcon').src =
            "{{ asset('Images/header-imgs/announcement_unselected.png') }}";

        document.getElementById('calendarIcon').src =
            "{{ asset('Images/header-imgs/calendar_unselected.png') }}";

        document.getElementById('notificationIcon').src =
            "{{ asset('Images/header-imgs/notification_unselected.png') }}";

    }

    function toggleProfileMenu() {

        const menu = document.getElementById('profileMenu');

        menu.classList.toggle('hidden');

    }

    document.addEventListener('click', function(event) {

        const button = document.getElementById('profileButton');

        const menu = document.getElementById('profileMenu');

        if (!button.contains(event.target) &&
            !menu.contains(event.target)) {

            menu.classList.add('hidden');

        }

    });
</script>
