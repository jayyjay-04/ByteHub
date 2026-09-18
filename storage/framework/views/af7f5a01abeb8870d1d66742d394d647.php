<div id="editFeeModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl">

        <div class="flex items-center justify-between px-6 py-5 border-b">

            <div>

                <h2 class="text-xl font-semibold text-gray-800">

                    Edit Fee

                </h2>

                <p class="text-sm text-gray-500 mt-1">

                    Update the editable details of the selected fee.

                </p>

            </div>

            <button type="button" onclick="closeEditFeeModal()" class="text-2xl text-gray-500 hover:text-red-500">

                &times;

            </button>

        </div>


        <form id="editFeeForm" method="POST">

            <?php echo csrf_field(); ?>

            <?php echo method_field('PUT'); ?>


            <div class="p-6 space-y-5">

                <!-- FEE TITLE -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Fee Title

                    </label>

                    <input id="edit_title" type="text" name="title" required readonly
                        class="w-full h-11 border rounded-lg px-4 bg-gray-100 text-gray-500 cursor-not-allowed">

                </div>


                <!-- DESCRIPTION -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Description

                    </label>

                    <textarea id="edit_description" name="description" rows="3" required
                        class="w-full border rounded-lg p-4 resize-none"></textarea>

                </div>


                <div class="grid grid-cols-2 gap-4">

                    <!-- FEE TYPE -->

                    <div>

                        <label class="block text-sm font-medium mb-2">

                            Fee Type

                        </label>

                        <select id="edit_fee_type" name="fee_type" disabled
                            class="w-full h-11 border rounded-lg px-3 bg-gray-100 text-gray-500 cursor-not-allowed">

                            <option value="membership">

                                Membership Fee

                            </option>

                            <option value="merchandise">

                                Merchandise Fee

                            </option>

                        </select>

                        <!-- Disabled fields are not submitted,
                             so keep the original value in a hidden field. -->

                        <input id="edit_fee_type_hidden" type="hidden" name="fee_type">

                    </div>


                    <!-- AMOUNT -->

                    <div>

                        <label class="block text-sm font-medium mb-2">

                            Amount

                        </label>

                        <input id="edit_amount" type="number" name="amount" min="0" max="99999.99"
                            step="0.01" inputmode="decimal" required readonly
                            class="w-full h-11 border rounded-lg px-4 bg-gray-100 text-gray-500 cursor-not-allowed">

                    </div>


                    <!-- DUE DATE -->

                    <div>

                        <label class="block text-sm font-medium mb-2">

                            Due Date

                        </label>

                        <input id="edit_due_date" type="date" name="due_date" min="1900-01-01" max="2100-12-31"
                            required class="w-full h-11 border rounded-lg px-4">

                    </div>


                    <!-- STATUS -->

                    <div>

                        <label class="block text-sm font-medium mb-2">

                            Status

                        </label>

                        <select id="edit_status" name="status" class="w-full h-11 border rounded-lg px-3">

                            <option value="open">

                                Open

                            </option>

                            <option value="closed">

                                Closed

                            </option>

                        </select>

                    </div>

                </div>

            </div>


            <div class="border-t px-6 py-4 flex justify-end gap-3">

                <button type="button" onclick="closeEditFeeModal()" class="px-5 h-10 border rounded-lg">

                    Cancel

                </button>

                <button type="submit" class="px-5 h-10 bg-[#123f5e] text-white rounded-lg">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>


<script>
    function openEditFeeModal(
        id,
        title,
        description,
        feeType,
        amount,
        dueDate,
        status
    ) {

        const form = document.getElementById('editFeeForm');

        form.action =
            "<?php echo e(url('/admin/fees/record')); ?>/" + id;


        /*
        |--------------------------------------------------------------------------
        | Locked Fields
        |--------------------------------------------------------------------------
        */

        document.getElementById('edit_title').value = title;

        document.getElementById('edit_fee_type').value = feeType;

        document.getElementById('edit_fee_type_hidden').value = feeType;

        document.getElementById('edit_amount').value = amount;


        /*
        |--------------------------------------------------------------------------
        | Editable Fields
        |--------------------------------------------------------------------------
        */

        document.getElementById('edit_description').value = description;

        document.getElementById('edit_due_date').value = dueDate;

        document.getElementById('edit_status').value = status;


        /*
        |--------------------------------------------------------------------------
        | Open Modal
        |--------------------------------------------------------------------------
        */

        const modal = document.getElementById('editFeeModal');

        modal.classList.remove('hidden');

        modal.classList.add('flex');

    }


    function closeEditFeeModal() {

        const modal = document.getElementById('editFeeModal');

        modal.classList.remove('flex');

        modal.classList.add('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Close By Clicking Outside
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function(e) {

        const modal = document.getElementById('editFeeModal');

        if (e.target === modal) {

            closeEditFeeModal();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Close With Escape
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function(e) {

        if (e.key === 'Escape') {

            closeEditFeeModal();

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/edit-fee-modal.blade.php ENDPATH**/ ?>