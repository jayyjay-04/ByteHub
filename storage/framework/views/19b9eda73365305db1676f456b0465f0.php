<div id="addExpenseModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-3">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-[760px]">

        <!-- HEADER -->
        <div class="px-4 py-3">

            <h2 class="text-[18px] font-bold text-gray-800">

                Add Expenses

            </h2>

            <p class="text-[11px] text-gray-500 mt-0.5">

                Record a new expense of the organization.

            </p>

        </div>

        <!-- FORM -->
        <form action="<?php echo e(route('admin.expenses.store')); ?>" method="POST" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <div class="px-4 pb-4 space-y-4">

                <!-- BASIC INFORMATION -->
                <div class="border-t border-[#cfd9e5] pt-3">

                    <h3 class="text-[13px] font-semibold text-gray-700 mb-2">

                        Basic Information

                    </h3>

                    <div class="grid grid-cols-2 gap-3">

                        <div>

                            <label class="text-[11px] text-gray-600">

                                Expense Title/Description <span class="text-red-500">*</span>

                            </label>

                            <input type="text" name="title" required placeholder="e.g Sound System Rental"
                                class="w-full border rounded px-3 py-1 text-[12px]">

                        </div>

                        <div>

                            <label class="text-[11px] text-gray-600">

                                Category <span class="text-red-500">*</span>

                            </label>

                            <select name="category" required class="w-full border rounded px-3 py-1 text-[12px]">

                                <option value="">Select Category</option>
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

                    <div class="grid grid-cols-2 gap-3">

                        <div>

                            <label class="text-[11px] text-gray-600">

                                Amount <span class="text-red-500">*</span>

                            </label>

                            <input type="number" step="0.01" name="amount" required placeholder="₱ 00.00"
                                class="w-full border rounded px-3 py-1 text-[12px]">

                        </div>

                        <div>

                            <label class="text-[11px] text-gray-600">

                                Expense Date <span class="text-red-500">*</span>

                            </label>

                            <input type="date" name="expense_date" required
                                class="w-full border rounded px-3 py-1 text-[12px]">

                        </div>

                    </div>

                </div>

                <!-- ADDITIONAL NOTES -->
                <div class="border-t border-[#cfd9e5] pt-3">

                    <h3 class="text-[13px] font-semibold text-gray-700 mb-2">

                        Additional Notes

                    </h3>

                    <div>

                        <label class="text-[11px] text-gray-600">

                            Description

                        </label>

                        <textarea name="description" rows="3" placeholder="Enter additional notes about this expense..."
                            class="w-full border rounded px-3 py-1 text-[12px] resize-none"></textarea>

                    </div>

                </div>

                <!-- ATTACHMENT -->

                <div class="border-t border-[#cfd9e5] pt-3">

                    <h3 class="text-[13px] font-semibold text-gray-700 mb-2">

                        Attachment

                    </h3>

                    <label id="expenseUploadBox"
                        class="relative block w-full h-[70px]
        border-2 border-dashed border-gray-300
        rounded-lg bg-[#dfe7ee]
        hover:bg-[#d8e1e8]
        cursor-pointer overflow-hidden">

                        <!-- DEFAULT PLACEHOLDER -->

                        <div id="expenseUploadPlaceholder"
                            class="absolute inset-0 flex flex-col items-center justify-center">

                            <svg class="w-5 h-5 text-[#133A50]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />

                            </svg>

                            <p class="text-[11px] mt-1 font-medium">

                                Click to upload or drag and drop

                            </p>

                            <p class="text-[9px] text-gray-500">

                                PNG, JPG, JPEG or WEBP only (Max 5MB)

                            </p>

                        </div>

                        <!-- SELECTED FILE INDICATOR -->

                        <div id="expenseFileSelected"
                            class="hidden absolute inset-0 flex items-center justify-center gap-2 px-4 bg-green-50">

                            <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />

                            </svg>

                            <div class="min-w-0">

                                <p class="text-[10px] font-semibold text-green-700">

                                    File selected

                                </p>

                                <p id="expenseFileName" class="text-[9px] text-gray-600 truncate max-w-[500px]">

                                </p>

                            </div>

                        </div>

                        <input id="expenseAttachment" type="file" name="attachment"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="absolute inset-0 opacity-0 cursor-pointer">

                    </label>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="px-4 py-3 border-t flex justify-end gap-2">

                <button type="button" onclick="closeAddExpenseModal()" class="px-4 py-1.5 border rounded text-[11px]">

                    Cancel

                </button>

                <button type="submit" class="px-4 py-1.5 bg-[#133A50] text-white rounded text-[11px]">

                    Save Expenses

                </button>

            </div>

        </form>

    </div>

</div>

<script>
    function closeAddExpenseModal() {

        document
            .getElementById('addExpenseModal')
            .classList.add('hidden');

    }


    const expenseAttachment =
        document.getElementById('expenseAttachment');

    const expenseUploadPlaceholder =
        document.getElementById('expenseUploadPlaceholder');

    const expenseFileSelected =
        document.getElementById('expenseFileSelected');

    const expenseFileName =
        document.getElementById('expenseFileName');


    if (expenseAttachment) {

        expenseAttachment.addEventListener('change', function() {

            const file = this.files[0];


            if (!file) {

                expenseUploadPlaceholder.classList.remove('hidden');

                expenseFileSelected.classList.add('hidden');

                expenseFileName.textContent = '';

                return;

            }


            const allowedTypes = [

                'image/jpeg',

                'image/png',

                'image/webp'

            ];


            if (!allowedTypes.includes(file.type)) {

                alert('Only JPG, JPEG, PNG, and WEBP image files are allowed.');

                this.value = '';

                expenseUploadPlaceholder.classList.remove('hidden');

                expenseFileSelected.classList.add('hidden');

                expenseFileName.textContent = '';

                return;

            }


            if (file.size > 5 * 1024 * 1024) {

                alert('The image must not exceed 5MB.');

                this.value = '';

                expenseUploadPlaceholder.classList.remove('hidden');

                expenseFileSelected.classList.add('hidden');

                expenseFileName.textContent = '';

                return;

            }


            expenseFileName.textContent = file.name;

            expenseUploadPlaceholder.classList.add('hidden');

            expenseFileSelected.classList.remove('hidden');

        });

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/add-expense-modal.blade.php ENDPATH**/ ?>