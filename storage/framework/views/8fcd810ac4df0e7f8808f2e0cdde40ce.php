<div id="memberModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-[980px]">
        <!-- HEADER -->
        <div class="px-6 py-4 border-b">

            <div class="flex justify-between items-center">

                <h2 class="text-xl font-semibold text-gray-800">

                    Member Details

                </h2>

                <button onclick="closeMemberModal()" class="text-red-500 text-2xl leading-none">

                    ×

                </button>

            </div>

        </div>

        <div class="p-6">

            <!-- TOP PROFILE -->
            <div class="flex items-start gap-4 mb-6">

                <!-- Avatar -->
                <div
                    class="w-12 h-12 rounded-full bg-[#123f5e] text-white flex items-center justify-center font-bold flex-shrink-0">

                    <span id="memberInitials">

                        RL

                    </span>

                </div>

                <!-- Info -->
                <div class="flex-1">

                    <!-- Name + Status -->
                    <div class="flex items-center gap-3">

                        <h3 id="memberName" class="text-lg font-semibold text-gray-800">

                        </h3>

                        <span id="memberStatus" class="px-3 py-1 rounded text-xs font-medium">

                        </span>

                    </div>

                    <!-- Role -->
                    <div class="mt-1">

                        <span id="memberRole" class="inline-block px-2 py-[2px] rounded text-[10px] font-medium">

                        </span>

                    </div>

                    <!-- Student Number -->
                    <p id="memberStudentNumber" class="text-xs text-gray-500 mt-2">

                    </p>

                    <!-- Membership ID -->
                    <p id="memberMembershipId" class="text-xs text-gray-500">

                    </p>

                </div>

            </div>

            <!-- 2 COLUMN GRID -->
            <div class="grid grid-cols-2 gap-6">

                <!-- LEFT COLUMN -->
                <div class="space-y-4">

                    <!-- PERSONAL -->
                    <div class="border rounded-lg overflow-hidden">

                        <div class="bg-[#d9e2e8] px-3 py-2 border-b">

                            <p class="text-[10px] uppercase font-medium">

                                Personal Information

                            </p>

                        </div>

                        <div class="text-sm">

                            <div class="px-3 py-2 border-b flex justify-between">

                                <span>Email</span>
                                <span id="memberEmail"></span>

                            </div>

                            <div class="px-3 py-2 border-b flex justify-between">

                                <span>Mobile</span>
                                <span id="memberPhone"></span>

                            </div>

                            <div class="px-3 py-2 flex justify-between">

                                <span>Facebook</span>

                                <span id="memberFacebook" class="max-w-[220px] truncate text-right"></span>

                            </div>

                        </div>

                    </div>

                    <!-- EMERGENCY -->
                    <div class="border rounded-lg overflow-hidden">

                        <div class="bg-red-100 px-3 py-2 border-b">

                            <p class="text-[10px] uppercase font-medium text-red-700">

                                Emergency Contact Information

                            </p>

                        </div>

                        <div class="text-sm">

                            <div class="px-3 py-2 border-b flex justify-between">

                                <span>Guardian</span>
                                <span id="memberGuardian"></span>

                            </div>

                            <div class="px-3 py-2 border-b flex justify-between">

                                <span>Contact</span>
                                <span id="memberGuardianNumber"></span>

                            </div>

                            <div class="px-3 py-2 flex justify-between">

                                <span>Address</span>

                                <span id="memberAddress" class="max-w-[220px] text-right"></span>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- RIGHT COLUMN -->
                <div class="space-y-4">

                    <!-- ACADEMIC -->
                    <div class="border rounded-lg overflow-hidden">

                        <div class="bg-[#d9e2e8] px-3 py-2 border-b">

                            <p class="text-[10px] uppercase font-medium">

                                Academic Information

                            </p>

                        </div>

                        <div class="text-sm">

                            <div class="px-3 py-2 border-b flex justify-between">

                                <span>Program</span>
                                <span id="memberCourse"></span>

                            </div>

                            <div class="px-3 py-2 border-b flex justify-between">

                                <span>Year Level</span>
                                <span id="memberYear"></span>

                            </div>

                            <div class="px-3 py-2 flex justify-between">

                                <span>Section</span>
                                <span id="memberSection"></span>

                            </div>

                        </div>

                    </div>

                    <!-- REGISTRATION -->
                    <div class="border rounded-lg overflow-hidden">

                        <div class="bg-[#d9e2e8] px-3 py-2 border-b">

                            <p class="text-[10px] uppercase font-medium">

                                Registration Information

                            </p>

                        </div>

                        <div class="text-sm">

                            <div class="px-3 py-2 flex justify-between">

                                <span>Date Registered</span>
                                <span id="memberCreatedAt"></span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script>
    function openMemberModal(
        name,
        studentNumber,
        email,
        phone,
        facebook,
        guardian,
        guardianNumber,
        address,
        course,
        year,
        section,
        role,
        officerPosition,
        status,
        createdAt,
        membershipId
    ) {

        document
            .getElementById('memberModal')
            .classList.remove('hidden');

        document.getElementById('memberName').textContent = name;

        document.getElementById('memberStudentNumber').textContent =
            "Student Number: " + studentNumber;

        document.getElementById('memberMembershipId').textContent =
            "Membership ID: " + membershipId;

        document.getElementById('memberEmail').textContent = email;

        document.getElementById('memberPhone').textContent = phone;

        document.getElementById('memberFacebook').textContent = facebook;

        document.getElementById('memberGuardian').textContent = guardian;

        document.getElementById('memberGuardianNumber').textContent =
            guardianNumber;

        document.getElementById('memberAddress').textContent = address;

        document.getElementById('memberCourse').textContent = course;

        document.getElementById('memberYear').textContent = year;

        document.getElementById('memberSection').textContent = section;

        document.getElementById('memberCreatedAt').textContent = createdAt;

        let roleBadge = document.getElementById('memberRole');

        roleBadge.className =
            "inline-block px-2 py-[2px] rounded text-[10px] font-medium";

        if (role === 'admin') {

            roleBadge.textContent = 'Admin';

            roleBadge.classList.add(
                'bg-blue-100',
                'text-blue-700'
            );

        } else if (role === 'officer') {

            const positionLabels = {
                president: 'President',
                vice_president_internal: 'VP Internal',
                secretary: 'Secretary',
                treasurer: 'Treasurer',
                pro: 'PRO'
            };

            const positionLabel =
                positionLabels[officerPosition] ?? 'Officer';

            roleBadge.textContent = 'Officer - ' + positionLabel;

            roleBadge.classList.add(
                'bg-purple-100',
                'text-purple-700'
            );

        } else if (role === 'member') {

            roleBadge.textContent = 'Member';

            roleBadge.classList.add(
                'bg-green-100',
                'text-green-700'
            );

        } else if (role === 'applicant') {

            roleBadge.textContent = 'Applicant';

            roleBadge.classList.add(
                'bg-yellow-100',
                'text-yellow-700'
            );

        } else {

            roleBadge.textContent =
                role.charAt(0).toUpperCase() + role.slice(1);

            roleBadge.classList.add(
                'bg-gray-100',
                'text-gray-700'
            );

        }

        const initials = name
            .split(' ')
            .map(word => word[0])
            .slice(0, 2)
            .join('');

        document.getElementById('memberInitials').textContent = initials;

        let statusBadge = document.getElementById('memberStatus');

        statusBadge.textContent =
            status.charAt(0).toUpperCase() + status.slice(1);

        statusBadge.className =
            "px-3 py-[2px] rounded text-[11px] font-medium";

        if (status === 'active') {

            statusBadge.classList.add(
                'bg-green-100',
                'text-green-700'
            );

        } else if (status === 'pending') {

            statusBadge.classList.add(
                'bg-yellow-100',
                'text-yellow-700'
            );

        } else if (status === 'suspended') {

            statusBadge.classList.add(
                'bg-red-100',
                'text-red-700'
            );

        } else {

            statusBadge.classList.add(
                'bg-gray-100',
                'text-gray-700'
            );

        }

    }


    function closeMemberModal() {

        document
            .getElementById('memberModal')
            .classList.add('hidden');

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/partials/view-member-modal.blade.php ENDPATH**/ ?>