<div id="memberModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-3">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-[430px] max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="flex justify-between items-center px-4 py-3 border-b">

            <h2 class="text-[17px] font-bold text-gray-800">

                Member Details

            </h2>

            <button onclick="closeMemberModal()" class="text-red-500 text-2xl leading-none">

                ×

            </button>

        </div>

        <div class="p-3">

            <!-- PROFILE -->

            <div class="flex justify-between items-start">

                <div class="flex gap-2">

                    <div
                        class="w-9 h-9 rounded-full bg-[#123f5e] text-white flex items-center justify-center font-bold text-xs">

                        <span id="memberInitials">

                            RL

                        </span>

                    </div>

                    <div>

                        <h3 id="memberName" class="text-[15px] font-bold text-gray-800">

                        </h3>

                        <span id="memberRole"
                            class="inline-block text-[9px] px-2 py-[1px] bg-blue-100 text-blue-700 rounded mt-1">

                        </span>

                        <p id="memberStudentNumber" class="text-[10px] text-gray-500 mt-1">

                        </p>

                        <p id="memberMembershipId" class="text-[10px] text-gray-500">

                        </p>

                    </div>

                </div>

                <span id="memberStatus"
                    class="px-2 py-[1px] rounded text-[9px] font-medium bg-green-100 text-green-700">

                    Active

                </span>

            </div>


            <!-- PERSONAL -->

            <div class="border rounded-lg mt-3 overflow-hidden">

                <div class="bg-[#d9e2e8] px-3 py-1 border-b">

                    <p class="text-[9px] uppercase font-medium">

                        Personal Information

                    </p>

                </div>

                <div class="px-3 py-1.5 border-b flex justify-between text-[11px]">

                    <span>Email</span>
                    <span id="memberEmail"></span>

                </div>

                <div class="px-3 py-1.5 border-b flex justify-between text-[11px]">

                    <span>Mobile</span>
                    <span id="memberPhone"></span>

                </div>

                <div class="px-3 py-1.5 flex justify-between text-[11px]">

                    <span>Facebook</span>

                    <span id="memberFacebook" class="truncate max-w-[150px] text-right">

                    </span>

                </div>

            </div>


            <!-- EMERGENCY -->

            <div class="border rounded-lg mt-2 overflow-hidden">

                <div class="bg-red-100 px-3 py-1 border-b">

                    <p class="text-[9px] uppercase font-medium text-red-700">

                        Emergency Contact

                    </p>

                </div>

                <div class="px-3 py-1.5 border-b flex justify-between text-[11px]">

                    <span>Guardian</span>
                    <span id="memberGuardian"></span>

                </div>

                <div class="px-3 py-1.5 border-b flex justify-between text-[11px]">

                    <span>Contact</span>
                    <span id="memberGuardianNumber"></span>

                </div>

                <div class="px-3 py-1.5 flex justify-between text-[11px]">

                    <span>Address</span>

                    <span id="memberAddress" class="text-right max-w-[150px]">

                    </span>

                </div>

            </div>


            <!-- ACADEMIC -->

            <div class="border rounded-lg mt-2 overflow-hidden">

                <div class="bg-[#d9e2e8] px-3 py-1 border-b">

                    <p class="text-[9px] uppercase font-medium">

                        Academic Information

                    </p>

                </div>

                <div class="px-3 py-1.5 border-b flex justify-between text-[11px]">

                    <span>Program</span>
                    <span id="memberCourse"></span>

                </div>

                <div class="px-3 py-1.5 border-b flex justify-between text-[11px]">

                    <span>Year</span>
                    <span id="memberYear"></span>

                </div>

                <div class="px-3 py-1.5 flex justify-between text-[11px]">

                    <span>Section</span>
                    <span id="memberSection"></span>

                </div>

            </div>


            <!-- REGISTRATION -->

            <div class="border rounded-lg mt-2 overflow-hidden">

                <div class="bg-[#d9e2e8] px-3 py-1 border-b">

                    <p class="text-[9px] uppercase font-medium">

                        Registration Info

                    </p>

                </div>

                <div class="px-3 py-1.5 flex justify-between text-[11px]">

                    <span>Date Registered</span>
                    <span id="memberCreatedAt"></span>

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

        document.getElementById('memberRole').textContent =
            role.charAt(0).toUpperCase() + role.slice(1);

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
