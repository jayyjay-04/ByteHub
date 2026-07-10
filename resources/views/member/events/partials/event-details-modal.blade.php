<div id="eventDetailsModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl">

        <div class="relative p-8">

            <!-- Close -->

            <button id="closeEventModal"
                class="absolute top-4 right-5 text-red-500 text-4xl leading-none hover:text-red-700">

                ×

            </button>

            <div class="grid lg:grid-cols-2 gap-8">

                <!-- Poster -->

                <div>

                    <img id="modalPoster" src="" class="w-full rounded-lg border object-cover">

                </div>

                <!-- Details -->

                <div class="flex flex-col">

                    <!-- Title -->

                    <h2 id="modalEventTitle" class="text-3xl font-bold text-gray-800 mb-5">

                    </h2>

                    <!-- About -->

                    <p class="text-sm text-gray-400 mb-2">

                        About This Event

                    </p>

                    <div id="modalDescription" class="text-gray-700 leading-8 text-[15px]">

                    </div>

                    <!-- Event Info -->

                    <div class="mt-8 space-y-4">

                        <div class="flex items-center gap-3">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3M5 11h14" />

                            </svg>

                            <span id="modalDate" class="text-sm text-gray-700">

                            </span>

                        </div>

                        <div class="flex items-center gap-3">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3" />

                            </svg>

                            <span id="modalTime" class="text-sm text-gray-700">

                            </span>

                        </div>

                        <div class="flex items-center gap-3">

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

                    <!-- Registration Button -->

                    <div id="registerSection" class="mt-10">

                        <button id="preRegisterBtn"
                            class="w-full bg-[#123f5e] hover:bg-[#0f3650] text-white py-3 rounded-lg transition">

                            PRE REGISTER NOW

                        </button>

                        <p id="attendanceNote" class="mt-5 text-xs italic text-center text-gray-400">

                            Present your QR code upon arrival at the venue for attendance verification.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
