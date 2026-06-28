<div id="editExpenseModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="flex items-center justify-between px-5 py-4 border-b">

            <div>

                <h2 class="text-lg font-bold text-gray-800">

                    Edit Expense Record

                </h2>

                <p class="text-xs text-gray-500 mt-1">

                    Update existing expense information.

                </p>

            </div>

            <button type="button" onclick="closeExpenseEditModal()" class="text-red-500 text-3xl leading-none">

                ×

            </button>

        </div>


        <!-- FORM -->

        <form id="editExpenseForm" method="POST">

            @csrf
            @method('PUT')


            <div class="p-5 grid grid-cols-2 gap-4">

                <!-- TITLE -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Expense Title

                    </label>

                    <input type="text" id="editExpenseTitle" name="title" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- CATEGORY -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Category

                    </label>

                    <select id="editExpenseCategory" name="category" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                        <option value="Event">Event</option>
                        <option value="Equipment">Equipment</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Transportation">Transportation</option>
                        <option value="Food">Food</option>
                        <option value="Printing">Printing</option>
                        <option value="Miscellaneous">Miscellaneous</option>

                    </select>

                </div>


                <!-- AMOUNT -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Amount

                    </label>

                    <input type="number" step="0.01" id="editExpenseAmount" name="amount" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- DATE -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Expense Date

                    </label>

                    <input type="date" id="editExpenseDate" name="expense_date" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- STATUS -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Status

                    </label>

                    <select id="editExpenseStatus" name="status" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                        <option value="pending">

                            Pending

                        </option>

                        <option value="approved">

                            Approved

                        </option>

                        <option value="rejected">

                            Rejected

                        </option>

                    </select>

                </div>


                <!-- DESCRIPTION -->

                <div class="col-span-2">

                    <label class="block text-sm font-medium mb-2">

                        Description

                    </label>

                    <textarea id="editExpenseDescription" name="description" rows="4"
                        class="w-full border rounded-lg px-3 py-2 text-sm resize-none"></textarea>

                </div>

            </div>


            <!-- FOOTER -->

            <div class="flex justify-end gap-3 px-5 py-4 border-t">

                <button type="button" onclick="closeExpenseEditModal()" class="border px-5 py-2 rounded-lg text-sm">

                    Cancel

                </button>

                <button type="submit" class="bg-[#133A50] text-white px-5 py-2 rounded-lg text-sm">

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
        amount,
        description,
        category = '',
        expenseDate = '',
        status = 'pending'

    ) {

        document
            .getElementById('editExpenseForm')
            .action =
            '/admin/expenses/' + id;


        document
            .getElementById('editExpenseTitle')
            .value = title;


        document
            .getElementById('editExpenseAmount')
            .value = amount;


        document
            .getElementById('editExpenseDescription')
            .value = description ?? '';


        if (category) {

            document
                .getElementById('editExpenseCategory')
                .value = category;

        }


        if (expenseDate) {

            document
                .getElementById('editExpenseDate')
                .value = expenseDate;

        }


        if (status) {

            document
                .getElementById('editExpenseStatus')
                .value = status;

        }


        document
            .getElementById('editExpenseModal')
            .classList.remove('hidden');

    }


    function closeExpenseEditModal() {

        document
            .getElementById('editExpenseModal')
            .classList.add('hidden');

    }
</script>
