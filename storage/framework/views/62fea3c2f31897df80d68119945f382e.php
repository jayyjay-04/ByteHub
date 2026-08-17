<div id="editMemberModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-3">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-[760px]">

        <!-- HEADER -->
        <div class="flex justify-between items-start px-4 py-3">

            <div>

                <h2 class="text-[18px] font-bold text-gray-800">

                    Edit Member Information

                </h2>

                <p class="text-[11px] text-gray-500 mt-0.5">

                    View member information and manage account settings.

                </p>

            </div>

            <button onclick="closeEditMemberModal()" class="text-red-500 text-2xl leading-none">

                ×

            </button>

        </div>

        <!-- FORM -->
        <form id="editMemberForm" method="POST">

            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="px-4 pb-4">

                <!-- MEMBER INFORMATION -->
                <div class="border-t border-[#cfd9e5] pt-3">

                    <h3 class="font-semibold text-[13px] text-gray-800 mb-2">

                        Member Information

                    </h3>

                    <div class="grid grid-cols-2 gap-x-4 gap-y-2.5">

                        <!-- FIRST NAME -->
                        <div>

                            <label class="block text-[11px] mb-1">

                                First Name

                            </label>

                            <input id="editFirstName" name="first_name" readonly
                                class="w-full bg-gray-100 border rounded-md px-3 py-1 text-[12px] cursor-not-allowed">

                        </div>

                        <!-- MIDDLE NAME -->
                        <div>

                            <label class="block text-[11px] mb-1">

                                Middle Name

                            </label>

                            <input id="editMiddleName" name="middle_name"
                                class="w-full bg-gray-100 border rounded-md px-3 py-1 text-[12px] cursor-not-allowed">

                        </div>

                        <!-- LAST NAME -->
                        <div>

                            <label class="block text-[11px] mb-1">

                                Last Name

                            </label>

                            <input id="editLastName" name="last_name"
                                class="w-full bg-gray-100 border rounded-md px-3 py-1 text-[12px] cursor-not-allowed">

                        </div>

                        <!-- STUDENT NUMBER -->
                        <div>

                            <label class="block text-[11px] mb-1">

                                Student Number

                            </label>

                            <input id="editStudentNumber" name="student_number" readonly
                                class="w-full bg-gray-100 border rounded-md px-3 py-1 text-[12px] cursor-not-allowed">

                        </div>

                        <!-- MOBILE -->
                        <div>

                            <label class="block text-[11px] mb-1">

                                Mobile Number

                            </label>

                            <input id="editMobileNumber" name="mobile_number" maxlength="11"
                                class="w-full bg-gray-100 border rounded-md px-3 py-1 text-[12px] cursor-not-allowed">

                        </div>

                        <!-- FACEBOOK -->
                        <div>

                            <label class="block text-[11px] mb-1">

                                Facebook Link

                            </label>

                            <input id="editFacebookLink" name="facebook_link"
                                class="w-full bg-gray-100 border rounded-md px-3 py-1 text-[12px] cursor-not-allowed">

                        </div>

                        <!-- PROGRAM -->
                        <div>

                            <label class="block text-[11px] mb-1">

                                Program

                            </label>

                            <input id="editCourse" name="course"
                                class="w-full bg-gray-100 border rounded-md px-3 py-1 text-[12px] cursor-not-allowed">

                        </div>

                        <!-- YEAR LEVEL -->
                        <div>

                            <label class="block text-[11px] mb-1">

                                Year Level

                            </label>

                            <select id="editYearLevel" name="year_level" disabled
                                class="w-full bg-gray-100 border rounded-md px-3 py-1 text-[12px] cursor-not-allowed">

                                <option>1st Year</option>
                                <option>2nd Year</option>
                                <option>3rd Year</option>
                                <option>4th Year</option>

                            </select>

                        </div>

                        <!-- SECTION -->
                        <div>

                            <label class="block text-[11px] mb-1">

                                Section

                            </label>

                            <input id="editSection" name="section"
                                class="w-full bg-gray-100 border rounded-md px-3 py-1 text-[12px] cursor-not-allowed">

                        </div>

                    </div>

                </div>

                <!-- MEMBER SETTINGS -->
                <div class="border-t border-[#cfd9e5] mt-5 pt-3">

                    <h3 class="font-semibold text-[13px] text-gray-800 mb-2">

                        Member Settings

                    </h3>

                    <div class="grid grid-cols-2 gap-4">

                        <!-- ROLE -->
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <div>

                                <label class="block text-[11px] mb-1">

                                    Position

                                </label>

                                <select id="editRole" name="role"
                                    class="w-full border rounded-md px-3 py-1 text-[12px]">

                                    <option value="admin">

                                        Admin

                                    </option>

                                    <option value="officer">

                                        Officer

                                    </option>

                                    <option value="member">

                                        Member

                                    </option>

                                    <option value="applicant">

                                        Applicant

                                    </option>

                                </select>

                            </div>
                        <?php endif; ?>

                        <div>

                            <label class="block text-[11px] mb-1">

                                Account Status

                            </label>

                            <button type="button" id="toggleSuspendBtn" onclick="toggleSuspendStatus()"
                                class="w-full border rounded-md px-3 py-1 text-[12px] bg-red-50 text-red-700 border-red-300 hover:bg-red-100 transition">

                                Suspend Account

                            </button>

                            <input type="hidden" id="editStatus" name="status">

                        </div>

                    </div>

                    <!-- SAVE BUTTON -->
                    <div class="flex justify-end mt-4">

                        <button type="submit" class="bg-[#123f5e] text-white px-5 py-1.5 rounded-md text-[11px]">

                            Save Changes

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>


