<div id="editModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="flex items-center justify-between px-5 py-4 border-b">

            <div>

                <h2 class="text-lg font-bold text-gray-800">

                    Edit Payment Details

                </h2>

                <p class="text-xs text-gray-500 mt-1">

                    Update payment record information.

                </p>

            </div>

            <button type="button" onclick="closeEditModal()" class="text-red-500 text-3xl leading-none">

                ×

            </button>

        </div>


        <!-- FORM -->

        <form id="editForm" method="POST">

            @csrf
            @method('PUT')


            <div class="p-5 space-y-4">

                <!-- AMOUNT -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Payment Amount

                    </label>

                    <input type="number" step="0.01" name="amount" id="editAmount"
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- REMARKS -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Remarks

                    </label>

                    <textarea name="remarks" id="editRemarks" rows="4" class="w-full border rounded-lg px-3 py-2 text-sm resize-none"></textarea>

                </div>

            </div>


            <!-- FOOTER -->

            <div class="flex justify-end gap-3 px-5 py-4 border-t">

                <button type="button" onclick="closeEditModal()" class="border px-5 py-2 rounded-lg text-sm">

                    Cancel

                </button>

                <button type="submit" class="bg-[#123f5e] text-white px-5 py-2 rounded-lg text-sm">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>


<script>
    function openEditModal(

        id,
        amount,
        remarks

    ) {

        document
            .getElementById('editAmount')
            .value = amount;


        document
            .getElementById('editRemarks')
            .value = remarks ?? '';


        document
            .getElementById('editForm')
            .action =
            '/admin/fees/' + id;


        document
            .getElementById('editModal')
            .classList.remove('hidden');

    }


    function closeEditModal() {

        document
            .getElementById('editModal')
            .classList.add('hidden');

    }
</script>
