<div id="editExpenseModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-3">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-[760px]">

        <!-- HEADER -->
        <div class="px-4 py-3 flex items-start justify-between">

            <div>

                <h2 class="text-[18px] font-bold text-gray-800">
                    Edit Expense
                </h2>

                <p class="text-[11px] text-gray-500 mt-0.5">
                    Update existing organization expense record.
                </p>

            </div>

            <!-- CLOSE BUTTON -->
            <button type="button" onclick="closeExpenseEditModal()" aria-label="Close"
                class="flex h-7 w-7 items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />

                </svg>

            </button>

        </div>

        <!-- FORM -->
        <form id="editExpenseForm" method="POST" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="px-4 pb-4 space-y-4">

                <!-- BASIC INFORMATION -->
                <div class="border-t border-[#cfd9e5] pt-3">

                    <h3 class="text-[13px] font-semibold text-gray-700 mb-2">
                        Basic Information
                    </h3>

                    <div class="grid grid-cols-2 gap-3">

                        <div>

                            <label for="editExpenseTitle" class="text-[11px] text-gray-600">
                                Expense Title/Description <span class="text-red-500">*</span>
                            </label>

                            <input id="editExpenseTitle" type="text" name="title" required
                                class="w-full border rounded px-3 py-1 text-[12px]">

                        </div>

                        <div>

                            <label for="editExpenseCategory" class="text-[11px] text-gray-600">
                                Category <span class="text-red-500">*</span>
                            </label>

                            <select id="editExpenseCategory" name="category" required
                                class="w-full border rounded px-3 py-1 text-[12px]">

                                <option value="Event">Event</option>
                                <option value="Equipment">Equipment</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Transportation">Transportation</option>
                                <option value="Food">Food</option>
                                <option value="Printing">Printing</option>
                                <option value="Miscellaneous">Miscellaneous</option>

                            </select>

                        </div>

                    </div>

                </div>

                <!-- FINANCIAL DETAILS -->
                <div class="border-t border-[#cfd9e5] pt-3">

                    <h3 class="text-[13px] font-semibold text-gray-700 mb-2">
                        Financial Details
                    </h3>

                    <div class="grid grid-cols-3 gap-3">

                        <div>

                            <label for="editExpenseAmount" class="text-[11px] text-gray-600">
                                Amount <span class="text-red-500">*</span>
                            </label>

                            <input id="editExpenseAmount" type="number" step="0.01" name="amount" required
                                class="w-full border rounded px-3 py-1 text-[12px]">

                        </div>

                        <div>

                            <label for="editExpenseDate" class="text-[11px] text-gray-600">
                                Expense Date <span class="text-red-500">*</span>
                            </label>

                            <input id="editExpenseDate" type="date" name="expense_date" required
                                class="w-full border rounded px-3 py-1 text-[12px]">

                        </div>

                        <div>

                            <label for="editExpenseStatus" class="text-[11px] text-gray-600">
                                Status <span class="text-red-500">*</span>
                            </label>

                            <select id="editExpenseStatus" name="status" required
                                class="w-full border rounded px-3 py-1 text-[12px]">

                                <option value="approved">
                                    Approved
                                </option>

                                <option value="pending">
                                    Pending
                                </option>

                                <option value="rejected">
                                    Rejected
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

                <!-- ADDITIONAL NOTES -->
                <div class="border-t border-[#cfd9e5] pt-3">

                    <h3 class="text-[13px] font-semibold text-gray-700 mb-2">
                        Additional Notes
                    </h3>

                    <div>

                        <label for="editExpenseDescription" class="text-[11px] text-gray-600">
                            Description
                        </label>

                        <textarea id="editExpenseDescription" name="description" rows="3"
                            class="w-full border rounded px-3 py-1 text-[12px] resize-none"></textarea>

                    </div>

                </div>

                <!-- ATTACHMENT -->
                <div class="border-t border-[#cfd9e5] pt-3">

                    <h3 class="text-[13px] font-semibold text-gray-700 mb-2">
                        Replace Attachment
                    </h3>

                    <label for="editExpenseAttachment"
                        class="relative block w-full h-[70px]
                        border-2 border-dashed border-gray-300
                        rounded-lg bg-[#dfe7ee]
                        hover:bg-[#d8e1e8]
                        cursor-pointer overflow-hidden">

                        <div class="absolute inset-0 flex flex-col items-center justify-center">

                            <!-- UPLOAD ICON -->
                            <svg id="editExpenseUploadIcon" class="w-5 h-5 text-[#133A50]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />

                            </svg>

                            <!-- FILE STATUS -->
                            <p id="editExpenseFileName"
                                class="text-[11px] mt-1 font-medium text-gray-700 text-center px-3 truncate max-w-full">
                                No file attached
                            </p>

                            <p id="editExpenseFileHint" class="text-[9px] text-gray-500">
                                Click to replace file
                            </p>

                        </div>

                        <input id="editExpenseAttachment" type="file" name="attachment"
                            class="absolute inset-0 opacity-0 cursor-pointer" accept=".jpg,.jpeg,.png,.pdf">

                    </label>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="px-4 py-3 border-t flex justify-end gap-2">

                <button type="button" onclick="closeExpenseEditModal()"
                    class="px-4 py-1.5 border rounded text-[11px]">
                    Cancel
                </button>

                <button type="submit" class="px-4 py-1.5 bg-[#133A50] text-white rounded text-[11px]">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>


<script>
    /*
    |--------------------------------------------------------------------------
    | OPEN EDIT EXPENSE MODAL
    |--------------------------------------------------------------------------
    */

    function openExpenseEditModal(
        id,
        title,
        category,
        amount,
        expenseDate,
        status,
        description,
        attachment
    ) {

        document.getElementById('editExpenseTitle').value =
            title;

        document.getElementById('editExpenseCategory').value =
            category;

        document.getElementById('editExpenseAmount').value =
            amount;

        document.getElementById('editExpenseDate').value =
            expenseDate;

        document.getElementById('editExpenseStatus').value =
            status;

        document.getElementById('editExpenseDescription').value =
            description ?? '';


        /*
        |--------------------------------------------------------------------------
        | FORM ACTION
        |--------------------------------------------------------------------------
        */

        document.getElementById('editExpenseForm').action =
            '/admin/expenses/' + id;


        /*
        |--------------------------------------------------------------------------
        | RESET FILE INPUT
        |--------------------------------------------------------------------------
        */

        const fileInput =
            document.getElementById('editExpenseAttachment');

        fileInput.value =
            '';


        /*
        |--------------------------------------------------------------------------
        | EXISTING FILE INDICATOR
        |--------------------------------------------------------------------------
        */

        const fileName =
            document.getElementById('editExpenseFileName');

        const fileHint =
            document.getElementById('editExpenseFileHint');


        if (attachment) {

            const existingFileName =
                attachment.split('/').pop();

            fileName.innerHTML =
                'Current file: ' + existingFileName;

            fileHint.innerHTML =
                'Click to replace file';

        } else {

            fileName.innerHTML =
                'No file attached';

            fileHint.innerHTML =
                'Click to upload a file';

        }


        /*
        |--------------------------------------------------------------------------
        | SHOW MODAL
        |--------------------------------------------------------------------------
        */

        document.getElementById('editExpenseModal')
            .classList.remove('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | NEW FILE SELECTED
    |--------------------------------------------------------------------------
    */

    document.getElementById('editExpenseAttachment')
        .addEventListener('change', function() {

            const fileName =
                document.getElementById('editExpenseFileName');

            const fileHint =
                document.getElementById('editExpenseFileHint');

            if (this.files.length > 0) {

                fileName.innerHTML =
                    'New file: ' + this.files[0].name;

                fileHint.innerHTML =
                    'Ready to replace current file';

            }

        });


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL
    |--------------------------------------------------------------------------
    */

    function closeExpenseEditModal() {

        document.getElementById('editExpenseModal')
            .classList.add('hidden');

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/edit-expense-modal.blade.php ENDPATH**/ ?>