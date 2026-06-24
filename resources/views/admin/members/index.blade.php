@extends('layouts.dashboard')

@section('page-title', 'Members Management')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <div class="space-y-4">

        <div>

            <h1 class="text-4xl font-bold text-gray-900">
                Members Management
            </h1>

            <p class="text-gray-500 mt-1">
                View, search, and manage all users.
            </p>

        </div>

        <div class="bg-white border rounded-xl p-4 shadow-sm">

            <form method="GET">

                <div class="flex flex-wrap items-center gap-4">

                    <div class="flex-1 min-w-[260px]">

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by name or student ID..." class="w-full h-11 border rounded-lg px-4">

                    </div>

                    <select name="year_level" class="h-11 w-32 border rounded-lg px-3">

                        <option value="">
                            All
                        </option>

                        <option value="1st Year">
                            1st Year
                        </option>

                        <option value="2nd Year">
                            2nd Year
                        </option>

                        <option value="3rd Year">
                            3rd Year
                        </option>

                        <option value="4th Year">
                            4th Year
                        </option>

                    </select>

                    <select name="section" class="h-11 w-28 border rounded-lg px-3">

                        <option value="">
                            All
                        </option>

                        <option value="A">
                            A
                        </option>

                        <option value="B">
                            B
                        </option>

                        <option value="C">
                            C
                        </option>

                        <option value="D">
                            D
                        </option>

                    </select>

                    <select name="role" class="h-11 w-32 border rounded-lg px-3">

                        <option value="">
                            All
                        </option>

                        <option value="admin">
                            Admin
                        </option>

                        <option value="officer">
                            Officer
                        </option>

                        <option value="member">
                            Member
                        </option>

                    </select>

                    <select name="status" class="h-11 w-32 border rounded-lg px-3">

                        <option value="">
                            All
                        </option>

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

                    <button type="submit" class="h-11 px-5 bg-[#123f5e] text-white rounded-lg">

                        Apply Filters

                    </button>

                </div>

            </form>

        </div>

        <div class="bg-white border border-[#133A50] rounded-xl overflow-hidden">

            <table class="w-full">

                <thead>

                    <tr class="border-b border-[#133A50]">

                        <th class="px-4 py-4 text-left">
                            Name
                        </th>

                        <th class="px-4 py-4 text-left">
                            Email
                        </th>

                        <th class="px-4 py-4 text-left">
                            Student ID
                        </th>

                        <th class="px-4 py-4 text-left">
                            Year Level
                        </th>

                        <th class="px-4 py-4 text-left">
                            Section
                        </th>

                        <th class="px-4 py-4 text-left">
                            Role
                        </th>

                        <th class="px-4 py-4 text-left">
                            Status
                        </th>

                        <th class="px-4 py-4 text-center">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($members as $member)
                        <tr class="border-b border-[#133A50]">

                            <td class="px-4 py-4">

                                {{ $member->first_name }}
                                {{ $member->last_name }}

                            </td>

                            <td class="px-4 py-4">

                                {{ $member->user->email }}

                            </td>

                            <td class="px-4 py-4">

                                {{ $member->student_number }}

                            </td>

                            <td class="px-4 py-4">

                                {{ $member->year_level }}

                            </td>

                            <td class="px-4 py-4">

                                {{ $member->section }}

                            </td>

                            <td class="px-4 py-4">

                                @switch($member->user->role)
                                    @case('admin')
                                        <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">

                                            Admin

                                        </span>
                                    @break

                                    @case('officer')
                                        <span class="px-2 py-1 text-xs rounded bg-purple-100 text-purple-700">

                                            Officer

                                        </span>
                                    @break

                                    @case('member')
                                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">

                                            Member

                                        </span>
                                    @break

                                    @case('applicant')
                                        <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">

                                            Applicant

                                        </span>
                                    @break
                                @endswitch

                            </td>

                            <td class="px-4 py-4">

                                @switch($member->user->status)
                                    @case('active')
                                        <span class="px-3 py-1 text-xs rounded bg-green-100 text-green-700">
                                            Active
                                        </span>
                                    @break

                                    @case('pending')
                                        <span class="px-3 py-1 text-xs rounded bg-yellow-100 text-yellow-700">
                                            Pending
                                        </span>
                                    @break

                                    @case('suspended')
                                        <span class="px-3 py-1 text-xs rounded bg-red-100 text-red-700">
                                            Suspended
                                        </span>
                                    @break

                                    @case('expired')
                                        <span class="px-3 py-1 text-xs rounded bg-gray-200 text-gray-700">
                                            Expired
                                        </span>
                                    @break
                                @endswitch

                            </td>

                            <td class="px-4 py-4">

                                <div class="flex items-center justify-center gap-3">

                                    <!-- View -->
                                    <button
                                        onclick="openMemberModal(
