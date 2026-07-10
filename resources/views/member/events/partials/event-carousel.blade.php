<div class="relative">

    <!-- Previous Button -->

    <button id="prevEvents"
        class="hidden absolute -left-16 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white border border-gray-200 shadow hover:bg-gray-100 transition">

        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mx-auto" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">

            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />

        </svg>

    </button>

    <!-- Next Button -->

    <button id="nextEvents"
        class="hidden absolute -right-16 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white border border-gray-200 shadow hover:bg-gray-100 transition">

        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mx-auto" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">

            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />

        </svg>

    </button>

    <!-- Slider -->

    <div class="overflow-hidden">

        <div id="eventsSlider" class="flex transition-transform duration-500 ease-in-out">

            @foreach ($posts->chunk(3) as $page)
                <div class="min-w-full">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        @foreach ($page as $event)
                            @include('member.events.partials.event-card', [
                                'event' => $event,
                            ])
                        @endforeach

                    </div>

                </div>
            @endforeach

        </div>

    </div>

    <!-- Dots -->

    <div id="eventDots" class="flex justify-center items-center gap-3 mt-10">

    </div>

</div>
