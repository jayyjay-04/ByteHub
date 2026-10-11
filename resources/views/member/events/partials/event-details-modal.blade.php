<div id="eventDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-3 sm:p-4">

    <!-- MODAL POSITION WRAPPER -->

    <div class="flex min-h-full w-full items-start justify-center py-3 sm:items-center sm:py-0">

        <!-- MODAL -->

        <div
            class="w-full max-w-[565px] overflow-hidden rounded-2xl bg-white shadow-xl sm:max-w-[565px] lg:max-w-[622px]">

            <!-- SCROLLABLE CONTENT -->

            <div class="relative max-h-[92vh] overflow-y-auto p-4 sm:max-h-[90vh] sm:p-5">

                <!-- CLOSE -->

                <button id="closeEventModal" type="button"
                    class="absolute right-3 top-3 z-20 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-[24px] leading-none text-gray-500 shadow-sm transition hover:text-red-500 sm:right-4 sm:top-3">

                    ×

                </button>


                <!-- TOP -->

                <div class="flex flex-col gap-4 sm:flex-row sm:gap-[21px]">

                    <!-- POSTER -->

                    <div
                        class="mx-auto flex h-[180px] w-full max-w-[280px] shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gray-100 shadow
                               sm:mx-0 sm:h-[267px] sm:w-[267px] sm:max-w-none">

                        <img id="modalPoster" class="hidden h-full w-full object-cover">

                        <span id="modalNoPoster" class="text-[12px] font-medium text-gray-400">

                            No Poster

                        </span>

                    </div>


                    <!-- DETAILS -->

                    <div class="min-w-0 flex-1">

                        <h2 id="modalEventTitle"
                            class="pr-8 text-[15px] font-bold leading-tight text-gray-900 sm:pr-0 sm:text-[16px]">
                        </h2>

                        <p class="mt-2 text-[9px] uppercase tracking-wide text-gray-400 sm:mt-3 sm:text-[9.5px]">

                            About This Event

                        </p>

                        <div id="modalDescription"
                            class="mt-1 text-[12px] leading-5 text-gray-700 sm:text-[13.5px] sm:leading-6">
                        </div>

                    </div>

                </div>


                <!-- EVENT INFO -->

                <div class="mt-4 border-t border-gray-200 pt-3 sm:mt-5 sm:pt-4">

                    <div
                        class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-center sm:gap-x-[25px] sm:gap-y-3">

                        <!-- DATE -->

                        <div class="flex items-center justify-center gap-1.5 sm:gap-2">

                            <img src="{{ asset('Images/Member-Side/Events/calendar.png') }}" alt="Date"
                                class="h-[15px] w-[15px] object-contain sm:h-[17px] sm:w-[17px]">

                            <span id="modalDate" class="text-[11px] text-gray-700 sm:text-[12.5px]">
                            </span>

                        </div>


                        <!-- TIME -->

                        <div class="flex items-center justify-center gap-1.5 sm:gap-2">

                            <img src="{{ asset('Images/Member-Side/Events/time.png') }}" alt="Time"
                                class="h-[15px] w-[15px] object-contain sm:h-[17px] sm:w-[17px]">

                            <span id="modalTime" class="text-[11px] text-gray-700 sm:text-[12.5px]">
                            </span>

                        </div>


                        <!-- FEE -->

                        <div id="modalFeeContainer" class="hidden items-center justify-center gap-1.5 sm:gap-2">

                            <span class="text-[11px] text-gray-400 sm:text-[12.5px]">

                                Fee

                            </span>

                            <span id="modalFee" class="text-[11px] text-gray-700 sm:text-[12.5px]">
                            </span>

                        </div>

                    </div>


                    <!-- VENUE -->

                    <div class="mt-2 flex w-full justify-center sm:mt-3">

                        <div class="flex max-w-full items-center justify-center gap-1.5 text-center sm:gap-2">

                            <img src="{{ asset('Images/Member-Side/Events/location.png') }}" alt="Location"
                                class="h-[15px] w-[15px] shrink-0 object-contain sm:h-[17px] sm:w-[17px]">

                            <span id="modalVenue" class="break-words text-[11px] text-gray-700 sm:text-[12.5px]">
                            </span>

                        </div>

                    </div>

                </div>


                <!-- REGISTRATION -->

                <div id="registerSection"
                    class="mt-4 flex w-full flex-col items-center justify-center text-center sm:mt-5">

                    <button id="preRegisterBtn" type="button"
                        class="h-[36px] w-full max-w-[220px] rounded-lg bg-[#123f5e] text-[11.5px] font-semibold text-white shadow-md transition hover:bg-[#0f3650]
                               sm:h-[38px] sm:w-[200px] sm:text-[12.5px]">

                        PRE REGISTER NOW!

                    </button>

                    <p id="attendanceNote"
                        class="mt-2 max-w-sm px-2 text-center text-[9px] italic leading-4 text-gray-400 sm:mt-3 sm:text-[9.5px]">

                        Present your QR code upon arrival at the venue for attendance verification.

                    </p>

                </div>


                <!-- FINISHED EVENT SECTION -->

                <div id="finishedEventSection" class="mt-4 hidden w-full border-t border-gray-200 pt-3 sm:mt-5 sm:pt-4">

                    <!-- ATTENDANCE -->

                    <div class="flex w-full items-center justify-center gap-2 text-center">

                        <span class="text-[10px] text-gray-500 sm:text-[11px]">

                            Attendance:

                        </span>

                        <span id="modalAttendanceStatus" class="text-[10px] font-semibold sm:text-[11px]">
                        </span>

                    </div>


                    <!-- NO ATTENDANCE -->

                    <div id="evaluationUnavailable"
                        class="mx-auto mt-3 hidden w-full max-w-[420px] rounded-lg bg-gray-50 px-3 py-2.5 text-center sm:mt-4 sm:px-4 sm:py-3">

                        <p class="text-[10px] leading-4 text-gray-500 sm:text-[11px] sm:leading-5">

                            Evaluation and certificate are unavailable because
                            no attendance record was found for this event.

                        </p>

                    </div>


                    <!-- EVALUATION REQUIRED -->

                    <div id="evaluationAction" class="mx-auto mt-3 hidden w-full max-w-[420px] text-center sm:mt-4">

                        <div class="flex w-full flex-col items-center justify-center">

                            <p
                                class="mb-2 px-2 text-[10px] leading-4 text-gray-500 sm:mb-3 sm:text-[11px] sm:leading-5">

                                Complete the event evaluation to unlock your
                                certificate of participation.

                            </p>

                            <a id="evaluateEventBtn" href="#"
                                class="inline-flex h-[36px] w-full max-w-[220px] items-center justify-center rounded-lg bg-[#123f5e] text-[11px] font-semibold text-white shadow-md transition hover:bg-[#0f3650]
                                       sm:h-[38px] sm:w-[220px] sm:text-[12px]">

                                EVALUATE EVENT

                            </a>

                        </div>

                    </div>


                    <!-- EVALUATION COMPLETED -->

                    <div id="evaluationCompleted" class="mx-auto mt-3 hidden w-full max-w-[420px] sm:mt-4">

                        <div class="flex w-full flex-col items-center justify-center">

                            <div
                                class="w-full rounded-lg border border-green-200 bg-green-50 px-3 py-2.5 text-center sm:px-4 sm:py-3">

                                <p class="text-[10px] font-semibold text-green-700 sm:text-[11px]">

                                    Evaluation Submitted

                                </p>

                                <p class="mt-1 text-[9px] leading-4 text-green-600 sm:text-[10px] sm:leading-5">

                                    You have completed the event evaluation.
                                    Your certificate of participation is now available.

                                </p>

                            </div>

                            <a id="downloadCertificateBtn" href="#"
                                class="mt-2 inline-flex h-[36px] w-full max-w-[220px] items-center justify-center rounded-lg bg-[#123f5e] text-[11px] font-semibold text-white shadow-md transition hover:bg-[#0f3650]
                                       sm:mt-3 sm:h-[38px] sm:w-[220px] sm:text-[12px]">

                                DOWNLOAD CERTIFICATE

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
