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

                <div
                    class="shrink-0 w-[280px] h-[280px] rounded-lg shadow bg-gray-100 flex items-center justify-center overflow-hidden">

                    <img id="modalPoster" class="hidden w-full h-full object-cover">

                    <span id="modalNoPoster" class="text-gray-400 text-sm font-medium">

                        No Poster

                    </span>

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

                        <img src="<?php echo e(asset('Images/Member-Side/Events/calendar.png')); ?>" alt="Date"
                            class="h-5 w-5 object-contain">

                        <span id="modalDate" class="text-sm text-gray-700">

                        </span>

                    </div>

                    <!-- Time -->

                    <div class="flex items-center gap-2">

                        <img src="<?php echo e(asset('Images/Member-Side/Events/time.png')); ?>" alt="Time"
                            class="h-5 w-5 object-contain">

                        <span id="modalTime" class="text-sm text-gray-700">

                        </span>

                    </div>

                </div>

                <!-- Venue -->

                <div class="flex justify-center mt-5">

                    <div class="flex items-center gap-2">

                        <img src="<?php echo e(asset('Images/Member-Side/Events/location.png')); ?>" alt="Location"
                            class="h-5 w-5 object-contain">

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