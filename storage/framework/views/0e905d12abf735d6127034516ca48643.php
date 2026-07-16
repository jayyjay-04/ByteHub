<div id="eventDetailsModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl">

        <div class="relative p-7">

            <!-- Close -->

            <button id="closeEventModal"
                class="absolute top-4 right-5 text-gray-500 hover:text-red-500 text-3xl leading-none transition">

                ×

            </button>

            <!-- TOP -->

            <div class="flex flex-col lg:flex-row gap-7">

                <!-- Poster -->

                <div class="shrink-0">

                    <img id="modalPoster" src="" class="w-[280px] h-[280px] rounded-lg object-cover shadow">

                </div>

                <!-- DETAILS -->

                <div class="flex-1">

                    <h2 id="modalEventTitle" class="text-[20px] font-bold text-gray-900 leading-tight">

                    </h2>

                    <p class="mt-5 text-xs uppercase tracking-wide text-gray-400">

                        About This Event

                    </p>

                    <div id="modalDescription" class="mt-2 text-[15px] leading-8 text-gray-700">

                    </div>

                </div>

            </div>

            <!-- EVENT INFO -->

            <div class="mt-8 border-t border-gray-200 pt-6">

                <div class="flex flex-wrap justify-center gap-10">

                    <!-- Date -->

                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M5 11h14M5 5h14v16H5z" />

                        </svg>

                        <span id="modalDate" class="text-sm text-gray-700">

                        </span>

                    </div>

                    <!-- Time -->

                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />

                        </svg>

                        <span id="modalTime" class="text-sm text-gray-700">

                        </span>

                    </div>

                </div>

                <!-- Venue -->

                <div class="flex justify-center mt-5">

                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                        </svg>

                        <span id="modalVenue" class="text-sm text-gray-700">

                        </span>

                    </div>

                </div>

            </div>

            <!-- REGISTER -->

            <div id="registerSection" class="mt-8 flex flex-col items-center">

                <button id="preRegisterBtn"
                    class="w-[250px] h-11 rounded-lg bg-[#123f5e] hover:bg-[#0f3650] text-white font-semibold shadow-md transition">

                    PRE REGISTER NOW!

                </button>

                <p id="attendanceNote" class="mt-4 text-[11px] italic text-center text-gray-400 max-w-md">

                    Present your QR code upon arrival at the venue for attendance verification.

                </p>

            </div>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/events/partials/event-details-modal.blade.php ENDPATH**/ ?>