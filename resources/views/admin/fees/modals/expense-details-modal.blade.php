@php
    use Illuminate\Support\Facades\Storage;
@endphp


<!-- EXPENSE DETAILS MODAL -->

<div id="expenseDetailsModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-black/50 p-3">

    <div class="w-full max-w-[760px] rounded-xl bg-white shadow-xl">

        <!-- HEADER -->

        <div class="border-b border-gray-300 px-5 py-3">

            <h2 class="text-[15px] font-semibold text-gray-800">
                Expense Details
            </h2>

            <p class="mt-0.5 text-[10px] text-gray-500">
                View expense details and receipt.
            </p>

        </div>


        <!-- CONTENT -->

        <div class="grid grid-cols-1 gap-3 p-4 md:grid-cols-2">


            <div class="overflow-hidden rounded border border-[#5c7180]">

                <div class="bg-[#456377] px-3 py-2">

                    <h3 class="text-[11px] font-semibold text-white">
                        Expense Details
                    </h3>

                </div>


                <div class="text-[10px]">

                    <!-- TITLE -->

                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">
                            Title
                        </div>

                        <div id="expenseDetailsTitle" class="px-3 py-1.5 font-semibold text-gray-700">
                        </div>

                    </div>


                    <!-- DESCRIPTION -->

                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">
                            Description
                        </div>

                        <div id="expenseDetailsDescription" class="px-3 py-1.5 font-semibold text-gray-700">
                        </div>

                    </div>


                    <!-- CATEGORY -->

                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">
                            Category
                        </div>

                        <div id="expenseDetailsCategory" class="px-3 py-1.5 font-semibold text-gray-700">
                        </div>

                    </div>


                    <!-- AMOUNT -->

                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">
                            Amount
                        </div>

                        <div id="expenseDetailsAmount" class="px-3 py-1.5 font-semibold text-gray-700">
                        </div>

                    </div>


                    <!-- STATUS -->

                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">
                            Status
                        </div>

                        <div id="expenseDetailsStatus" class="px-3 py-1.5 font-semibold">
                        </div>

                    </div>


                    <!-- RECORDED BY -->

                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">
                            Recorded By
                        </div>

                        <div id="expenseDetailsRecordedBy" class="px-3 py-1.5 font-semibold text-gray-700">
                        </div>

                    </div>


                    <!-- REFERENCE -->

                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">
                            Reference Number
                        </div>

                        <div id="expenseDetailsReference" class="px-3 py-1.5 font-semibold text-gray-700">
                        </div>

                    </div>


                    <!-- DATE -->

                    <div class="grid grid-cols-2">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">
                            Expense Date
                        </div>

                        <div id="expenseDetailsDate" class="px-3 py-1.5 font-semibold text-gray-700">
                        </div>

                    </div>

                </div>

            </div>


            <!-- EXPENSE RECEIPT -->

            <div class="overflow-hidden rounded border border-[#5c7180]">

                <div class="bg-[#456377] px-3 py-2">

                    <h3 class="text-[11px] font-semibold text-white">
                        Expense Receipt
                    </h3>

                </div>


                <div class="p-3">

                    <div
                        class="flex h-[250px] items-center justify-center overflow-hidden rounded border border-gray-200 bg-gray-100">

                        <img id="expenseReceiptImage" src="" alt="Expense Receipt"
                            class="hidden h-full w-full object-contain">

                        <p id="noExpenseReceipt" class="text-[11px] text-gray-400">
                            No receipt uploaded.
                        </p>

                    </div>


                    <button type="button" id="viewExpenseReceiptButton" onclick="viewFullExpenseReceipt()"
                        class="mt-2 w-full rounded bg-[#133A50] py-1.5 text-[10px] text-white hover:bg-[#0d2b3c]">
                        View Receipt
                    </button>

                </div>

            </div>

        </div>


        <!-- FOOTER -->

        <div class="flex items-center justify-between border-t px-5 py-3">

            <div class="flex gap-2">

                <button type="button" id="approveExpenseButton" onclick="approveCurrentExpense()"
                    class="rounded bg-[#3f8067] px-5 py-1.5 text-[11px] text-white">
                    Approve
                </button>


                <button type="button" id="rejectExpenseButton" onclick="rejectCurrentExpense()"
                    class="rounded bg-[#a34f4f] px-5 py-1.5 text-[11px] text-white">
                    Reject
                </button>

            </div>


            <button type="button" onclick="closeExpenseDetailsModal()"
                class="rounded border border-gray-400 px-5 py-1.5 text-[11px] hover:bg-gray-50">
                Close
            </button>

        </div>

    </div>

