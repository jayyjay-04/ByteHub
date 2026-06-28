<div class="grid grid-cols-4 gap-5 mb-5">

    <!-- TOTAL EVENTS -->

    <div class="bg-white border border-[#cfd9e5] rounded-xl p-4 flex items-center gap-4">

        <!-- Placeholder Icon -->

        <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center shrink-0">

            <span class="text-white text-lg font-bold">

                E

            </span>

        </div>

        <div>

            <h3 class="text-xs text-gray-500">

                Total Events

            </h3>

            <p class="text-2xl font-bold text-gray-800 mt-1">

                {{ $totalEvents }}

            </p>

            <p class="text-[11px] text-gray-400 mt-1">

                All time events

            </p>

        </div>

    </div>

    <!-- UPCOMING EVENTS -->

    <div class="bg-white border border-[#cfd9e5] rounded-xl p-4 flex items-center gap-4">

        <!-- Placeholder Icon -->

        <div class="w-12 h-12 rounded-full bg-green-500 flex items-center justify-center shrink-0">

            <span class="text-white text-lg font-bold">

                U

            </span>

        </div>

        <div>

            <h3 class="text-xs text-gray-500">

                Upcoming Events

            </h3>

            <p class="text-2xl font-bold text-gray-800 mt-1">

                {{ $upcomingEvents }}

            </p>

            <p class="text-[11px] text-gray-400 mt-1">

                Scheduled events

            </p>

        </div>

    </div>

    <!-- PRESENT EVENTS -->

    <div class="bg-white border border-[#cfd9e5] rounded-xl p-4 flex items-center gap-4">

        <!-- Placeholder Icon -->

        <div class="w-12 h-12 rounded-full bg-yellow-500 flex items-center justify-center shrink-0">

            <span class="text-white text-lg font-bold">

                P

            </span>

        </div>

        <div>

            <h3 class="text-xs text-gray-500">

                Present Events

            </h3>

            <p class="text-2xl font-bold text-gray-800 mt-1">

                {{ $presentEvents }}

            </p>

            <p class="text-[11px] text-gray-400 mt-1">

                Currently ongoing

            </p>

        </div>

    </div>

    <!-- FINISHED EVENTS -->

    <div class="bg-white border border-[#cfd9e5] rounded-xl p-4 flex items-center gap-4">

        <!-- Placeholder Icon -->

        <div class="w-12 h-12 rounded-full bg-purple-500 flex items-center justify-center shrink-0">

            <span class="text-white text-lg font-bold">

                F

            </span>

        </div>

        <div>

            <h3 class="text-xs text-gray-500">

                Finished Events

            </h3>

            <p class="text-2xl font-bold text-gray-800 mt-1">

                {{ $finishedEvents }}

            </p>

            <p class="text-[11px] text-gray-400 mt-1">

                Completed events

            </p>

        </div>

    </div>

</div>
