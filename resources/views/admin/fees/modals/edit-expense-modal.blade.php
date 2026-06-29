<div id="editExpenseModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="px-5 py-4 border-b">

            <h2 class="text-lg font-bold text-gray-800">

                Edit Expense

            </h2>

            <p class="text-xs text-gray-500 mt-1">

                Update existing organization expense record.

            </p>

        </div>


        <!-- FORM -->

        <form id="editExpenseForm" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')


            <div class="p-5 space-y-5">

                <!-- BASIC INFORMATION -->

                <div>

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">

                        Basic Information

                    </h3>

                    <div class="grid grid-cols-2 gap-4">

                        <div>

                            <label class="text-xs text-gray-600">

                                Expense Title/Description <span class="text-red-500">*</span>

                            </label>

                            <input id="editExpenseTitle" type="text" name="title" required
                                class="w-full border rounded px-3 py-2 text-xs">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Category <span class="text-red-500">*</span>

                            </label>

                            <select id="editExpenseCategory" name="category" required
                                class="w-full border rounded px-3 py-2 text-xs">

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


                <hr>


                <!-- FINANCIAL DETAILS -->

                <div>

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">

                        Financial Details

                    </h3>

                    <div class="grid grid-cols-3 gap-4">

                        <div>

                            <label class="text-xs text-gray-600">

                                Amount <span class="text-red-500">*</span>

                            </label>

                            <input id="editExpenseAmount" type="number" step="0.01" name="amount" required
                                class="w-full border rounded px-3 py-2 text-xs">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Expense Date <span class="text-red-500">*</span>

                            </label>

                            <input id="editExpenseDate" type="date" name="expense_date" required
                                class="w-full border rounded px-3 py-2 text-xs">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Status <span class="text-red-500">*</span>

                            </label>

                            <select id="editExpenseStatus" name="status" required
                                class="w-full border rounded px-3 py-2 text-xs">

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


                <hr>


                <!-- ADDITIONAL NOTES -->

                <div>

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">

                        Additional Notes

                    </h3>

                    <div>

                        <label class="text-xs text-gray-600">

                            Description

                        </label>

                        <textarea id="editExpenseDescription" name="description" rows="4"
                            class="w-full border rounded px-3 py-2 text-xs resize-none"></textarea>

                    </div>

                </div>


                <hr>


                <!-- ATTACHMENT -->

                <div>

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">

                        Replace Attachment

                    </h3>

                    <label
                        class="relative block w-full h-[90px]
                        border-2 border-dashed border-gray-300
                        rounded-lg bg-[#dfe7ee]
                        hover:bg-[#d8e1e8]
                        cursor-pointer overflow-hidden">

                        <div class="absolute inset-0 flex flex-col items-center justify-center">

                            <svg class="w-7 h-7 text-[#133A50]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />

                            </svg>

                            <p class="text-xs mt-2 font-medium">

                                Upload new file

                            </p>

                            <p class="text-[10px] text-gray-500">

                                Optional replacement

                            </p>

                        </div>

                        <input type="file" name="attachment" class="absolute inset-0 opacity-0 cursor-pointer">

                    </label>

                </div>

            </div>


            <!-- FOOTER -->

            <div class="px-5 py-4 border-t flex justify-end gap-3">

                <button type="button" onclick="closeExpenseEditModal()" class="px-5 py-2 border rounded text-sm">

                    Cancel

                </button>

                <button type="submit" class="px-5 py-2 bg-[#133A50] text-white rounded text-sm">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>


<script>
    function openExpenseEditModal(
        id,
        title,
        category,
        amount,
        expenseDate,
        status,
        description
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

        document.getElementById('editExpenseForm').action =
            '/admin/expenses/' + id;

        document.getElementById('editExpenseModal')
            .classList.remove('hidden');

    }


    function closeExpenseEditModal() {

        document.getElementById('editExpenseModal')
            .classList.add('hidden');

    }
</script>
