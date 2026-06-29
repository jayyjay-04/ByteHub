<div id="addExpenseModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="px-5 py-4 border-b">

            <h2 class="text-lg font-bold text-gray-800">

                Add Expenses

            </h2>

            <p class="text-xs text-gray-500 mt-1">

                Record a new expense of the organization.

            </p>

        </div>


        <!-- FORM -->

        <form action="{{ route('admin.expenses.store') }}" method="POST" enctype="multipart/form-data">

            @csrf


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

                            <input type="text" name="title" required placeholder="e.g Sound System Rental"
                                class="w-full border rounded px-3 py-2 text-xs">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Category <span class="text-red-500">*</span>

                            </label>

                            <select name="category" required class="w-full border rounded px-3 py-2 text-xs">

                                <option value="">

                                    Select Category

                                </option>

                                <option value="Event">

                                    Event

                                </option>

                                <option value="Equipment">

                                    Equipment

                                </option>

                                <option value="Marketing">

                                    Marketing

                                </option>

                                <option value="Transportation">

                                    Transportation

                                </option>

                                <option value="Food">

                                    Food

                                </option>

                                <option value="Printing">

                                    Printing

                                </option>

                                <option value="Miscellaneous">

                                    Miscellaneous

                                </option>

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

                            <input type="number" step="0.01" name="amount" required placeholder="₱ 00.00"
                                class="w-full border rounded px-3 py-2 text-xs">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Expense Date <span class="text-red-500">*</span>

                            </label>

                            <input type="date" name="expense_date" required
                                class="w-full border rounded px-3 py-2 text-xs">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Status <span class="text-red-500">*</span>

                            </label>

                            <select name="status" required class="w-full border rounded px-3 py-2 text-xs">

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

                        <textarea name="description" rows="4" placeholder="Enter additional notes about this expense..."
                            class="w-full border rounded px-3 py-2 text-xs resize-none"></textarea>

                    </div>

                </div>


                <hr>


                <!-- ATTACHMENT -->

                <div>

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">

                        Attachment

                    </h3>

                    <label id="expenseUploadBox"
                        class="relative block w-full h-[90px]
                        border-2 border-dashed border-gray-300
                        rounded-lg bg-[#dfe7ee]
                        hover:bg-[#d8e1e8]
                        cursor-pointer overflow-hidden">

                        <div id="expenseUploadPlaceholder"
                            class="absolute inset-0 flex flex-col items-center justify-center">

                            <svg class="w-7 h-7 text-[#133A50]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />

                            </svg>

                            <p class="text-xs mt-2 font-medium">

                                Click to upload or drag and drop

                            </p>

                            <p class="text-[10px] text-gray-500">

                                PNG, JPEG or PDF (Max 5MB)

                            </p>

                        </div>

                        <input type="file" name="attachment" class="absolute inset-0 opacity-0 cursor-pointer">

                    </label>

                </div>

            </div>


            <!-- FOOTER -->

            <div class="px-5 py-4 border-t flex justify-end gap-3">

                <button type="button" onclick="closeAddExpenseModal()" class="px-5 py-2 border rounded text-sm">

                    Cancel

                </button>

                <button type="submit" class="px-5 py-2 bg-[#133A50] text-white rounded text-sm">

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
</script>
