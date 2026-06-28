<div id="editMemberModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-3">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-3xl max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="flex items-start justify-between px-5 py-4 border-b">

            <div>

                <h2 class="text-[20px] font-bold text-gray-800">

                    Edit Member Information

                </h2>

                <p class="text-[12px] text-gray-500 mt-1">

                    Update and manage user information.

                </p>

            </div>

            <button onclick="closeEditMemberModal()" class="text-red-500 text-3xl leading-none">

                ×

            </button>

        </div>


        <!-- FORM -->

        <form id="editMemberForm" method="POST">

            @csrf
            @method('PUT')

            <div class="p-5 grid grid-cols-2 gap-3">

                <!-- FIRST NAME -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        First Name

                    </label>

                    <input id="editFirstName" name="first_name" class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- MIDDLE NAME -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Middle Name

                    </label>

                    <input id="editMiddleName" name="middle_name" class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- LAST NAME -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Last Name

                    </label>

                    <input id="editLastName" name="last_name" class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- STUDENT NUMBER -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Student Number

                    </label>

                    <input id="editStudentNumber" name="student_number" readonly
                        class="w-full bg-gray-100 border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- MOBILE -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Mobile Number

                    </label>

                    <input id="editMobileNumber" name="mobile_number" maxlength="11"
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- FACEBOOK -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Facebook Link

                    </label>

                    <input id="editFacebookLink" name="facebook_link"
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- COURSE -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Program

                    </label>

                    <input id="editCourse" name="course" class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- YEAR -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Year Level

                    </label>

                    <select id="editYearLevel" name="year_level" class="w-full border rounded-lg px-3 py-2 text-sm">

                        <option>1st Year</option>
                        <option>2nd Year</option>
                        <option>3rd Year</option>
                        <option>4th Year</option>

                    </select>

                </div>


                <!-- SECTION -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Section

                    </label>

                    <input id="editSection" name="section" class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>


                <!-- STATUS -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Account Status

                    </label>

                    <select id="editStatus" name="status" class="w-full border rounded-lg px-3 py-2 text-sm">

                        <option value="active">

                            Active

                        </option>

                        <option value="pending">

                            Pending

                        </option>

                        <option value="suspended">

                            Suspended

                        </option>

                        <option value="expired">

                            Expired

                        </option>

                    </select>

                </div>


                <!-- ROLE -->

                @if (auth()->user()->role === 'admin')
                    <div>

                        <label class="block text-xs font-medium mb-1">

                            System Role

                        </label>

                        <select id="editRole" name="role" class="w-full border rounded-lg px-3 py-2 text-sm">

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
                @endif

            </div>


            <!-- FOOTER -->

            <div class="flex justify-end gap-3 px-5 py-4 border-t">

                <button type="button" onclick="closeEditMemberModal()" class="border px-5 py-2 rounded-lg text-sm">

                    Cancel

                </button>

                <button type="submit" class="bg-[#123f5e] text-white px-6 py-2 rounded-lg text-sm">

                    Save Changes

                </button>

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
        document.getElementById('editStatus').value = status;

        const roleField = document.getElementById('editRole');

        if (roleField) {

            roleField.value = role;

        }

        document
            .getElementById('editMemberModal')
            .classList.remove('hidden');

    }


    function closeEditMemberModal() {

        document
            .getElementById('editMemberModal')
            .classList.add('hidden');

    }
</script>
