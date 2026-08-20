<div id="editModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="px-5 py-4 border-b">

            <h2 class="text-lg font-bold text-gray-800">

                Edit Payment Details

            </h2>

            <p class="text-xs text-gray-500 mt-1">

                Update the fee information and verification status.

            </p>

        </div>


        <!-- FORM -->

        <form id="editForm" method="POST">

            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="p-5 space-y-5">


                <!-- MEMBER INFORMATION -->

                <div>

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">

                        Member Information

                    </h3>

                    <div class="grid grid-cols-3 gap-3">

                        <div>

                            <label class="text-xs text-gray-600">

                                Member Name

                            </label>

                            <input id="editMemberName" type="text" readonly
                                class="w-full border rounded px-3 py-2 text-xs bg-gray-50">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Student Number

                            </label>

                            <input id="editStudentNumber" type="text" readonly
                                class="w-full border rounded px-3 py-2 text-xs bg-gray-50">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Member ID

                            </label>

                            <input id="editMemberId" type="text" readonly
                                class="w-full border rounded px-3 py-2 text-xs bg-gray-50">

                        </div>

                    </div>

                </div>


                <hr>


                <!-- FEE DETAILS -->

                <div>

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">

                        Fee Details

                    </h3>

                    <div class="grid grid-cols-3 gap-3">

                        <div>

                            <label class="text-xs text-gray-600">

                                Fee Type

                            </label>

                            <select id="editFeeType" name="fee_type" class="w-full border rounded px-3 py-2 text-xs">

                                <option value="membership">

                                    Membership Fee

                                </option>

                                <option value="event">

                                    Event Payment

                                </option>

                                <option value="merchandise">

                                    Merchandise Payment

                                </option>

                            </select>

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Amount

                            </label>

                            <input id="editAmount" name="amount" type="number" step="0.01"
                                class="w-full border rounded px-3 py-2 text-xs">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Date Submitted

                            </label>

                            <input id="editDate" type="text" readonly
                                class="w-full border rounded px-3 py-2 text-xs bg-gray-50">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Payment Method

                            </label>

                            <select class="w-full border rounded px-3 py-2 text-xs">

                                <option>

                                    Online

                                </option>

                                <option>

                                    Cash

                                </option>

                            </select>

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Reference Number

                            </label>

                            <input id="editReference" type="text" class="w-full border rounded px-3 py-2 text-xs">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Status

                            </label>

                            <select class="w-full border rounded px-3 py-2 text-xs">

                                <option>

                                    Verified

                                </option>

                                <option>

                                    Pending

                                </option>

                                <option>

                                    Rejected

                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <hr>


                <!-- SYSTEM INFO -->

                <div>

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">

                        System Information

                    </h3>

                    <div class="grid grid-cols-3 gap-3">

                        <div>

                            <label class="text-xs text-gray-600">

                                Verified By

                            </label>

                            <input id="editVerifiedBy" type="text" readonly
                                class="w-full border rounded px-3 py-2 text-xs bg-gray-50">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Verification Date

                            </label>

                            <input id="editVerificationDate" type="text" readonly
                                class="w-full border rounded px-3 py-2 text-xs bg-gray-50">

                        </div>


                        <div>

                            <label class="text-xs text-gray-600">

                                Last Updated

                            </label>

                            <input id="editUpdatedAt" type="text" readonly
                                class="w-full border rounded px-3 py-2 text-xs bg-gray-50">

                        </div>

                    </div>

                </div>

            </div>


            <!-- FOOTER -->

            <div class="px-5 py-4 border-t flex justify-end gap-3">

                <button type="button" onclick="closeEditModal()" class="px-5 py-2 border rounded text-sm">

                    Cancel

                </button>


                <button type="submit" class="px-5 py-2 bg-[#123f5e] text-white rounded text-sm">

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
        feeType,
        memberName,
        studentNumber,
        memberId,
        dateSubmitted,
        verifiedBy,
        verificationDate,
        updatedAt
    ) {

        document.getElementById('editAmount').value =
            amount;

        document.getElementById('editFeeType').value =
            feeType;

        document.getElementById('editMemberName').value =
            memberName;

        document.getElementById('editStudentNumber').value =
            studentNumber;

        document.getElementById('editMemberId').value =
            memberId;

        document.getElementById('editDate').value =
            dateSubmitted;

        document.getElementById('editVerifiedBy').value =
            verifiedBy;

        document.getElementById('editVerificationDate').value =
            verificationDate;

        document.getElementById('editUpdatedAt').value =
            updatedAt;

        document.getElementById('editForm').action =
            '/admin/fees/' + id;

        document.getElementById('editModal')
            .classList.remove('hidden');

    }


    function closeEditModal() {

        document.getElementById('editModal')
            .classList.add('hidden');

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/edit-payment-modal.blade.php ENDPATH**/ ?>