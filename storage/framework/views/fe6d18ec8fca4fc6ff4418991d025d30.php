<?php
    use Illuminate\Support\Facades\Storage;
?>

<div id="paymentModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="px-5 py-4 border-b flex justify-between items-start">

            <div>

                <h2 class="text-xl font-bold text-gray-800">

                    Members Fee Details

                </h2>

                <p class="text-xs text-gray-500 mt-1">

                    View member fee details and payment submission.

                </p>

            </div>

        </div>


        <!-- BODY -->

        <div class="p-5">

            <div class="grid grid-cols-2 gap-8">

                <!-- LEFT SIDE -->

                <div class="space-y-3 text-sm">

                    <div class="grid grid-cols-[160px_1fr] gap-3">
                        <span class="text-gray-500">Member</span>
                        <span id="modalName" class="font-semibold text-gray-800"></span>
                    </div>

                    <div class="grid grid-cols-[160px_1fr] gap-3">
                        <span class="text-gray-500">Payment Type</span>
                        <span id="modalFeeType" class="font-semibold text-gray-800"></span>
                    </div>

                    <div class="grid grid-cols-[160px_1fr] gap-3">
                        <span class="text-gray-500">Payment Title</span>
                        <span id="modalPaymentTitle" class="font-semibold text-gray-800"></span>
                    </div>

                    <div class="grid grid-cols-[160px_1fr] gap-3">
                        <span class="text-gray-500">Amount Paid</span>
                        <span id="modalAmount" class="font-semibold text-gray-800"></span>
                    </div>

                    <div class="grid grid-cols-[160px_1fr] gap-3">
                        <span class="text-gray-500">Payment Method</span>
                        <span id="modalMethod" class="font-semibold text-gray-800"></span>
                    </div>

                    <div class="grid grid-cols-[160px_1fr] gap-3">
                        <span class="text-gray-500">Reference Number</span>
                        <span id="modalReference" class="font-semibold text-gray-800"></span>
                    </div>

                    <div class="grid grid-cols-[160px_1fr] gap-3">
                        <span class="text-gray-500">Submitted On</span>
                        <span id="modalDate" class="font-semibold text-gray-800"></span>
                    </div>

                    <div class="grid grid-cols-[160px_1fr] gap-3">
                        <span class="text-gray-500">Reviewed On</span>
                        <span id="modalReviewedOn" class="font-semibold text-gray-800"></span>
                    </div>

                    <div class="grid grid-cols-[160px_1fr] gap-3">
                        <span class="text-gray-500">Reviewed By</span>
                        <span id="modalReviewedBy" class="font-semibold text-gray-800"></span>
                    </div>

                </div>


                <!-- RIGHT SIDE -->

                <div id="proofSection">

                    <p class="text-gray-500 text-sm mb-3">

                        Proof of Payment

                    </p>

                    <img id="modalProof" src="" onclick="openImagePreview()"
                        class="w-[180px] h-[180px] object-cover border cursor-pointer hover:opacity-90">

                    <p id="proofText" class="text-gray-400 text-xs mt-2">

                        Click image to enlarge

                    </p>

                </div>

            </div>


            <!-- ACTION BUTTONS -->

            <div class="flex gap-3 mt-8">

                <form id="approveForm" method="POST">

                    <?php echo csrf_field(); ?>

                    <button type="submit" class="w-28 py-2 bg-green-700 text-white rounded-lg text-sm">

                        Approve

                    </button>

                </form>


                <form id="rejectForm" method="POST">

                    <?php echo csrf_field(); ?>

                    <button type="submit" class="w-28 py-2 bg-red-600 text-white rounded-lg text-sm">

                        Reject

                    </button>

                </form>


                <button onclick="closePaymentModal()" class="ml-auto px-5 py-2 border rounded-lg text-sm">

                    Close

                </button>

            </div>

        </div>

    </div>

</div>


<script>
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
        image
    ) {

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
            referenceNumber || '-';

        document.getElementById('modalDate').textContent =
            dateSubmitted || '-';

        document.getElementById('modalReviewedOn').textContent =
            reviewedOn || '--';

        document.getElementById('modalReviewedBy').textContent =
            reviewedBy || '--';


        const proofSection =
            document.getElementById('proofSection');

        const proofImage =
            document.getElementById('modalProof');

        const proofText =
            document.getElementById('proofText');


        if (
            paymentMethod === 'cash' ||
            !image
        ) {

            proofSection.style.display =
                'none';

        } else {

            proofSection.style.display =
                'block';

            proofImage.src =
                image;

            proofImage.onerror =
                function() {

                    this.style.display =
                        'none';

                    if (proofText) {

                        proofText.textContent =
                            'Proof of payment could not be loaded.';

                    }

                };

            proofImage.onload =
                function() {

                    this.style.display =
                        'block';

                    if (proofText) {

                        proofText.textContent =
                            'Click image to enlarge';

                    }

                };

        }


        document.getElementById('approveForm').action =
            '/admin/fees/' + id + '/approve';

        document.getElementById('rejectForm').action =
            '/admin/fees/' + id + '/reject';


        document.getElementById('paymentModal')
            .classList.remove('hidden');

    }


    function closePaymentModal() {

        document.getElementById('paymentModal')
            .classList.add('hidden');

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/payment-details-modal.blade.php ENDPATH**/ ?>