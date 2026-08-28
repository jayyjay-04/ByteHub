<!-- EVENT CAROUSEL -->

<div class="relative w-full min-w-0">

    <!-- PREVIOUS BUTTON -->

    <button id="prevEvents" type="button" title="Previous"
        class="hidden absolute left-2 top-1/2 z-20 -translate-y-1/2
               w-9 h-9 sm:w-10 sm:h-10
               rounded-full bg-white shadow-md
               hover:bg-gray-100 transition
               items-center justify-center">

        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5 text-[#123f5e]" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">

            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />

        </svg>

    </button>


    <!-- NEXT BUTTON -->

    <button id="nextEvents" type="button" title="Next"
        class="hidden absolute right-2 top-1/2 z-20 -translate-y-1/2
               w-9 h-9 sm:w-10 sm:h-10
               rounded-full bg-white shadow-md
               hover:bg-gray-100 transition
               items-center justify-center">

        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5 text-[#123f5e]" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">

            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />

        </svg>

    </button>


    <!-- SLIDER -->

    <div class="w-full min-w-0 overflow-hidden">

        <div id="eventsSlider" class="flex w-full transition-transform duration-500 ease-in-out">

            @foreach ($posts->chunk(3) as $page)
                <div class="min-w-full w-full shrink-0">

                    <div class="grid grid-cols-1 gap-4 sm:gap-6 lg:grid-cols-3 lg:gap-8">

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


    <!-- DOTS -->

    <div id="eventDots" class="flex justify-center items-center gap-2 sm:gap-3 mt-6 sm:mt-10">

    </div>

</div>
