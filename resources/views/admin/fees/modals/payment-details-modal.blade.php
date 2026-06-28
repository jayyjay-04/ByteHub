<div id="paymentModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-xl max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="flex items-center justify-between border-b px-5 py-4">

            <div>

                <h2 class="text-lg font-bold text-gray-800">

                    Payment Review

                </h2>

                <p class="text-xs text-gray-500 mt-1">

                    Review submitted membership payment.

                </p>

            </div>

            <button onclick="closePaymentModal()" class="text-red-500 text-3xl leading-none">

                ×

            </button>

        </div>


        <!-- BODY -->

        <div class="p-5">

            <!-- PAYMENT DETAILS -->

            <div class="grid grid-cols-2 gap-4 text-sm">

                <div>

                    <p class="text-gray-500 text-xs mb-1">

                        Member

                    </p>

                    <p id="modalName" class="font-medium text-gray-800">

                    </p>

                </div>


                <div>

                    <p class="text-gray-500 text-xs mb-1">

                        Amount

                    </p>

                    <p id="modalAmount" class="font-medium text-gray-800">

                    </p>

                </div>


                <div>

                    <p class="text-gray-500 text-xs mb-1">

                        Payment Date

                    </p>

                    <p id="modalDate" class="font-medium text-gray-800">

                    </p>

                </div>


                <div>

                    <p class="text-gray-500 text-xs mb-1">

                        Status

                    </p>

                    <p id="modalStatus" class="font-medium text-gray-800">

                    </p>

                </div>

            </div>


            <!-- PROOF -->

            <div class="mt-6">

                <p class="text-xs text-gray-500 mb-2">

                    Proof of Payment

                </p>

                <img id="modalProof" src="" onclick="openImagePreview()"
                    class="w-44 border rounded-lg cursor-pointer hover:opacity-90 transition">

                <p class="text-[11px] text-gray-400 mt-2">

                    Click image to enlarge

                </p>

            </div>


            <!-- ACTION BUTTONS -->

            <div class="flex gap-3 mt-8">

                <form id="approveForm" method="POST">

                    @csrf

                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm">

                        Approve

                    </button>

                </form>


                <form id="rejectForm" method="POST">

                    @csrf

                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm">

                        Reject

                    </button>

                </form>


                <button type="button" onclick="closePaymentModal()"
                    class="px-4 py-2 border rounded-lg text-sm ml-auto">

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
        amount,
        status,
        date,
        image

    ) {

        document
            .getElementById('modalName')
            .textContent = name;


        document
            .getElementById('modalAmount')
            .textContent =
            '₱' + parseFloat(amount).toFixed(2);


        document
            .getElementById('modalStatus')
            .textContent = status;


        document
            .getElementById('modalDate')
            .textContent = date;


        document
            .getElementById('modalProof')
            .src = image;


        document
            .getElementById('approveForm')
            .action =
            '/admin/fees/' + id + '/approve';


        document
            .getElementById('rejectForm')
            .action =
            '/admin/fees/' + id + '/reject';


        document
            .getElementById('paymentModal')
            .classList.remove('hidden');

    }


    function closePaymentModal() {

        document
            .getElementById('paymentModal')
            .classList.add('hidden');

    }
</script>
