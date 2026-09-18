<div id="eventDetailsModal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">

    <!-- MODAL -->

    <div class="bg-white rounded-2xl shadow-xl w-[565px] lg:w-[622px] max-w-[calc(100vw-42px)]">

        <div class="relative p-5">

            <!-- Close -->

            <button id="closeEventModal" type="button"
                class="absolute top-3 right-4 text-gray-500 hover:text-red-500 text-[25px] leading-none transition">

                ×

            </button>


            <!-- TOP -->

            <div class="flex flex-col sm:flex-row gap-[21px]">

                <!-- Poster -->

                <div
                    class="shrink-0 w-full h-[267px] sm:w-[267px] sm:h-[267px] rounded-lg shadow bg-gray-100 flex items-center justify-center overflow-hidden">

                    <img id="modalPoster" class="hidden w-full h-full object-cover">

                    <span id="modalNoPoster" class="text-gray-400 text-[12px] font-medium">

                        No Poster

                    </span>

                </div>


                <!-- DETAILS -->

                <div class="flex-1 min-w-0">

                    <h2 id="modalEventTitle" class="text-[16px] font-bold text-gray-900 leading-tight">

                    </h2>


                    <p class="mt-3 text-[9.5px] uppercase tracking-wide text-gray-400">

                        About This Event

                    </p>


                    <div id="modalDescription" class="mt-1 text-[13.5px] leading-6 text-gray-700">

                    </div>

                </div>

            </div>


            <!-- EVENT INFO -->

            <div class="mt-5 border-t border-gray-200 pt-4">

                <div class="flex flex-wrap justify-center gap-x-[25px] gap-y-3">

                    <!-- Date -->

                    <div class="flex items-center gap-2">

                        <img src="<?php echo e(asset('Images/Member-Side/Events/calendar.png')); ?>" alt="Date"
                            class="h-[17px] w-[17px] object-contain">

                        <span id="modalDate" class="text-[12.5px] text-gray-700">

                        </span>

                    </div>


                    <!-- Time -->

                    <div class="flex items-center gap-2">

                        <img src="<?php echo e(asset('Images/Member-Side/Events/time.png')); ?>" alt="Time"
                            class="h-[17px] w-[17px] object-contain">

                        <span id="modalTime" class="text-[12.5px] text-gray-700">

                        </span>

                    </div>


                    <!-- Registration Fee -->

                    <div id="modalFeeContainer" class="hidden flex items-center gap-2">

                        <span class="text-[12.5px] text-gray-400">
                            Fee
                        </span>

                        <span id="modalFee" class="text-[12.5px] text-gray-700">

                        </span>

                    </div>

                </div>


                <!-- Venue -->

                <div class="flex justify-center mt-3">

                    <div class="flex items-center gap-2">

                        <img src="<?php echo e(asset('Images/Member-Side/Events/location.png')); ?>" alt="Location"
                            class="h-[17px] w-[17px] object-contain">

                        <span id="modalVenue" class="text-[12.5px] text-gray-700">

                        </span>

                    </div>

                </div>

            </div>


            <!-- REGISTER -->

            <div id="registerSection" class="mt-5 flex flex-col items-center">

                <button id="preRegisterBtn" type="button"
                    class="w-[200px] h-[38px] rounded-lg bg-[#123f5e] hover:bg-[#0f3650] text-[12.5px] text-white font-semibold shadow-md transition">

                    PRE REGISTER NOW!

                </button>


                <p id="attendanceNote" class="mt-3 text-[9.5px] italic text-center text-gray-400 max-w-sm">

                    Present your QR code upon arrival at the venue for attendance verification.

                </p>

            </div>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/events/partials/event-details-modal.blade.php ENDPATH**/ ?>