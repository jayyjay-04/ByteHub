<div id="preRegisterModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-[32.5rem] overflow-hidden">

        <!-- Confirmation Icon -->

        <div class="pt-7 flex justify-center">

            <div class="w-[72px] h-[72px] rounded-full bg-[#fdbb45] flex items-center justify-center">

                <span class="text-white text-5xl font-bold leading-none">
                    !
                </span>

            </div>

        </div>


        <!-- Header -->

        <div class="px-5 pt-3.5 text-center">

            <h2 class="text-xl font-semibold text-gray-800">
                Pre-registration Confirmation
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Check first your information before you proceed.
            </p>

        </div>


        <form id="preRegisterForm" method="POST">

            <?php echo csrf_field(); ?>

            <div class="px-7 pt-3.5 pb-6">


                <!-- ==========================================================
                     CONFIRMATION DETAILS
                     ========================================================== -->

                <div class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3">


                    <!-- NAME -->

                    <div class="grid grid-cols-[185px_1fr] items-center py-1.5">

                        <div class="text-gray-500 text-sm">
                            Name
                        </div>

                        <div class="border-l border-gray-300 pl-4 text-gray-800 text-sm">

                            <?php echo e($memberProfile?->fullName() ?? auth()->user()->username); ?>


                        </div>

                    </div>


                    <!-- EVENT -->

                    <div class="grid grid-cols-[185px_1fr] items-center py-1.5">

                        <div class="text-gray-500 text-sm">
                            Event
                        </div>

                        <div id="confirmEventTitle" class="border-l border-gray-300 pl-4 text-gray-800 text-sm">

                        </div>

                    </div>


                    <!-- MEMBERSHIP ID -->

                    <div class="grid grid-cols-[185px_1fr] items-center py-1.5">

                        <div class="text-gray-500 text-sm">
                            Membership ID
                        </div>

                        <div class="border-l border-gray-300 pl-4 text-gray-800 text-sm">

                            <?php echo e($memberProfile?->membership_id ?? 'Not Assigned Yet'); ?>


                        </div>

                    </div>


                    <!-- ======================================================
                         PAID EVENT DETAILS
                         ====================================================== -->

                    <div id="paidEventDetails">


                        <!-- REGISTRATION FEE -->

                        <div class="grid grid-cols-[185px_1fr] items-center py-1.5">

                            <div class="text-gray-500 text-sm">
                                Registration Fee
                            </div>

                            <div id="confirmRegistrationFee"
                                class="border-l border-gray-300 pl-4 text-gray-800 text-sm">

                                -

                            </div>

                        </div>


                        <!-- REGISTRATION FEE DEADLINE -->

                        <div class="grid grid-cols-[185px_1fr] items-center py-1.5">

                            <div class="text-gray-500 text-sm">
                                Registration Fee Deadline
                            </div>

                            <div id="confirmRegistrationFeeDeadline"
                                class="border-l border-gray-300 pl-4 text-gray-800 text-sm">

                                -

                            </div>

                        </div>


                    </div>


                    <!-- ======================================================
                         FREE EVENT DETAILS
                         ====================================================== -->

                    <div id="freeEventDetails" class="hidden">

                        <div class="grid grid-cols-[185px_1fr] items-center py-1.5">

                            <div class="text-gray-500 text-sm">
                                Registration Fee
                            </div>

                            <div class="border-l border-gray-300 pl-4 text-gray-800 text-sm">

                                None - Open Event

                            </div>

                        </div>

                    </div>


                </div>


                <!-- ==========================================================
                     PAID EVENT MESSAGE
                     ========================================================== -->

                <div id="paidEventMessage" class="mt-3.5 text-center text-xs text-gray-800 leading-tight">

                    Your slot will be temporarily secured upon confirmation.
                    Please submit your registration fee on or before
                    <strong id="confirmDeadlineText">
                        the deadline
                    </strong>
                    to keep your slot.
                    <br>

                    Failure to submit the payment before the deadline will void
                    your <strong>pre-registration</strong> and release your
                    reserved slot.

                </div>


                <!-- ==========================================================
                     FREE EVENT MESSAGE
                     ========================================================== -->

                <div id="freeEventMessage" class="hidden mt-3.5 text-center text-xs text-gray-800 leading-tight">

                    This is a free/open event. No registration fee is required,
                    and your pre-registration will be recorded upon confirmation.

                </div>


                <!-- ==========================================================
                     BUTTONS
                     ========================================================== -->

                <div class="flex justify-center gap-2 mt-4">

                    <button type="button" id="cancelPreRegister"
                        class="border border-gray-800 rounded-lg px-6 py-2 text-xs font-medium text-gray-800 hover:bg-gray-100 transition">

                        CANCEL

                    </button>


                    <button type="submit"
                        class="bg-[#123f5e] text-white rounded-lg px-8 py-2 text-xs font-medium hover:bg-[#0e3149] transition">

                        CONFIRM

                    </button>

                </div>


                <!-- ==========================================================
                     FOOTER NOTE
                     ========================================================== -->

                <p class="text-center text-[11px] text-gray-400 mt-5">

                    Please review the details above before confirming your
                    pre-registration

                </p>


            </div>

        </form>

    </div>

