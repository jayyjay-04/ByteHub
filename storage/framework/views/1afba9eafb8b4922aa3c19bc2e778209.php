<div id="createFeeModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg">

        <!-- Header -->

        <div class="flex items-center justify-between px-5 py-4 border-b">

            <div>

                <h2 class="text-xl font-semibold text-gray-800">

                    Create Fee

                </h2>

                <p class="text-sm text-gray-500 mt-1">

                    Create a new fee that will be displayed to members.

                </p>

            </div>

            <button onclick="closeCreateFeeModal()" class="text-gray-500 hover:text-red-500 text-xl">

                &times;

            </button>

        </div>

        <!-- Form -->

        <form action="<?php echo e(route('admin.fees.store')); ?>" method="POST">

            <?php echo csrf_field(); ?>

            <div class="p-5 space-y-4">

                <!-- Title -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Fee Title

                    </label>

                    <input type="text" name="title" required class="w-full h-11 border rounded-lg px-4 text-sm"
                        placeholder="Semester Membership Fee">

                </div>

                <!-- Description -->

                <div>

                    <label class="block text-sm font-medium mb-2">

                        Description

                    </label>

                    <textarea name="description" rows="3" required class="w-full border rounded-lg p-4 text-sm resize-none"
                        placeholder="Enter fee description..."></textarea>

                </div>

                <div class="grid grid-cols-2 gap-4">

                    <!-- Fee Type -->

                    <div>

                        <label class="block text-sm font-medium mb-2">

                            Fee Type

                        </label>

                        <select id="feeType" name="fee_type" required
                            class="w-full h-11 border rounded-lg px-3 text-sm">

                            <option value="membership">

                                Membership Fee

                            </option>

                            <option value="merchandise">

                                Merchandise Fee

                            </option>

                        </select>

                    </div>

                    <!-- Amount -->

                    <div>

                        <label class="block text-sm font-medium mb-2">

                            Amount

                        </label>

                        <input type="number" id="amount" step="0.01" min="0" name="amount" required
                            class="w-full h-11 border rounded-lg px-4 text-sm" placeholder="50.00">

                    </div>

                    <!-- Membership Duration -->

                    <div id="durationContainer" class="hidden">

                        <label class="block text-sm font-medium mb-2">

                            Membership Duration

                        </label>

                        <select id="durationMonths" name="duration_months"
                            class="w-full h-11 border rounded-lg px-3 text-sm">

                            <option value="5">

                                1 Semester (5 Months)

                            </option>

                        </select>

                    </div>

                    <!-- Due Date -->

                    <div>

                        <label class="block text-sm font-medium mb-2">

                            Due Date

                        </label>

                        <input type="date" name="due_date" required
                            class="w-full h-11 border rounded-lg px-4 text-sm">

                    </div>

                    <!-- Status -->

                    <div>

                        <label class="block text-sm font-medium mb-2">

                            Status

                        </label>

                        <select name="status" required class="w-full h-11 border rounded-lg px-3 text-sm">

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

            <!-- Footer -->

            <div class="border-t px-5 py-3 flex justify-end gap-3">

                <button type="button" onclick="closeCreateFeeModal()" class="px-5 h-10 rounded-lg border">

                    Cancel

                </button>

                <button type="submit" class="px-5 h-10 rounded-lg bg-[#123f5e] text-white">

                    Create Fee

                </button>

            </div>

        </form>

    </div>

</div>

<script>
    function openCreateFeeModal() {

        const modal = document.getElementById('createFeeModal');

        modal.classList.remove('hidden');

        modal.classList.add('flex');

    }

    function closeCreateFeeModal() {

        const modal = document.getElementById('createFeeModal');

        modal.classList.remove('flex');

        modal.classList.add('hidden');

    }

    window.addEventListener('click', function(e) {

        const modal = document.getElementById('createFeeModal');

        if (e.target === modal) {

            closeCreateFeeModal();

        }

    });

    const feeType = document.getElementById('feeType');

    const durationContainer =
        document.getElementById('durationContainer');

    const durationSelect =
        document.getElementById('durationMonths');

    const amountInput =
        document.getElementById('amount');

    function toggleMembershipDuration() {

        if (feeType.value === 'membership') {

            durationContainer.classList.remove('hidden');

            durationSelect.required = true;

            durationSelect.value = '5';

            amountInput.value = 50;

        } else {

            durationContainer.classList.add('hidden');

            durationSelect.required = false;

            durationSelect.value = '';

            amountInput.value = '';

        }

    }

    feeType.addEventListener('change', toggleMembershipDuration);

    toggleMembershipDuration();

    document.addEventListener('keydown', function(e) {

        if (e.key === 'Escape') {

            closeCreateFeeModal();

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/create-fee-modal.blade.php ENDPATH**/ ?>