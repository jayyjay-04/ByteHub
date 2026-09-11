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

                    <button type="submit"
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


    /*
    |--------------------------------------------------------------------------
    | Open Edit Member Modal
    |--------------------------------------------------------------------------
    */

    function openEditMemberModal(
        id,
        firstName,
        middleName,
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

        /*
        |--------------------------------------------------------------------------
        | Form Action
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('editMemberForm')
            .action = '/admin/members/' + id;


        /*
        |--------------------------------------------------------------------------
        | Current Role
        |--------------------------------------------------------------------------
        */

        const roleField =
            document.getElementById('editRole');

        if (roleField) {

            roleField.value = role;

            currentRole = role;

            roleField.disabled = false;

            roleField.onchange = function() {

                currentRole = this.value;

                updateOfficerPositionVisibility();

            };

        }


        /*
        |--------------------------------------------------------------------------
        | Current Officer Position
        |--------------------------------------------------------------------------
        */

        const officerPositionField =
            document.getElementById('editOfficerPosition');

        if (officerPositionField) {

            officerPositionField.value =
                officerPosition || '';

        }


        /*
        |--------------------------------------------------------------------------
        | Show / Hide Officer Position
        |--------------------------------------------------------------------------
        */

        updateOfficerPositionVisibility();


        /*
        |--------------------------------------------------------------------------
        | Current Status
        |--------------------------------------------------------------------------
        */

        currentStatus = status;

        document
            .getElementById('editStatus')
            .value = status;


        updateSuspendButton();


        /*
        |--------------------------------------------------------------------------
        | Open Modal
        |--------------------------------------------------------------------------
        */

        const modal =
            document.getElementById('editMemberModal');

        modal.classList.remove('hidden');

        modal.classList.add('flex');

        document.body.classList.add('overflow-hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Officer Position Visibility
    |--------------------------------------------------------------------------
    */

    function updateOfficerPositionVisibility() {

        const container =
            document.getElementById('officerPositionContainer');

        const positionField =
            document.getElementById('editOfficerPosition');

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

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Suspend / Unsuspend
    |--------------------------------------------------------------------------
    */

    function updateSuspendButton() {

        const btn =
            document.getElementById('toggleSuspendBtn');


        if (currentStatus === 'suspended') {

            btn.textContent =
                'Unsuspend Account';

            btn.className =
                'w-full border rounded-md px-3 py-2 text-[12px] bg-green-50 text-green-700 border-green-300 hover:bg-green-100 transition';

        } else {

            btn.textContent =
                'Suspend Account';

            btn.className =
                'w-full border rounded-md px-3 py-2 text-[12px] bg-red-50 text-red-700 border-red-300 hover:bg-red-100 transition';

        }

    }


    function toggleSuspendStatus() {

        if (currentStatus === 'suspended') {

            currentStatus =
                currentRole === 'applicant' ?
                'pending' :
                'active';

        } else {

            currentStatus =
                'suspended';

        }


        document
            .getElementById('editStatus')
            .value = currentStatus;


        updateSuspendButton();

    }


    /*
    |--------------------------------------------------------------------------
    | Close Modal
    |--------------------------------------------------------------------------
    */

    function closeEditMemberModal() {

        const modal =
            document.getElementById('editMemberModal');

        modal.classList.remove('flex');

        modal.classList.add('hidden');

        document.body.classList.remove('overflow-hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Close When Clicking Outside
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function(event) {

        const modal =
            document.getElementById('editMemberModal');

        if (
            modal &&
            event.target === modal
        ) {

            closeEditMemberModal();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Escape Key
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function(event) {

        if (event.key !== 'Escape') {

            return;

        }


        const modal =
            document.getElementById('editMemberModal');

        if (
            modal &&
            modal.classList.contains('flex')
        ) {

            closeEditMemberModal();

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/partials/edit-member-modal.blade.php ENDPATH**/ ?>