<div id="editMemberModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-3">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-[420px]">

        <!-- HEADER -->

        <div class="flex justify-between items-start px-5 py-4 border-b">

            <div>

                <h2 class="text-[18px] font-bold text-gray-800">
                    Manage Member
                </h2>

                <p class="text-[11px] text-gray-500 mt-0.5">
                    Manage the member's account role and status.
                </p>

            </div>

            <button type="button" onclick="closeEditMemberModal()"
                class="text-red-500 text-2xl leading-none hover:text-red-600">
                ×
            </button>

        </div>

        <!-- FORM -->

        <form id="editMemberForm" method="POST">

            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <input type="hidden" id="transferPosition" name="transfer_position" value="0">

            <div class="px-5 py-5">

                <!-- MEMBER SETTINGS -->

                <div>

                    <h3 class="font-semibold text-[13px] text-gray-800 mb-3">
                        Member Settings
                    </h3>

                    <div class="space-y-4">

                        <!-- ROLE -->

                        <?php if(auth()->user()->role === 'admin'): ?>
                            <div>

                                <label for="editRole" class="block text-[11px] mb-1">
                                    Position
                                </label>

                                <select id="editRole" name="role"
                                    class="w-full border rounded-md px-3 py-2 text-[12px]">

                                    <option value="officer">
                                        Officer
                                    </option>

                                    <option value="member">
                                        Member
                                    </option>

                                </select>

                            </div>
                        <?php else: ?>
                            <div>

                                <label class="block text-[11px] mb-1">
                                    Position
                                </label>

                                <div class="w-full bg-gray-100 border rounded-md px-3 py-2 text-[12px] text-gray-500">
                                    Only administrators can change account roles.
                                </div>

                            </div>
                        <?php endif; ?>

                        <!-- OFFICER POSITION -->

                        <?php if(auth()->user()->role === 'admin'): ?>
                            <div id="officerPositionContainer" class="hidden">

                                <label for="editOfficerPosition" class="block text-[11px] mb-1">
                                    Officer Position
                                </label>

                                <select id="editOfficerPosition" name="officer_position"
                                    class="w-full border rounded-md px-3 py-2 text-[12px]">

                                    <option value="">
                                        Select Officer Position
                                    </option>

                                    <option value="president">
                                        President
                                    </option>

                                    <option value="vice_president_internal">
                                        Vice President Internal
                                    </option>

                                    <option value="secretary">
                                        Secretary
                                    </option>

                                    <option value="treasurer">
                                        Treasurer
                                    </option>

                                    <option value="pro">
                                        PRO
                                    </option>

                                </select>

                                <!-- POSITION TRANSFER NOTICE -->

                                <div id="positionTransferNotice"
                                    class="hidden mt-3 rounded-lg border border-amber-300 bg-amber-50 p-3">

                                    <p class="text-[11px] font-semibold text-amber-800">
                                        Position currently occupied
                                    </p>

                                    <p id="positionTransferText" class="mt-1 text-[11px] leading-4 text-amber-700">
                                    </p>

                                    <p class="mt-2 text-[10px] text-amber-600">
                                        Saving will transfer the position and change the current officer back to Member.
                                    </p>

                                </div>

                            </div>
                        <?php endif; ?>

                        <!-- ACCOUNT STATUS -->

                        <div>

                            <label class="block text-[11px] mb-1">
                                Account Status
                            </label>

                            <button type="button" id="toggleSuspendBtn" onclick="toggleSuspendStatus()"
                                class="w-full border rounded-md px-3 py-2 text-[12px] bg-red-50 text-red-700 border-red-300 hover:bg-red-100 transition">
                                Suspend Account
                            </button>

                            <input type="hidden" id="editStatus" name="status">

                        </div>

                    </div>

                </div>

                <!-- SAVE BUTTON -->

                <div class="flex justify-end mt-5">

                    <button type="submit" id="saveMemberBtn"
                        class="bg-[#123f5e] text-white px-5 py-2 rounded-md text-[11px] hover:bg-[#0f3650] transition">
                        Save Changes
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<script>
    let currentStatus = 'active';
    let currentRole = 'member';
    let currentMemberProfileId = null;
    let transferRequired = false;

    const officerPositionHolders = <?php echo json_encode($officerPositionHolders ?? [], 15, 512) ?>;

    const officerPositionLabels = {
        president: 'President',
        vice_president_internal: 'Vice President Internal',
        secretary: 'Secretary',
        treasurer: 'Treasurer',
        pro: 'PRO',
    };

    function openEditMemberModal(
        id,
        firstName,
        lastName,
        studentNumber,
        mobileNumber,
        facebookLink,
        course,
        yearLevel,
        section,
        status,
        role,
        officerPosition
    ) {
        currentMemberProfileId = Number(id);

        document.getElementById('editMemberForm').action = '/admin/members/' + id;

        transferRequired = false;
        document.getElementById('transferPosition').value = '0';

        const roleField = document.getElementById('editRole');

        if (roleField) {
            roleField.value = role;
            currentRole = role;
            roleField.disabled = false;

            roleField.onchange = function() {
                currentRole = this.value;
                updateOfficerPositionVisibility();
                updatePositionTransferState();
            };
        }

        const officerPositionField = document.getElementById('editOfficerPosition');

        if (officerPositionField) {
            officerPositionField.value = officerPosition || '';

            officerPositionField.onchange = function() {
                updatePositionTransferState();
            };
        }

        updateOfficerPositionVisibility();
        updatePositionTransferState();

        currentStatus = status;

        document.getElementById('editStatus').value = status;

        updateSuspendButton();

        const modal = document.getElementById('editMemberModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.classList.add('overflow-hidden');
    }

    function updateOfficerPositionVisibility() {
        const container = document.getElementById('officerPositionContainer');
        const positionField = document.getElementById('editOfficerPosition');

        if (!container || !positionField) {
            return;
        }

        if (currentRole === 'officer') {
            container.classList.remove('hidden');
            positionField.disabled = false;
        } else {
            container.classList.add('hidden');
            positionField.value = '';
            positionField.disabled = true;
            resetTransferState();
        }
    }

    function updatePositionTransferState() {
        const positionField = document.getElementById('editOfficerPosition');
        const transferInput = document.getElementById('transferPosition');
        const notice = document.getElementById('positionTransferNotice');
        const noticeText = document.getElementById('positionTransferText');
        const saveButton = document.getElementById('saveMemberBtn');

        if (!positionField || !transferInput || !notice || !noticeText || !saveButton) {
            return;
        }

        if (currentRole !== 'officer') {
            resetTransferState();
            return;
        }

        const selectedPosition = positionField.value;

        if (!selectedPosition) {
            resetTransferState();
            return;
        }

        const holder = officerPositionHolders[selectedPosition];

        if (!holder) {
            resetTransferState();
            return;
        }

        if (Number(holder.member_profile_id) === Number(currentMemberProfileId)) {
            resetTransferState();
            return;
        }

        transferRequired = true;
        transferInput.value = '1';

        const positionName = officerPositionLabels[selectedPosition] || 'Officer position';

        noticeText.textContent = positionName + ' is currently assigned to ' + holder.name + '.';

        notice.classList.remove('hidden');

        saveButton.textContent = 'Transfer Position';
        saveButton.className =
            'bg-amber-600 text-white px-5 py-2 rounded-md text-[11px] hover:bg-amber-700 transition';
    }

    function resetTransferState() {
        transferRequired = false;

        const transferInput = document.getElementById('transferPosition');
        const notice = document.getElementById('positionTransferNotice');
        const saveButton = document.getElementById('saveMemberBtn');

        if (transferInput) {
            transferInput.value = '0';
        }

        if (notice) {
            notice.classList.add('hidden');
        }

        if (saveButton) {
            saveButton.textContent = 'Save Changes';
            saveButton.className =
                'bg-[#123f5e] text-white px-5 py-2 rounded-md text-[11px] hover:bg-[#0f3650] transition';
        }
    }

    document.getElementById('editMemberForm')?.addEventListener('submit', function(event) {
        if (!transferRequired) {
            return;
        }

        const positionField = document.getElementById('editOfficerPosition');
        const holder = officerPositionHolders[positionField.value];
        const positionName = officerPositionLabels[positionField.value] || 'officer position';

        const confirmed = window.confirm(
            positionName +
            ' is currently assigned to ' +
            holder.name +
            '.\n\nTransfer this position to the selected member?\n\n' +
            holder.name +
            ' will become a regular Member.'
        );

        if (!confirmed) {
            event.preventDefault();
        }
    });

    function updateSuspendButton() {
        const btn = document.getElementById('toggleSuspendBtn');

        if (currentStatus === 'suspended') {
            btn.textContent = 'Unsuspend Account';
            btn.className =
                'w-full border rounded-md px-3 py-2 text-[12px] bg-green-50 text-green-700 border-green-300 hover:bg-green-100 transition';
        } else {
            btn.textContent = 'Suspend Account';
            btn.className =
                'w-full border rounded-md px-3 py-2 text-[12px] bg-red-50 text-red-700 border-red-300 hover:bg-red-100 transition';
        }
    }

    function toggleSuspendStatus() {
        if (currentStatus === 'suspended') {
            currentStatus = currentRole === 'applicant' ? 'pending' : 'active';
        } else {
            currentStatus = 'suspended';
        }

        document.getElementById('editStatus').value = currentStatus;

        updateSuspendButton();
    }

    function closeEditMemberModal() {
        const modal = document.getElementById('editMemberModal');

        modal.classList.remove('flex');
        modal.classList.add('hidden');

        document.body.classList.remove('overflow-hidden');

        resetTransferState();
    }

    document.addEventListener('click', function(event) {
        const modal = document.getElementById('editMemberModal');

        if (modal && event.target === modal) {
            closeEditMemberModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key !== 'Escape') {
            return;
        }

        const modal = document.getElementById('editMemberModal');

        if (modal && modal.classList.contains('flex')) {
            closeEditMemberModal();
        }
    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/partials/edit-member-modal.blade.php ENDPATH**/ ?>