<script>
    document
        .getElementById('editMobileNumber')
        .addEventListener('input', function() {

            this.value = this.value.replace(/\D/g, '');

            if (this.value.length > 11) {

                this.value = this.value.slice(0, 11);

            }

        });


    let currentStatus = 'active';
    let currentRole = 'member';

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
        role

    ) {

        document
            .getElementById('editMemberForm')
            .action = '/admin/members/' + id;

        document.getElementById('editFirstName').value = firstName;
        document.getElementById('editMiddleName').value = middleName;
        document.getElementById('editLastName').value = lastName;
        document.getElementById('editStudentNumber').value = studentNumber;
        document.getElementById('editMobileNumber').value = mobileNumber;
        document.getElementById('editFacebookLink').value = facebookLink;
        document.getElementById('editCourse').value = course;
        document.getElementById('editYearLevel').value = yearLevel;
        document.getElementById('editSection').value = section;

        const roleField = document.getElementById('editRole');

        if (roleField) {

            roleField.value = role;

            currentRole = role;

            roleField.disabled = (status === 'suspended');

            roleField.onchange = function() {

                currentRole = this.value;

            };

        }

        currentStatus = status;

        document.getElementById('editStatus').value = status;

        updateSuspendButton();

        document
            .getElementById('editMemberModal')
            .classList.remove('hidden');

    }

    function updateSuspendButton() {

        const btn = document.getElementById('toggleSuspendBtn');

        if (currentStatus === 'suspended') {

            btn.textContent = 'Unsuspend Account';

            btn.className =
                'w-full border rounded-md px-3 py-1 text-[12px] bg-green-50 text-green-700 border-green-300 hover:bg-green-100 transition';

        } else {

            btn.textContent = 'Suspend Account';

            btn.className =
                'w-full border rounded-md px-3 py-1 text-[12px] bg-red-50 text-red-700 border-red-300 hover:bg-red-100 transition';

        }

    }

    function toggleSuspendStatus() {

        if (currentStatus === 'suspended') {

            currentStatus = currentRole === 'applicant' ?
                'pending' :
                'active';

        } else {

            currentStatus = 'suspended';

        }

        document.getElementById('editStatus').value = currentStatus;

        updateSuspendButton();

    }

    function closeEditMemberModal() {

        document
            .getElementById('editMemberModal')
            .classList.add('hidden');

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/partials/edit-member-modal.blade.php ENDPATH**/ ?>