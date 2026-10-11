<div id="eventDetailsModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">

    <!-- MODAL -->

    <div class="w-[565px] max-w-[calc(100vw-42px)] rounded-2xl bg-white shadow-xl lg:w-[622px]">

        <div class="relative p-5">

            <!-- CLOSE -->

            <button id="closeEventModal" type="button"
                class="absolute right-4 top-3 text-[25px] leading-none text-gray-500 transition hover:text-red-500">

                ×

            </button>

            <!-- TOP -->

            <div class="flex flex-col gap-[21px] sm:flex-row">

                <!-- POSTER -->

                <div
                    class="flex h-[267px] w-full shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gray-100 shadow sm:h-[267px] sm:w-[267px]">

                    <img id="modalPoster" class="hidden h-full w-full object-cover">

                    <span id="modalNoPoster" class="text-[12px] font-medium text-gray-400">

                        No Poster

                    </span>

                </div>

                <!-- DETAILS -->

                <div class="min-w-0 flex-1">

                    <h2 id="modalEventTitle" class="text-[16px] font-bold leading-tight text-gray-900">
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

                    <!-- DATE -->

                    <div class="flex items-center gap-2">

                        <img src="{{ asset('Images/Member-Side/Events/calendar.png') }}" alt="Date"
                            class="h-[17px] w-[17px] object-contain">

                        <span id="modalDate" class="text-[12.5px] text-gray-700">
                        </span>

                    </div>

                    <!-- TIME -->

                    <div class="flex items-center gap-2">

                        <img src="{{ asset('Images/Member-Side/Events/time.png') }}" alt="Time"
                            class="h-[17px] w-[17px] object-contain">

                        <span id="modalTime" class="text-[12.5px] text-gray-700">
                        </span>

                    </div>

                    <!-- FEE -->

                    <div id="modalFeeContainer" class="hidden items-center gap-2">

                        <span class="text-[12.5px] text-gray-400">

                            Fee

                        </span>

                        <span id="modalFee" class="text-[12.5px] text-gray-700">
                        </span>

                    </div>

                </div>

                <!-- VENUE -->

                <div class="mt-3 flex justify-center">

                    <div class="flex items-center gap-2">

                        <img src="{{ asset('Images/Member-Side/Events/location.png') }}" alt="Location"
                            class="h-[17px] w-[17px] object-contain">

                        <span id="modalVenue" class="text-[12.5px] text-gray-700">
                        </span>

                    </div>

                </div>

            </div>

            <!-- REGISTRATION -->

            <div id="registerSection" class="mt-5 flex flex-col items-center">

                <button id="preRegisterBtn" type="button"
                    class="h-[38px] w-[200px] rounded-lg bg-[#123f5e] text-[12.5px] font-semibold text-white shadow-md transition hover:bg-[#0f3650]">

                    PRE REGISTER NOW!

                </button>

                <p id="attendanceNote" class="mt-3 max-w-sm text-center text-[9.5px] italic text-gray-400">

                    Present your QR code upon arrival at the venue for attendance verification.

                </p>

            </div>

            <!-- FINISHED EVENT SECTION -->

            <div id="finishedEventSection" class="mt-5 hidden w-full border-t border-gray-200 pt-4">

                <!-- ATTENDANCE STATUS -->

                <div class="flex w-full items-center justify-center gap-2 text-center">

                    <span class="text-[11px] text-gray-500">

                        Attendance:

                    </span>

                    <span id="modalAttendanceStatus" class="text-[11px] font-semibold">
                    </span>

                </div>

                <!-- NO ATTENDANCE -->

                <div id="evaluationUnavailable" class="mt-4 hidden rounded-lg bg-gray-50 px-4 py-3 text-center">

                    <p class="text-[11px] leading-5 text-gray-500">

                        Evaluation and certificate are unavailable because
                        no attendance record was found for this event.

                    </p>

                </div>

                <!-- EVALUATION REQUIRED -->

                <div id="evaluationAction" class="mt-4 hidden text-center">

                    <p class="mb-3 text-[11px] leading-5 text-gray-500">

                        Complete the event evaluation to unlock your
                        certificate of participation.

                    </p>

                    <a id="evaluateEventBtn" href="#"
                        class="inline-flex h-[38px] w-[200px] items-center justify-center rounded-lg bg-[#123f5e] text-[12px] font-semibold text-white shadow-md transition hover:bg-[#0f3650]">

                        EVALUATE EVENT

                    </a>

                </div>

                <!-- EVALUATION COMPLETED -->

                <div id="evaluationCompleted" class="mt-4 hidden w-full">

                    <div class="mx-auto flex w-full max-w-[420px] flex-col items-center">

                        <div class="w-full rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-center">

                            <p class="text-[11px] font-semibold text-green-700">

                                Evaluation Submitted

                            </p>

                            <p class="mt-1 text-[10px] leading-5 text-green-600">

                                You have completed the event evaluation.
                                Your certificate of participation is now available.

                            </p>

                        </div>

                        <a id="downloadCertificateBtn" href="#"
                            class="mt-3 inline-flex h-[38px] w-[220px] items-center justify-center rounded-lg bg-[#123f5e] text-[12px] font-semibold text-white shadow-md transition hover:bg-[#0f3650]">

                            DOWNLOAD CERTIFICATE

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