</div>


<script>
    /*
    |--------------------------------------------------------------------------
    | Open Pre-registration Confirmation Modal
    |--------------------------------------------------------------------------
    |
    | Parameters:
    | - eventId
    | - eventTitle
    | - eventFee
    | - registrationFeeDeadline
    |
    */

    function openPreRegisterModal(
        eventId,
        eventTitle,
        eventFee,
        registrationFeeDeadline
    ) {

        /*
        |--------------------------------------------------------------------------
        | Form
        |--------------------------------------------------------------------------
        */

        const form =
            document.getElementById('preRegisterForm');


        /*
        |--------------------------------------------------------------------------
        | Modal
        |--------------------------------------------------------------------------
        */

        const modal =
            document.getElementById('preRegisterModal');


        /*
        |--------------------------------------------------------------------------
        | Event Title
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('confirmEventTitle')
            .textContent = eventTitle ?? '';


        /*
        |--------------------------------------------------------------------------
        | Registration Fee
        |--------------------------------------------------------------------------
        */

        const fee =
            parseFloat(eventFee || 0);


        /*
        |--------------------------------------------------------------------------
        | Paid Event
        |--------------------------------------------------------------------------
        */

        if (fee > 0) {

            /*
            | Show paid event details
            */

            document
                .getElementById('paidEventDetails')
                .classList
                .remove('hidden');


            /*
            | Hide free event details
            */

            document
                .getElementById('freeEventDetails')
                .classList
                .add('hidden');


            /*
            | Show paid message
            */

            document
                .getElementById('paidEventMessage')
                .classList
                .remove('hidden');


            /*
            | Hide free message
            */

            document
                .getElementById('freeEventMessage')
                .classList
                .add('hidden');


            /*
            | Display registration fee
            */

            document
                .getElementById('confirmRegistrationFee')
                .textContent =
                '₱' + fee.toLocaleString('en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });


            /*
            | Display registration fee deadline
            */

            if (registrationFeeDeadline) {

                const deadlineDate =
                    new Date(
                        registrationFeeDeadline + 'T00:00:00'
                    );


                const formattedDeadline =
                    deadlineDate.toLocaleDateString(
                        'en-US', {
                            month: 'long',
                            day: 'numeric',
                            year: 'numeric'
                        }
                    );


                document
                    .getElementById('confirmRegistrationFeeDeadline')
                    .textContent =
                    formattedDeadline;


                /*
                | Display deadline inside message
                */

                document
                    .getElementById('confirmDeadlineText')
                    .textContent =
                    formattedDeadline;

            } else {

                document
                    .getElementById('confirmRegistrationFeeDeadline')
                    .textContent =
                    '-';


                document
                    .getElementById('confirmDeadlineText')
                    .textContent =
                    'the deadline';

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Free Event
        |--------------------------------------------------------------------------
        */
        else {

            /*
            | Hide paid details
            */

            document
                .getElementById('paidEventDetails')
                .classList
                .add('hidden');


            /*
            | Show free details
            */

            document
                .getElementById('freeEventDetails')
                .classList
                .remove('hidden');


            /*
            | Hide paid message
            */

            document
                .getElementById('paidEventMessage')
                .classList
                .add('hidden');


            /*
            | Show free message
            */

            document
                .getElementById('freeEventMessage')
                .classList
                .remove('hidden');


            /*
            | Reset paid event values
            */

            document
                .getElementById('confirmRegistrationFee')
                .textContent =
                '-';


            document
                .getElementById('confirmRegistrationFeeDeadline')
                .textContent =
                '-';


            document
                .getElementById('confirmDeadlineText')
                .textContent =
                'the deadline';

        }


        /*
        |--------------------------------------------------------------------------
        | Form Action
        |--------------------------------------------------------------------------
        |
        | Change this route only if your existing pre-registration route
        | uses a different URL.
        |
        */

        form.action =
            '/member/events/' + eventId + '/register';


        /*
        |--------------------------------------------------------------------------
        | Show Modal
        |--------------------------------------------------------------------------
        */

        modal
            .classList
            .remove('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Close Pre-registration Modal
    |--------------------------------------------------------------------------
    */

    function closePreRegisterModal() {

        document
            .getElementById('preRegisterModal')
            .classList
            .add('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Cancel Button
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('cancelPreRegister')
        .addEventListener(
            'click',
            function() {

                closePreRegisterModal();

            }
        );


    /*
    |--------------------------------------------------------------------------
    | Close When Clicking Outside Modal
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('preRegisterModal')
        .addEventListener(
            'click',
            function(event) {

                if (
                    event.target ===
                    document.getElementById('preRegisterModal')
                ) {

                    closePreRegisterModal();

                }

            }
        );


    /*
    |--------------------------------------------------------------------------
    | Escape Key
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function(event) {

            if (
                event.key === 'Escape' &&
                !document
                .getElementById('preRegisterModal')
                .classList
                .contains('hidden')
            ) {

                closePreRegisterModal();

            }

        }
    );
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/events/partials/pre-register-modal.blade.php ENDPATH**/ ?>