</div>


<!-- FULL RECEIPT MODAL -->

<div id="fullExpenseReceiptModal" class="hidden fixed inset-0 z-[70] flex items-center justify-center bg-black/70 p-5">

    <div class="relative max-h-full max-w-4xl">

        <button type="button" onclick="closeFullExpenseReceipt()"
            class="absolute -right-3 -top-3 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white text-lg text-gray-700 shadow">
            ×
        </button>


        <img id="fullExpenseReceiptImage" src="" alt="Full Expense Receipt"
            class="max-h-[85vh] max-w-full rounded-lg bg-white object-contain">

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

    let currentExpenseReceipt = null;

    let currentExpenseId = null;


    /*
    |--------------------------------------------------------------------------
    | OPEN EXPENSE DETAILS MODAL
    |--------------------------------------------------------------------------
    */

    function openExpenseDetailsModal(expense) {

        currentExpenseId =
            expense.id;


        /*
        |--------------------------------------------------------------------------
        | TITLE
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsTitle'
            ).textContent =
            expense.title || '-';


        /*
        |--------------------------------------------------------------------------
        | DESCRIPTION
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsDescription'
            ).textContent =
            expense.description || '-';


        /*
        |--------------------------------------------------------------------------
        | CATEGORY
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsCategory'
            ).textContent =
            expense.category || '-';


        /*
        |--------------------------------------------------------------------------
        | AMOUNT
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsAmount'
            ).textContent =
            '₱' +
            Number(expense.amount).toLocaleString(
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
            expense.status ?
            expense.status.charAt(0).toUpperCase() +
            expense.status.slice(1) :
            '-';


        statusElement.className =
            'px-3 py-1.5 font-semibold';


        if (expense.status === 'approved') {

            statusElement.classList.add(
                'text-green-700'
            );

        } else if (expense.status === 'pending') {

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
            (
                (expense.first_name || '') +
                ' ' +
                (expense.last_name || '')
            ).trim() || '-';


        /*
        |--------------------------------------------------------------------------
        | REFERENCE
        |--------------------------------------------------------------------------
        */

        document.getElementById(
                'expenseDetailsReference'
            ).textContent =
            '#' + expense.id;


        /*
        |--------------------------------------------------------------------------
        | DATE
        |--------------------------------------------------------------------------
        */

        if (expense.expense_date) {

            const date =
                new Date(
                    expense.expense_date
                );


            document.getElementById(
                    'expenseDetailsDate'
                ).textContent =
                date.toLocaleDateString(
                    'en-US', {
                        month: 'long',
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


        currentExpenseReceipt =
            expense.attachment || null;


        /*
        |--------------------------------------------------------------------------
        | RECEIPT EXISTS
        |--------------------------------------------------------------------------
        */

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

        }


        /*
        |--------------------------------------------------------------------------
        | NO RECEIPT
        |--------------------------------------------------------------------------
        */
        else {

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


        if (expense.status === 'approved') {

            approveButton.classList.add(
                'hidden'
            );

            rejectButton.classList.remove(
                'hidden'
            );

        } else if (expense.status === 'rejected') {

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

        document.getElementById(
            'expenseDetailsModal'
        ).classList.remove(
            'hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE DETAILS MODAL
    |--------------------------------------------------------------------------
    */

    function closeExpenseDetailsModal() {

        document.getElementById(
            'expenseDetailsModal'
        ).classList.add(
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


        document.getElementById(
            'fullExpenseReceiptModal'
        ).classList.remove(
            'hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE FULL RECEIPT
    |--------------------------------------------------------------------------
    */

    function closeFullExpenseReceipt() {

        document.getElementById(
            'fullExpenseReceiptModal'
        ).classList.add(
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
            '/admin/expenses/' +
            currentExpenseId +
            '/approve';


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
            '/admin/expenses/' +
            currentExpenseId +
            '/reject';


        form.submit();

    }


    /*
    |--------------------------------------------------------------------------
    | VIEW BUTTON
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        function(event) {

            const button =
                event.target.closest(
                    '.expense-view-button'
                );


            if (!button) {

                return;

            }


            const expense =
                JSON.parse(
                    button.dataset.expense
                );


            openExpenseDetailsModal(
                expense
            );

        }
    );
</script>
