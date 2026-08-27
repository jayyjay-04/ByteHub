<!-- EXPENSE DETAILS MODAL -->

<div id="expenseDetailsModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-[60] p-3">

    <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl scale-90">

        <!-- HEADER -->

        <div class="px-7 pt-6">

            <h2 class="text-2xl font-semibold text-gray-800">

                Expense Details

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                View expense details and receipt.

            </p>

            <div class="border-b border-gray-300 mt-4"></div>

        </div>


        <!-- CONTENT -->

        <div class="p-7">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">


                <!-- EXPENSE INFORMATION -->

                <div class="border border-gray-500 rounded-md overflow-hidden">

                    <!-- BLUE HEADER -->

                    <div class="bg-[#5c7180] border-b border-gray-400 px-4 py-3">

                        <span class="text-sm font-semibold text-white">

                            Expense Information

                        </span>

                    </div>


                    <!-- TITLE -->

                    <div class="grid grid-cols-2 border-b">

                        <div class="px-3 py-2 text-sm text-gray-500">

                            Expense Title

                        </div>

                        <div id="expenseDetailsTitle" class="px-3 py-2 text-sm font-semibold text-right">

                        </div>

                    </div>


                    <!-- DESCRIPTION -->

                    <div class="grid grid-cols-2 border-b">

                        <div class="px-3 py-2 text-sm text-gray-500">

                            Description

                        </div>

                        <div id="expenseDetailsDescription" class="px-3 py-2 text-sm font-semibold text-right">

                        </div>

                    </div>


                    <!-- CATEGORY -->

                    <div class="grid grid-cols-2 border-b">

                        <div class="px-3 py-2 text-sm text-gray-500">

                            Category

                        </div>

                        <div id="expenseDetailsCategory" class="px-3 py-2 text-sm font-semibold text-right">

                        </div>

                    </div>


                    <!-- AMOUNT -->

                    <div class="grid grid-cols-2 border-b">

                        <div class="px-3 py-2 text-sm text-gray-500">

                            Amount

                        </div>

                        <div id="expenseDetailsAmount" class="px-3 py-2 text-sm font-semibold text-right">

                        </div>

                    </div>


                    <!-- STATUS -->

                    <div class="grid grid-cols-2 border-b">

                        <div class="px-3 py-2 text-sm text-gray-500">

                            Status

                        </div>

                        <div id="expenseDetailsStatus" class="px-3 py-2 text-sm font-semibold text-right">

                        </div>

                    </div>


                    <!-- RECORDED BY -->

                    <div class="grid grid-cols-2 border-b">

                        <div class="px-3 py-2 text-sm text-gray-500">

                            Recorded By

                        </div>

                        <div id="expenseDetailsRecordedBy" class="px-3 py-2 text-sm font-semibold text-right">

                        </div>

                    </div>


                    <!-- REFERENCE -->

                    <div class="grid grid-cols-2 border-b">

                        <div class="px-3 py-2 text-sm text-gray-500">

                            Reference Number

                        </div>

                        <div id="expenseDetailsReference" class="px-3 py-2 text-sm font-semibold text-right">

                        </div>

                    </div>


                    <!-- DATE -->

                    <div class="grid grid-cols-2">

                        <div class="px-3 py-2 text-sm text-gray-500">

                            Expense Date

                        </div>

                        <div id="expenseDetailsDate" class="px-3 py-2 text-sm font-semibold text-right">

                        </div>

                    </div>

                </div>


                <!-- EXPENSE RECEIPT -->

                <div class="border border-gray-500 rounded-md overflow-hidden">

                    <!-- BLUE HEADER -->

                    <div class="bg-[#5c7180] border-b border-gray-400 px-4 py-3">

                        <span class="text-sm font-semibold text-white">

                            Expense Receipt

                        </span>

                    </div>


                    <!-- RECEIPT AREA -->

                    <div class="p-4">

                        <div
                            class="flex items-center justify-center
                            h-[270px]
                            rounded border border-gray-200
                            bg-gray-100 overflow-hidden">

                            <img id="expenseReceiptImage" src="" alt="Expense Receipt"
                                class="hidden max-h-full max-w-full object-contain">

                            <p id="noExpenseReceipt" class="text-sm text-gray-400">

                                No receipt uploaded.

                            </p>

                        </div>


                        <!-- VIEW RECEIPT -->

                        <button type="button" id="viewExpenseReceiptButton" onclick="viewFullExpenseReceipt()"
                            class="hidden mt-3 w-full rounded-lg
                            bg-[#133A50]
                            py-2 text-sm text-white
                            hover:bg-[#0d2b3c]">

                            Click the image to enlarge

                        </button>

                    </div>

                </div>

            </div>

        </div>


        <!-- FOOTER -->

        <div class="px-7 pb-6 flex items-center justify-between">


            <!-- APPROVE / REJECT -->

            <div class="flex gap-2">

                <button type="button" id="approveExpenseButton" onclick="approveCurrentExpense()"
                    class="px-6 py-2 rounded-lg
                    bg-[#3f8067]
                    text-white text-sm
                    hover:bg-[#326b54]">

                    Approve

                </button>


                <button type="button" id="rejectExpenseButton" onclick="rejectCurrentExpense()"
                    class="px-6 py-2 rounded-lg
                    bg-[#a34f4f]
                    text-white text-sm
                    hover:bg-[#893f3f]">

                    Reject

                </button>

            </div>


            <!-- CLOSE -->

            <button type="button" onclick="closeExpenseDetailsModal()"
                class="px-8 py-2 border rounded-md
                hover:bg-gray-100">

                Close

            </button>

        </div>

    </div>

</div>


<!-- FULL RECEIPT MODAL -->

<div id="fullExpenseReceiptModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-[70] p-5">

    <div class="relative max-h-full max-w-4xl">

        <button type="button" onclick="closeFullExpenseReceipt()"
            class="absolute -right-3 -top-3 z-10
            flex h-8 w-8
            items-center justify-center
            rounded-full bg-white
            text-lg text-gray-700 shadow">

            ×

        </button>


        <img id="fullExpenseReceiptImage" src="" alt="Full Expense Receipt"
            class="max-h-[85vh] max-w-full
            rounded-lg bg-white object-contain">

    </div>

</div>


<!-- APPROVE FORM -->

<form id="approveExpenseForm" method="POST" class="hidden">

    @csrf

</form>


<!-- REJECT FORM -->

<form id="rejectExpenseForm" method="POST" class="hidden">

    @csrf

</form>


<script>
    /*
    |--------------------------------------------------------------------------
    | CURRENT EXPENSE
    |--------------------------------------------------------------------------
    */

    let currentExpenseId = null;

    let currentExpenseReceipt = null;


    /*
    |--------------------------------------------------------------------------
    | OPEN EXPENSE MODAL
    |--------------------------------------------------------------------------
    */

    function openExpenseDetailsModal(
        id,
        title,
        description,
        category,
        amount,
        status,
        expenseDate,
        recordedBy,
        attachment
    ) {

        currentExpenseId = id;

        currentExpenseReceipt = attachment || null;


        /*
        |--------------------------------------------------------------------------
        | TITLE
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsTitle'
            ).textContent =
            title || '-';


        /*
        |--------------------------------------------------------------------------
        | DESCRIPTION
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsDescription'
            ).textContent =
            description || '-';


        /*
        |--------------------------------------------------------------------------
        | CATEGORY
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsCategory'
            ).textContent =
            category || '-';


        /*
        |--------------------------------------------------------------------------
        | AMOUNT
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsAmount'
            ).textContent =
            '₱' +
            Number(amount || 0).toLocaleString(
                'en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }
            );


        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

        const statusElement =
            document.getElementById(
                'expenseDetailsStatus'
            );


        statusElement.textContent =
            status ?
            status.charAt(0).toUpperCase() +
            status.slice(1) :
            '-';


        statusElement.className =
            'px-3 py-2 text-sm font-semibold text-right';


        if (status === 'approved') {

            statusElement.classList.add(
                'text-green-700'
            );

        } else if (status === 'pending') {

            statusElement.classList.add(
                'text-yellow-700'
            );

        } else {

            statusElement.classList.add(
                'text-red-700'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | RECORDED BY
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsRecordedBy'
            ).textContent =
            recordedBy?.trim() || '-';


        /*
        |--------------------------------------------------------------------------
        | REFERENCE
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsReference'
            ).textContent =
            '#' + id;


        /*
        |--------------------------------------------------------------------------
        | EXPENSE DATE
        |--------------------------------------------------------------------------
        */

        if (expenseDate) {

            const date =
                new Date(expenseDate);


            document.getElementById(
                    'expenseDetailsDate'
                ).textContent =
                date.toLocaleDateString(
                    'en-US', {
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric'
                    }
                );

        } else {

            document.getElementById(
                    'expenseDetailsDate'
                ).textContent =
                '-';

        }


        /*
        |--------------------------------------------------------------------------
        | RECEIPT
        |--------------------------------------------------------------------------
        */

        const receiptImage =
            document.getElementById(
                'expenseReceiptImage'
            );


        const noReceipt =
            document.getElementById(
                'noExpenseReceipt'
            );


        const viewReceiptButton =
            document.getElementById(
                'viewExpenseReceiptButton'
            );


        if (currentExpenseReceipt) {

            receiptImage.src =
                currentExpenseReceipt;


            receiptImage.classList.remove(
                'hidden'
            );


            noReceipt.classList.add(
                'hidden'
            );


            viewReceiptButton.classList.remove(
                'hidden'
            );

        } else {

            receiptImage.src =
                '';


            receiptImage.classList.add(
                'hidden'
            );


            noReceipt.textContent =
                'No receipt uploaded.';


            noReceipt.classList.remove(
                'hidden'
            );


            viewReceiptButton.classList.add(
                'hidden'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | APPROVE / REJECT BUTTONS
        |--------------------------------------------------------------------------
        */

        const approveButton =
            document.getElementById(
                'approveExpenseButton'
            );


        const rejectButton =
            document.getElementById(
                'rejectExpenseButton'
            );


        if (status === 'approved') {

            approveButton.classList.add(
                'hidden'
            );

            rejectButton.classList.remove(
                'hidden'
            );

        } else if (status === 'rejected') {

            approveButton.classList.remove(
                'hidden'
            );

            rejectButton.classList.add(
                'hidden'
            );

        } else {

            approveButton.classList.remove(
                'hidden'
            );

            rejectButton.classList.remove(
                'hidden'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | SHOW MODAL
        |--------------------------------------------------------------------------
        */

        const modal =
            document.getElementById(
                'expenseDetailsModal'
            );


        modal.classList.remove(
            'hidden'
        );


        modal.classList.add(
            'flex'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE EXPENSE MODAL
    |--------------------------------------------------------------------------
    */

    function closeExpenseDetailsModal() {

        const modal =
            document.getElementById(
                'expenseDetailsModal'
            );


        modal.classList.remove(
            'flex'
        );


        modal.classList.add(
            'hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | VIEW FULL RECEIPT
    |--------------------------------------------------------------------------
    */

    function viewFullExpenseReceipt() {

        if (!currentExpenseReceipt) {

            return;

        }


        document.getElementById(
                'fullExpenseReceiptImage'
            ).src =
            currentExpenseReceipt;


        const modal =
            document.getElementById(
                'fullExpenseReceiptModal'
            );


        modal.classList.remove(
            'hidden'
        );


        modal.classList.add(
            'flex'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE FULL RECEIPT
    |--------------------------------------------------------------------------
    */

    function closeFullExpenseReceipt() {

        const modal =
            document.getElementById(
                'fullExpenseReceiptModal'
            );


        modal.classList.remove(
            'flex'
        );


        modal.classList.add(
            'hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | APPROVE EXPENSE
    |--------------------------------------------------------------------------
    */

    function approveCurrentExpense() {

        if (!currentExpenseId) {

            return;

        }


        if (!confirm('Approve this expense?')) {

            return;

        }


        const form =
            document.getElementById(
                'approveExpenseForm'
            );


        form.action =
            "{{ url('/admin/expenses') }}/" +
            currentExpenseId +
            "/approve";


        form.submit();

    }


    /*
    |--------------------------------------------------------------------------
    | REJECT EXPENSE
    |--------------------------------------------------------------------------
    */

    function rejectCurrentExpense() {

        if (!currentExpenseId) {

            return;

        }


        if (!confirm('Reject this expense?')) {

            return;

        }


        const form =
            document.getElementById(
                'rejectExpenseForm'
            );


        form.action =
            "{{ url('/admin/expenses') }}/" +
            currentExpenseId +
            "/reject";


        form.submit();

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE BY CLICKING OUTSIDE
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'click',
        function(event) {

            const modal =
                document.getElementById(
                    'expenseDetailsModal'
                );


            if (event.target === modal) {

                closeExpenseDetailsModal();

            }


            const receiptModal =
                document.getElementById(
                    'fullExpenseReceiptModal'
                );


            if (event.target === receiptModal) {

                closeFullExpenseReceipt();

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

            if (event.key !== 'Escape') {

                return;

            }


            const receiptModal =
                document.getElementById(
                    'fullExpenseReceiptModal'
                );


            if (
                !receiptModal.classList.contains(
                    'hidden'
                )
            ) {

                closeFullExpenseReceipt();

                return;

            }


            closeExpenseDetailsModal();

        }
    );
</script>
