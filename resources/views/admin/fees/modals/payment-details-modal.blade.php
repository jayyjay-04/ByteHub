    @php
        use Illuminate\Support\Facades\Storage;
    @endphp

    <div id="paymentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-2 sm:p-3">

        <div class="w-full max-w-3xl overflow-hidden rounded-xl bg-white shadow-2xl">

            <!-- HEADER -->

            <div class="px-4 pt-3 sm:px-5 sm:pt-4">

                <div class="flex items-start justify-between">

                    <div>

                        <h2 class="text-lg font-bold text-gray-800">

                            Members Fee Details

                        </h2>

                        <p class="mt-0.5 text-xs text-gray-500">

                            View member fee details and proof of payment.

                        </p>

                    </div>

                    <button type="button" onclick="closePaymentModal()"
                        class="text-2xl leading-none text-gray-400 transition hover:text-red-500">

                        ×

                    </button>

                </div>

                <div class="mt-2 border-b border-gray-400"></div>

            </div>


            <!-- BODY -->

            <div class="px-4 py-3 sm:px-5 sm:py-3">

                <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">


                    <!-- LEFT PAYMENT INFORMATION -->

                    <div class="overflow-hidden rounded-lg border border-gray-800">

                        <!-- PANEL HEADER -->

                        <div class="bg-[#58728a] px-3 py-2">

                            <h3 class="text-sm font-bold text-white">

                                Payment Information

                            </h3>

                        </div>


                        <!-- DETAILS -->

                        <div class="divide-y divide-gray-400">


                            <div class="grid grid-cols-[42%_58%] px-3 py-1">

                                <span class="text-xs text-gray-500">

                                    Member

                                </span>

                                <span id="modalName" class="text-xs font-bold text-gray-800">

                                </span>

                            </div>


                            <div class="grid grid-cols-[42%_58%] px-3 py-1">

                                <span class="text-xs text-gray-500">

                                    Payment Type

                                </span>

                                <span id="modalFeeType" class="text-xs font-bold text-gray-800">

                                </span>

                            </div>


                            <div class="grid grid-cols-[42%_58%] px-3 py-1">

                                <span class="text-xs text-gray-500">

                                    Payment Title

                                </span>

                                <span id="modalPaymentTitle" class="text-xs font-bold text-gray-800">

                                </span>

                            </div>


                            <div class="grid grid-cols-[42%_58%] px-3 py-1">

                                <span class="text-xs text-gray-500">

                                    Amount Paid

                                </span>

                                <span id="modalAmount" class="text-xs font-bold text-gray-800">

                                </span>

                            </div>


                            <div class="grid grid-cols-[42%_58%] px-3 py-1">

                                <span class="text-xs text-gray-500">

                                    Payment Method

                                </span>

                                <span id="modalMethod" class="text-xs font-bold text-gray-800">

                                </span>

                            </div>


                            <div class="grid grid-cols-[42%_58%] px-3 py-1">

                                <span class="text-xs text-gray-500">

                                    Reference Number

                                </span>

                                <span id="modalReference" class="text-xs font-bold text-gray-800">

                                </span>

                            </div>


                            <div class="grid grid-cols-[42%_58%] px-3 py-1">

                                <span class="text-xs text-gray-500">

                                    Submitted On

                                </span>

                                <span id="modalDate" class="text-xs font-bold text-gray-800">

                                </span>

                            </div>


                            <div class="grid grid-cols-[42%_58%] px-3 py-1">

                                <span class="text-xs text-gray-500">

                                    Reviewed On

                                </span>

                                <span id="modalReviewedOn" class="text-xs font-bold text-gray-800">

                                </span>

                            </div>


                            <div class="grid grid-cols-[42%_58%] px-3 py-1">

                                <span class="text-xs text-gray-500">

                                    Reviewed By

                                </span>

                                <div>

                                    <span id="modalReviewedBy" class="block text-xs font-bold text-gray-800">

                                    </span>

                                    <span id="modalReviewerRole" class="block text-[10px] text-gray-500">

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- RIGHT PROOF OF PAYMENT -->

                    <div id="proofSection" class="overflow-hidden rounded-lg border border-gray-300">

                        <!-- PANEL HEADER -->

                        <div class="bg-[#58728a] px-3 py-2">

                            <h3 class="text-sm font-bold text-white">

                                Proof of Payment

                            </h3>

                        </div>


                        <!-- IMAGE AREA -->

                        <div class="flex flex-wrap min-h-[180px] items-center justify-center gap-3 bg-gray-50 p-3">

                            <div class="flex flex-col items-center">

                                <p class="mb-1 text-[10px] font-semibold text-gray-500">

                                    Proof of Payment

                                </p>

                                <div
                                    class="relative flex h-[150px] w-full max-w-[200px] items-center justify-center overflow-hidden rounded-lg border border-gray-300 bg-white shadow-md">

                                    <img id="modalProof" src="" onclick="openImagePreview()"
                                        class="hidden h-full w-full cursor-pointer object-contain transition hover:opacity-90">


                                    <!-- NO IMAGE -->

                                    <div id="noProofMessage" class="text-center">

                                        <p class="text-xs font-medium text-gray-500">

                                            No proof of payment available

                                        </p>

                                    </div>


                                    <!-- CLICK TO ENLARGE -->

                                    <div id="proofOverlay"
                                        class="absolute inset-x-0 bottom-0 hidden bg-[#16384e] px-2 py-2 text-center">

                                        <p class="text-[10px] font-medium text-white">

                                            Click the image to enlarge

                                        </p>

                                    </div>

                                </div>

                            </div>


                            <div class="flex flex-col items-center">

                                <p class="mb-1 text-[10px] font-semibold text-gray-500">

                                    Certificate of Registration (COR)

                                </p>

                                <div
                                    class="relative flex h-[150px] w-full max-w-[200px] items-center justify-center overflow-hidden rounded-lg border border-gray-300 bg-white shadow-md">

                                    <div id="corImageContainer"
                                        class="hidden h-full w-full items-center justify-center">

                                        <img id="modalCorImage" src="" onclick="openImagePreview(this.src)"
                                            class="h-full w-full cursor-pointer object-contain transition hover:opacity-90"
                                            alt="Certificate of Registration">

                                    </div>

                                    <a id="modalCorPdf" href="#" target="_blank" rel="noopener noreferrer"
                                        class="hidden flex-col items-center justify-center gap-2 text-center">

                                        <div class="text-4xl">
                                            📄
                                        </div>

                                        <span class="text-xs font-semibold text-[#16384e]">
                                            View COR PDF
                                        </span>

                                        <span class="text-[10px] text-gray-500">
                                            Click to open the document
                                        </span>

                                    </a>

                                    <!-- NO IMAGE -->

                                    <div id="noCorMessage" class="text-center">

                                        <p class="text-xs font-medium text-gray-500">

                                            No COR available

                                        </p>

                                    </div>


                                    <!-- CLICK TO ENLARGE -->

                                    <div id="corOverlay"
                                        class="absolute inset-x-0 bottom-0 hidden bg-[#16384e] px-2 py-2 text-center">

                                        <p class="text-[10px] font-medium text-white">

                                            Click the image to enlarge

                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- ACTIONS -->

                <div class="mt-4 flex flex-wrap items-center gap-2">


                    <form id="approveForm" method="POST">

                        @csrf

                        <button id="approveButton" type="submit"
                            class="min-w-20 rounded-md bg-[#356b59] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#2b594a]">

                            Approve

                        </button>

                    </form>


                    <form id="rejectForm" method="POST">

                        @csrf
                        <button id="rejectButton" type="button" onclick="openRejectReasonModal()"
                            class="min-w-20 rounded-md bg-[#914944] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#793d39]">

                            Reject

                        </button>

                    </form>


                    <button type="button" onclick="closePaymentModal()"
                        class="ml-auto min-w-16 rounded-md border border-gray-500 bg-white px-4 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100">

                        Close

                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- REJECTION REASON MODAL -->

    <div id="rejectReasonModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 p-3">

        <div class="w-full max-w-md rounded-xl bg-white shadow-2xl">

            <!-- HEADER -->

            <div class="px-5 pt-4">

                <div class="flex items-start justify-between">

                    <div>

                        <h2 class="text-lg font-bold text-gray-800">

                            Reject Payment

                        </h2>

                        <p class="mt-0.5 text-xs text-gray-500">

                            Please provide a reason for rejecting this payment.

                        </p>

                    </div>

                    <button type="button" onclick="closeRejectReasonModal()"
                        class="text-2xl leading-none text-gray-400 transition hover:text-red-500">

                        ×

                    </button>

                </div>

                <div class="mt-3 border-b border-gray-300"></div>

            </div>


            <!-- FORM -->

            <div class="px-5 py-4">

                <label for="rejectionReason" class="mb-1 block text-xs font-semibold text-gray-700">

                    Rejection Reason

                </label>

                <textarea id="rejectionReason" rows="4" maxlength="1000"
                    placeholder="Enter the reason for rejecting this payment..."
                    class="w-full resize-none rounded-md border border-gray-300 px-3 py-2 text-xs text-gray-700 outline-none transition focus:border-[#123f5e] focus:ring-1 focus:ring-[#123f5e]"></textarea>

                <div class="mt-1 flex justify-between">

                    <p id="rejectionReasonError" class="hidden text-[11px] text-red-600">

                        A rejection reason is required.

                    </p>

                    <p class="ml-auto text-[10px] text-gray-400">

                        Maximum 1000 characters

                    </p>

                </div>


                <!-- ACTIONS -->

                <div class="mt-4 flex justify-end gap-2">

                    <button type="button" onclick="closeRejectReasonModal()"
                        class="rounded-md border border-gray-400 bg-white px-4 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100">

                        Cancel

                    </button>

                    <button type="button" onclick="submitRejection()"
                        class="rounded-md bg-[#914944] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#793d39]">

                        Confirm Rejection

                    </button>

                </div>

            </div>

        </div>

    </div>

    <script>
        let approveSubmitting = false;
        let rejectSubmitting = false;

        function openPaymentModal(
            id,
            name,
            feeType,
            paymentTitle,
            amount,
            paymentMethod,
            referenceNumber,
            dateSubmitted,
            reviewedOn,
            reviewedBy,
            image,
            corImage,
            paymentStatus
        ) {

            /*
            |--------------------------------------------------------------------------
            | RESET SUBMISSION STATE
            |--------------------------------------------------------------------------
            */

            approveSubmitting = false;
            rejectSubmitting = false;


            /*
            |--------------------------------------------------------------------------
            | RESET APPROVE BUTTON
            |--------------------------------------------------------------------------
            */

            const approveButton =
                document.getElementById('approveButton');

            if (approveButton) {

                approveButton.disabled = false;

                approveButton.classList.remove(
                    'cursor-not-allowed',
                    'opacity-60'
                );

                approveButton.classList.add(
                    'hover:bg-[#2b594a]'
                );

                approveButton.textContent =
                    'Approve';
            }


            /*
            |--------------------------------------------------------------------------
            | RESET PAYMENT INFORMATION
            |--------------------------------------------------------------------------
            */

            document.getElementById('modalName').textContent =
                name || '-';

            document.getElementById('modalFeeType').textContent =
                feeType || '-';

            document.getElementById('modalPaymentTitle').textContent =
                paymentTitle || '-';

            document.getElementById('modalAmount').textContent =
                '₱' + parseFloat(amount || 0).toFixed(2);

            document.getElementById('modalMethod').textContent =
                paymentMethod || '-';

            document.getElementById('modalReference').textContent =
                referenceNumber || '--';

            document.getElementById('modalDate').textContent =
                dateSubmitted || '-';

            document.getElementById('modalReviewedOn').textContent =
                reviewedOn || '--';

            document.getElementById('modalReviewedBy').textContent =
                reviewedBy || '--';


            /*
            |--------------------------------------------------------------------------
            | PROOF OF PAYMENT
            |--------------------------------------------------------------------------
            */

            const proofImage =
                document.getElementById('modalProof');

            const noProofMessage =
                document.getElementById('noProofMessage');

            const proofOverlay =
                document.getElementById('proofOverlay');


            if (
                paymentMethod === 'cash' ||
                !image
            ) {

                proofImage.src = '';

                proofImage.classList.add(
                    'hidden'
                );

                noProofMessage.classList.remove(
                    'hidden'
                );

                proofOverlay.classList.add(
                    'hidden'
                );

            } else {

                proofImage.src =
                    image;

                proofImage.classList.remove(
                    'hidden'
                );

                noProofMessage.classList.add(
                    'hidden'
                );

                proofOverlay.classList.remove(
                    'hidden'
                );


                proofImage.onerror =
                    function() {

                        this.classList.add(
                            'hidden'
                        );

                        noProofMessage.classList.remove(
                            'hidden'
                        );

                        proofOverlay.classList.add(
                            'hidden'
                        );

                    };
            }


            /*
            |--------------------------------------------------------------------------
            | COR
            |--------------------------------------------------------------------------
            */

            const corImageEl =
                document.getElementById('modalCorImage');

            const corImageContainer =
                document.getElementById('corImageContainer');

            const corPdfEl =
                document.getElementById('modalCorPdf');

            const noCorMessage =
                document.getElementById('noCorMessage');

            const corOverlay =
                document.getElementById('corOverlay');


            /*
            |--------------------------------------------------------------------------
            | RESET COR DISPLAY
            |--------------------------------------------------------------------------
            */

            corImageEl.src = '';

            corImageContainer.classList.add(
                'hidden'
            );

            corImageContainer.classList.remove(
                'flex'
            );

            corPdfEl.href = '#';

            corPdfEl.classList.add(
                'hidden'
            );

            corPdfEl.classList.remove(
                'flex'
            );

            noCorMessage.classList.add(
                'hidden'
            );

            corOverlay.classList.add(
                'hidden'
            );


            /*
            |--------------------------------------------------------------------------
            | DISPLAY COR
            |--------------------------------------------------------------------------
            */

            if (!corImage) {

                noCorMessage.classList.remove(
                    'hidden'
                );

            } else {

                const cleanCorUrl =
                    corImage
                    .split('?')[0]
                    .toLowerCase();

                const isPdf =
                    cleanCorUrl.endsWith('.pdf');


                if (isPdf) {

                    /*
                    |--------------------------------------------------------------------------
                    | PDF COR
                    |--------------------------------------------------------------------------
                    */

                    corPdfEl.href =
                        corImage;

                    corPdfEl.classList.remove(
                        'hidden'
                    );

                    corPdfEl.classList.add(
                        'flex'
                    );

                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | IMAGE COR
                    |--------------------------------------------------------------------------
                    */

                    corImageEl.src =
                        corImage;

                    corImageContainer.classList.remove(
                        'hidden'
                    );

                    corImageContainer.classList.add(
                        'flex'
                    );

                    corOverlay.classList.remove(
                        'hidden'
                    );


                    corImageEl.onerror =
                        function() {

                            corImageContainer.classList.add(
                                'hidden'
                            );

                            corImageContainer.classList.remove(
                                'flex'
                            );

                            corOverlay.classList.add(
                                'hidden'
                            );

                            noCorMessage.classList.remove(
                                'hidden'
                            );

                        };
                }
            }


            /*
            |--------------------------------------------------------------------------
            | SET FORM ACTIONS
            |--------------------------------------------------------------------------
            */

            document.getElementById('approveForm').action =
                '/admin/fees/' + id + '/approve';

            document.getElementById('rejectForm').action =
                '/admin/fees/' + id + '/reject';


            /*
            |--------------------------------------------------------------------------
            | PAYMENT MODAL
            |--------------------------------------------------------------------------
            */

            const modal =
                document.getElementById('paymentModal');

            modal.classList.remove(
                'hidden'
            );

            modal.classList.add(
                'flex'
            );

            document.body.classList.add(
                'overflow-hidden'
            );


            /*
            |--------------------------------------------------------------------------
            | REJECT BUTTON STATUS
            |--------------------------------------------------------------------------
            */

            const rejectButton =
                document.getElementById('rejectButton');

            if (rejectButton) {

                if (paymentStatus === 'approved') {

                    rejectButton.disabled = true;

                    rejectButton.classList.add(
                        'cursor-not-allowed',
                        'opacity-40'
                    );

                    rejectButton.classList.remove(
                        'hover:bg-[#793d39]'
                    );

                    rejectButton.title =
                        'Approved payments cannot be rejected.';

                } else {

                    rejectButton.disabled = false;

                    rejectButton.classList.remove(
                        'cursor-not-allowed',
                        'opacity-40'
                    );

                    rejectButton.classList.add(
                        'hover:bg-[#793d39]'
                    );

                    rejectButton.removeAttribute(
                        'title'
                    );
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | APPROVE SUBMISSION PROTECTION
        |--------------------------------------------------------------------------
        */

        document.getElementById('approveForm').addEventListener(
            'submit',
            function(event) {

                /*
                |--------------------------------------------------------------------------
                | BLOCK SECOND SUBMISSION
                |--------------------------------------------------------------------------
                */

                if (approveSubmitting) {

                    event.preventDefault();

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | LOCK SUBMISSION
                |--------------------------------------------------------------------------
                */

                approveSubmitting = true;


                const approveButton =
                    document.getElementById('approveButton');


                if (approveButton) {

                    approveButton.disabled = true;

                    approveButton.classList.remove(
                        'hover:bg-[#2b594a]'
                    );

                    approveButton.classList.add(
                        'cursor-not-allowed',
                        'opacity-60'
                    );

                    approveButton.textContent =
                        'Approving...';
                }
            }
        );


        /*
        |--------------------------------------------------------------------------
        | CLOSE PAYMENT MODAL
        |--------------------------------------------------------------------------
        */

        function closePaymentModal() {

            const modal =
                document.getElementById('paymentModal');

            modal.classList.remove(
                'flex'
            );

            modal.classList.add(
                'hidden'
            );

            document.body.classList.remove(
                'overflow-hidden'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CLOSE PAYMENT MODAL WHEN CLICKING OUTSIDE
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'click',
            function(event) {

                const modal =
                    document.getElementById('paymentModal');

                if (
                    modal &&
                    event.target === modal
                ) {

                    closePaymentModal();
                }
            }
        );


        /*
        |--------------------------------------------------------------------------
        | ESCAPE KEY
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'keydown',
            function(event) {

                if (event.key === 'Escape') {

                    const modal =
                        document.getElementById('paymentModal');

                    if (
                        modal &&
                        modal.classList.contains('flex')
                    ) {

                        closePaymentModal();
                    }
                }
            }
        );


        /*
        |--------------------------------------------------------------------------
        | OPEN REJECTION REASON MODAL
        |--------------------------------------------------------------------------
        */

        function openRejectReasonModal() {

            /*
            |--------------------------------------------------------------------------
            | Do not open if rejection is already being submitted
            |--------------------------------------------------------------------------
            */

            if (rejectSubmitting) {

                return;
            }


            const modal =
                document.getElementById('rejectReasonModal');

            const textarea =
                document.getElementById('rejectionReason');

            const error =
                document.getElementById('rejectionReasonError');


            /*
            |--------------------------------------------------------------------------
            | RESET REASON
            |--------------------------------------------------------------------------
            */

            textarea.value = '';

            error.classList.add(
                'hidden'
            );


            /*
            |--------------------------------------------------------------------------
            | RESET CONFIRM REJECTION BUTTON
            |--------------------------------------------------------------------------
            */

            const confirmRejectButton =
                document.querySelector(
                    '#rejectReasonModal button[onclick="submitRejection()"]'
                );

            if (confirmRejectButton) {

                confirmRejectButton.disabled = false;

                confirmRejectButton.classList.remove(
                    'cursor-not-allowed',
                    'opacity-60'
                );

                confirmRejectButton.classList.add(
                    'hover:bg-[#793d39]'
                );

                confirmRejectButton.textContent =
                    'Confirm Rejection';
            }


            /*
            |--------------------------------------------------------------------------
            | OPEN MODAL
            |--------------------------------------------------------------------------
            */

            modal.classList.remove(
                'hidden'
            );

            modal.classList.add(
                'flex'
            );

            textarea.focus();
        }


        /*
        |--------------------------------------------------------------------------
        | CLOSE REJECTION REASON MODAL
        |--------------------------------------------------------------------------
        */

        function closeRejectReasonModal() {

            const modal =
                document.getElementById('rejectReasonModal');

            modal.classList.remove(
                'flex'
            );

            modal.classList.add(
                'hidden'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | SUBMIT REJECTION
        |--------------------------------------------------------------------------
        */

        function submitRejection() {

            /*
            |--------------------------------------------------------------------------
            | BLOCK SECOND SUBMISSION
            |--------------------------------------------------------------------------
            */

            if (rejectSubmitting) {

                return;
            }


            const textarea =
                document.getElementById('rejectionReason');

            const error =
                document.getElementById('rejectionReasonError');

            const reason =
                textarea.value.trim();


            /*
            |--------------------------------------------------------------------------
            | VALIDATE REASON
            |--------------------------------------------------------------------------
            */

            if (!reason) {

                error.classList.remove(
                    'hidden'
                );

                textarea.focus();

                return;
            }

            error.classList.add(
                'hidden'
            );


            /*
            |--------------------------------------------------------------------------
            | LOCK REJECTION SUBMISSION
            |--------------------------------------------------------------------------
            */

            rejectSubmitting = true;


            /*
            |--------------------------------------------------------------------------
            | MAIN REJECT BUTTON
            |--------------------------------------------------------------------------
            */

            const rejectButton =
                document.getElementById('rejectButton');

            if (rejectButton) {

                rejectButton.disabled = true;

                rejectButton.classList.add(
                    'cursor-not-allowed',
                    'opacity-60'
                );

                rejectButton.classList.remove(
                    'hover:bg-[#793d39]'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | CONFIRM REJECTION BUTTON
            |--------------------------------------------------------------------------
            */

            const confirmRejectButton =
                document.querySelector(
                    '#rejectReasonModal button[onclick="submitRejection()"]'
                );

            if (confirmRejectButton) {

                confirmRejectButton.disabled = true;

                confirmRejectButton.classList.add(
                    'cursor-not-allowed',
                    'opacity-60'
                );

                confirmRejectButton.classList.remove(
                    'hover:bg-[#793d39]'
                );

                confirmRejectButton.textContent =
                    'Rejecting...';
            }


            /*
            |--------------------------------------------------------------------------
            | ADD REJECTION REASON TO FORM
            |--------------------------------------------------------------------------
            */

            const rejectForm =
                document.getElementById('rejectForm');

            let reasonInput =
                document.getElementById(
                    'rejectionReasonInput'
                );


            if (!reasonInput) {

                reasonInput =
                    document.createElement('input');

                reasonInput.type =
                    'hidden';

                reasonInput.name =
                    'rejection_reason';

                reasonInput.id =
                    'rejectionReasonInput';

                rejectForm.appendChild(
                    reasonInput
                );
            }


            reasonInput.value =
                reason;


            /*
            |--------------------------------------------------------------------------
            | CLOSE REASON MODAL
            |--------------------------------------------------------------------------
            */

            closeRejectReasonModal();


            /*
            |--------------------------------------------------------------------------
            | SUBMIT FORM
            |--------------------------------------------------------------------------
            */

            rejectForm.submit();
        }
    </script>
