<div id="preRegisterModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-xl overflow-hidden">

        <!-- Confirmation Icon -->
        <div class="pt-8 flex justify-center">
            <div class="w-20 h-20 rounded-full bg-[#fdbb45] flex items-center justify-center">
                <span class="text-white text-6xl font-bold leading-none">!</span>
            </div>
        </div>

        <!-- Header -->
        <div class="px-6 pt-4 text-center">
            <h2 class="text-2xl font-semibold text-gray-800">
                Pre-registration Confirmation
            </h2>

            <p class="text-sm text-gray-400 mt-1">
                Check first your information before you proceed.
            </p>
        </div>

        <form id="preRegisterForm" method="POST">

            @csrf

            <div class="px-8 pt-4 pb-7">

                <!-- Confirmation Details -->
                <div class="bg-gray-50 border border-gray-200 rounded-2xl px-5 py-4">

                    <!-- Name -->
                    <div class="grid grid-cols-[205px_1fr] items-center py-1.5">
                        <div class="text-gray-500 text-base">
                            Name
                        </div>

                        <div class="border-l border-gray-300 pl-5 text-gray-800 text-base">
                            {{ $memberProfile?->fullName() ?? auth()->user()->username }}
                        </div>
                    </div>

                    <!-- Event -->
                    <div class="grid grid-cols-[205px_1fr] items-center py-1.5">
                        <div class="text-gray-500 text-base">
                            Event
                        </div>

                        <div id="confirmEventTitle" class="border-l border-gray-300 pl-5 text-gray-800 text-base">
                        </div>
                    </div>

                    <!-- Membership ID -->
                    <div class="grid grid-cols-[205px_1fr] items-center py-1.5">
                        <div class="text-gray-500 text-base">
                            Membership ID
                        </div>

                        <div class="border-l border-gray-300 pl-5 text-gray-800 text-base">
                            {{ $memberProfile?->membership_id ?? 'Not Assigned Yet' }}
                        </div>
                    </div>

                    <!-- Paid Event Details -->
                    <div id="paidEventDetails">

                        <!-- Registration Fee -->
                        <div class="grid grid-cols-[205px_1fr] items-center py-1.5">
                            <div class="text-gray-500 text-base">
                                Registration Fee
                            </div>

                            <div id="confirmRegistrationFee"
                                class="border-l border-gray-300 pl-5 text-gray-800 text-base">
                                -
                            </div>
                        </div>

                        <!-- Registration Fee Deadline -->
                        <div class="grid grid-cols-[205px_1fr] items-center py-1.5">
                            <div class="text-gray-500 text-base">
                                Registration Fee Deadline
                            </div>

                            <div id="confirmRegistrationFeeDeadline"
                                class="border-l border-gray-300 pl-5 text-gray-800 text-base">
                                -
                            </div>
                        </div>

                    </div>

                    <!-- Free Event Details -->
                    <div id="freeEventDetails" class="hidden">

                        <div class="grid grid-cols-[205px_1fr] items-center py-1.5">
                            <div class="text-gray-500 text-base">
                                Registration Fee
                            </div>

                            <div class="border-l border-gray-300 pl-5 text-gray-800 text-base">
                                None - Open Event
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Paid Event Message -->
                <div id="paidEventMessage" class="mt-4 text-center text-sm text-gray-800 leading-tight">

                    Your slot will be temporarily secured upon confirmation.
                    Please submit your registration fee on or before
                    <strong id="confirmDeadlineText">the deadline</strong>
                    to keep your slot.<br>

                    Failure to submit the payment before the deadline will void your
                    <strong>pre-registration</strong> and released your reserved slot.

                </div>

                <!-- Free Event Message -->
                <div id="freeEventMessage" class="hidden mt-4 text-center text-sm text-gray-800 leading-tight">

                    This is a free/open event. No registration fee is required, and your
                    pre-registration will be recorded upon confirmation.

                </div>

                <!-- Buttons -->
                <div class="flex justify-center gap-2 mt-5">

                    <button type="button" id="cancelPreRegister"
                        class="border border-gray-800 rounded-lg px-7 py-2.5 text-sm font-medium text-gray-800 hover:bg-gray-100 transition">
                        CANCEL
                    </button>

                    <button type="submit"
                        class="bg-[#123f5e] text-white rounded-lg px-9 py-2.5 text-sm font-medium hover:bg-[#0e3149] transition">
                        CONFIRM
                    </button>

                </div>

                <!-- Footer Note -->
                <p class="text-center text-xs text-gray-400 mt-6">
                    Please review the details above before confirming your pre-registration
                </p>

            </div>

        </form>

    </div>

</div>