'{{ $member->first_name }} {{ $member->last_name }}',
'{{ $member->student_number }}',
'{{ $member->user->email }}',
'{{ $member->mobile_number ?? 'N/A' }}',
'{{ $member->facebook_link ?? 'N/A' }}',
'{{ $member->emergencyContact->guardian_name ?? 'N/A' }}',
'{{ $member->emergencyContact->contact_number ?? 'N/A' }}',
'{{ $member->emergencyContact->address ?? 'N/A' }}',
'{{ $member->course ?? 'N/A' }}',
'{{ $member->year_level ?? 'N/A' }}',
'{{ $member->section ?? 'N/A' }}',
'{{ $member->user->role }}',
'{{ $member->user->status }}',
'{{ $member->created_at->format('F d, Y h:i A') }}',
'{{ $member->membership_id ?? 'Not Assigned Yet' }}'
)"
                                        class="hover:opacity-80 transition">

                                        <img src="{{ asset('Images/member-mngt-imgs/view.png') }}" alt="View"
                                            class="w-6 h-6 object-contain">

                                    </button>

                                    <!-- Edit -->
                                    <button
                                        onclick="openEditMemberModal(
'{{ $member->id }}',
'{{ $member->first_name }}',
'{{ $member->middle_name }}',
'{{ $member->last_name }}',
'{{ $member->student_number }}',
'{{ $member->mobile_number }}',
'{{ $member->facebook_link }}',
'{{ $member->course }}',
'{{ $member->year_level }}',
'{{ $member->section }}',
'{{ $member->user->status }}',
'{{ $member->user->role }}'
)"
                                        class="hover:opacity-80 transition">

                                        <img src="{{ asset('Images/member-mngt-imgs/pencil.png') }}" alt="Edit"
                                            class="w-5 h-5 object-contain">

                                    </button>

                                    <!-- More Actions -->
                                    <div class="relative">

                                        <button onclick="toggleMemberMenu({{ $member->id }})"
                                            class="hover:opacity-80 transition px-1">

                                            <img src="{{ asset('Images/member-mngt-imgs/dots.png') }}" alt="Menu"
                                                class="w-5 h-5 object-contain">

                                        </button>

                                        <div id="member-menu-{{ $member->id }}"
                                            class="hidden absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg z-50">

                                            <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST"
                                                onsubmit="return confirm('Delete this user permanently?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">

                                                    Delete User

                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

            <div id="editMemberModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

                <div class="bg-white rounded-xl shadow-lg w-full max-w-4xl">

                    <div class="flex items-start justify-between p-6 border-b">

                        <div>

                            <h2 class="text-2xl font-bold text-gray-800">
                                Edit Member Information
                            </h2>

                            <p class="text-sm text-gray-500">
                                Update and manage user role and information.
                            </p>

                        </div>

                        <button onclick="closeEditMemberModal()" class="text-red-500 text-4xl leading-none">

                            ×

                        </button>

                    </div>

                    <form id="editMemberForm" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="p-3 grid grid-cols-2 gap-2">

                            <div>
                                <label class="block text-sm font-medium mb-2">First Name</label>
                                <input id="editFirstName" name="first_name" class="w-full border rounded-lg px-4 py-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Middle Name</label>
                                <input id="editMiddleName" name="middle_name" class="w-full border rounded-lg px-4 py-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Last Name</label>
                                <input id="editLastName" name="last_name" class="w-full border rounded-lg px-4 py-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Student Number</label>
                                <input id="editStudentNumber" name="student_number" readonly
                                    class="w-full bg-gray-100 border rounded-lg px-4 py-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Mobile Number</label>
                                <input id="editMobileNumber" name="mobile_number" maxlength="11"
                                    class="w-full border rounded-lg px-4 py-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Facebook Link</label>
                                <input id="editFacebookLink" name="facebook_link"
                                    class="w-full border rounded-lg px-4 py-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Program</label>
                                <input id="editCourse" name="course" class="w-full border rounded-lg px-4 py-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Year Level</label>
                                <select id="editYearLevel" name="year_level" class="w-full border rounded-lg px-4 py-2">

                                    <option>1st Year</option>
                                    <option>2nd Year</option>
                                    <option>3rd Year</option>
                                    <option>4th Year</option>

                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Section</label>
                                <input id="editSection" name="section" class="w-full border rounded-lg px-4 py-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">
                                    Account Status
                                </label>

                                <select id="editStatus" name="status" class="w-full border rounded-lg px-4 py-2">

                                    <option value="active">Active</option>
                                    <option value="pending">Pending</option>
                                    <option value="suspended">Suspended</option>
                                    <option value="expired">Expired</option>

                                </select>
                            </div>

                            @if (auth()->user()->role === 'admin')
                                <div>

                                    <label class="block text-sm font-medium mb-2">
                                        System Role
                                    </label>

                                    <select id="editRole" name="role" class="w-full border rounded-lg px-4 py-2">

                                        <option value="admin">
                                            Admin
                                        </option>

                                        <option value="officer">
                                            Officer
                                        </option>

                                        <option value="member">
                                            Member
                                        </option>

                                    </select>

                                </div>
                            @elseif (auth()->user()->role === 'officer')
                                <div>

                                    <label class="block text-sm font-medium mb-2">
                                        System Role
                                    </label>

                                    <select id="editRole" name="role" class="w-full border rounded-lg px-4 py-2">

                                        <option value="officer">
                                            Officer
                                        </option>

                                        <option value="member">
                                            Member
                                        </option>

                                    </select>

                                </div>
                            @endif

                            <div class="flex justify-end p-6">

                                <button type="submit" class="bg-[#123f5e] text-white px-8 py-3 rounded-lg">

                                    Save Changes

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <!-- MEMBER DETAILS MODAL -->
            <div id="memberModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

                <div class="bg-white rounded-xl shadow-lg w-full max-w-md max-h-[85vh] overflow-y-auto">

                    <!-- HEADER -->

                    <div class="flex justify-between items-center px-5 py-3 border-b">

                        <h2 class="text-xl font-bold text-gray-800">
                            Member Details
                        </h2>

                        <button onclick="closeMemberModal()" class="text-red-500 text-3xl leading-none">

                            ×

                        </button>

                    </div>

                    <div class="p-4">

                        <!-- PROFILE -->

                        <div class="flex justify-between items-start">

                            <div class="flex gap-3">

                                <div
                                    class="w-11 h-11 rounded-full bg-[#123f5e] text-white flex items-center justify-center font-bold text-sm">

                                    <span id="memberInitials">
                                        RL
                                    </span>

                                </div>

                                <div>

                                    <h3 id="memberName" class="text-lg font-bold text-gray-800">
                                    </h3>

                                    <span id="memberRole"
                                        class="inline-block text-[10px] px-2 py-[2px] bg-blue-100 text-blue-700 rounded mt-1">
                                    </span>

                                    <p id="memberStudentNumber" class="text-xs text-gray-500 mt-2">
                                    </p>

                                    <p id="memberMembershipId" class="text-xs text-gray-500">
                                    </p>

                                </div>

                            </div>

                            <span id="memberStatus"
                                class="px-3 py-[2px] rounded text-[11px] font-medium bg-green-100 text-green-700">

                                Active

                            </span>

                        </div>

                        <!-- PERSONAL -->

                        <div class="border rounded-lg mt-3 overflow-hidden">

                            <div class="bg-[#d9e2e8] px-3 py-1.5 border-b">

                                <p class="text-[10px] uppercase font-medium">
                                    Personal Information
                                </p>

                            </div>

                            <div class="px-3 py-2 border-b flex justify-between text-sm">

                                <span>Email</span>

                                <span id="memberEmail"></span>

                            </div>

                            <div class="px-3 py-2 border-b flex justify-between text-sm">

                                <span>Mobile</span>

                                <span id="memberPhone"></span>

                            </div>

                            <div class="px-3 py-2 flex justify-between text-sm">

                                <span>Facebook</span>

                                <span id="memberFacebook" class="truncate max-w-[180px] text-right">
                                </span>

                            </div>

                        </div>

                        <!-- EMERGENCY -->

                        <div class="border rounded-lg mt-3 overflow-hidden">

                            <div class="bg-red-100 px-3 py-1.5 border-b">

                                <p class="text-[10px] uppercase font-medium text-red-700">

                                    Emergency Contact Information

                                </p>

                            </div>

                            <div class="px-3 py-2 border-b flex justify-between text-sm">

                                <span>Guardian</span>

                                <span id="memberGuardian"></span>

                            </div>

                            <div class="px-3 py-2 border-b flex justify-between text-sm">

                                <span>Contact Number</span>

                                <span id="memberGuardianNumber"></span>

                            </div>

                            <div class="px-3 py-2 flex justify-between text-sm">

                                <span>Address</span>

                                <span id="memberAddress" class="text-right max-w-[180px]">
                                </span>

                            </div>

                        </div>

                        <!-- ACADEMIC -->

                        <div class="border rounded-lg mt-3 overflow-hidden">

                            <div class="bg-[#d9e2e8] px-3 py-1.5 border-b">

                                <p class="text-[10px] uppercase font-medium">

                                    Academic Information

                                </p>

                            </div>

                            <div class="px-3 py-2 border-b flex justify-between text-sm">

                                <span>Program</span>

                                <span id="memberCourse"></span>

                            </div>

                            <div class="px-3 py-2 border-b flex justify-between text-sm">

                                <span>Year Level</span>

                                <span id="memberYear"></span>

                            </div>

                            <div class="px-3 py-2 flex justify-between text-sm">

                                <span>Section</span>

                                <span id="memberSection"></span>

                            </div>

                        </div>

                        <!-- REGISTRATION -->

                        <div class="border rounded-lg mt-3 overflow-hidden">

                            <div class="bg-[#d9e2e8] px-3 py-1.5 border-b">

                                <p class="text-[10px] uppercase font-medium">

                                    Registration Information

                                </p>

                            </div>

                            <div class="px-3 py-2 flex justify-between text-sm">

                                <span>Date Registered</span>

                                <span id="memberCreatedAt"></span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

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
    </script>

    <script>
        function toggleMemberMenu(memberId) {

            document.querySelectorAll('[id^="member-menu-"]').forEach(menu => {

                if (menu.id !== `member-menu-${memberId}`) {

                    menu.classList.add('hidden');

                }

            });

            const menu = document.getElementById(`member-menu-${memberId}`);

            menu.classList.toggle('hidden');
        }

        document.addEventListener('click', function(e) {

            if (!e.target.closest('.relative')) {

                document.querySelectorAll('[id^="member-menu-"]').forEach(menu => {

                    menu.classList.add('hidden');

                });

            }

        });
    </script>

    <script>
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

            document.getElementById('editMemberForm').action =
                '/admin/members/' + id;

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

            document.getElementById('editMemberModal')
                .classList.remove('hidden');
        }

        function closeEditMemberModal() {

            document.getElementById('editMemberModal')
                .classList.add('hidden');
        }
    </script>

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

            document.getElementById('memberModal').classList.remove('hidden');

            document.getElementById('memberName').textContent = name;

            document.getElementById('memberStudentNumber').textContent =
                "Student Number: " + studentNumber;

            document.getElementById('memberMembershipId').textContent =
                "Membership ID: " + membershipId;

            document.getElementById('memberEmail').textContent = email;

            document.getElementById('memberPhone').textContent = phone;

            document.getElementById('memberFacebook').textContent = facebook;

            document.getElementById('memberGuardian').textContent = guardian;

            document.getElementById('memberGuardianNumber').textContent = guardianNumber;

            document.getElementById('memberAddress').textContent = address;

            document.getElementById('memberCourse').textContent = course;

            document.getElementById('memberYear').textContent = year;

            document.getElementById('memberSection').textContent = section;

            document.getElementById('memberCreatedAt').textContent = createdAt;

            document.getElementById('memberRole').textContent =
                role.charAt(0).toUpperCase() + role.slice(1);

            const initials = name.split(' ')
                .map(word => word[0])
                .slice(0, 2)
                .join('');

            document.getElementById('memberInitials').textContent = initials;

            let statusBadge = document.getElementById('memberStatus');

            statusBadge.textContent =
                status.charAt(0).toUpperCase() + status.slice(1);

            statusBadge.className =
                "px-4 py-1 rounded text-xs font-medium";

            if (status === 'active') {
                statusBadge.classList.add('bg-green-100', 'text-green-700');
            } else if (status === 'pending') {
                statusBadge.classList.add('bg-yellow-100', 'text-yellow-700');
            } else if (status === 'suspended') {
                statusBadge.classList.add('bg-red-100', 'text-red-700');
            } else {
                statusBadge.classList.add('bg-gray-100', 'text-gray-700');
            }
        }

        function closeMemberModal() {

            document.getElementById('memberModal')
                .classList.add('hidden');
        }
    </script>

@endsection
