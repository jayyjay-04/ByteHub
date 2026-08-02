<div class="bg-white border border-[#133A50] rounded-xl overflow-hidden h-[408px]">

    <div class="h-full overflow-y-auto">

        <table class="w-full text-[12px]">

            <thead class="sticky top-0 bg-white z-20">

                <tr class="border-b border-[#133A50]">

                    <th class="px-3 py-3 text-left font-medium">
                        Name
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Email
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Student ID
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Year Level
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Section
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Role
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Status
                    </th>

                    <th class="px-3 py-3 text-center font-medium">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach ($members as $member)
                    <tr class="border-b border-[#d6dde5] hover:bg-gray-50 h-[52px]">

                        <!-- NAME -->

                        <td class="px-3 py-3">

                            {{ $member->first_name }}
                            {{ $member->last_name }}

                        </td>

                        <!-- EMAIL -->

                        <td class="px-3 py-3 text-gray-600 text-[11px]">

                            {{ $member->user->email }}

                        </td>

                        <!-- STUDENT ID -->

                        <td class="px-3 py-3">

                            {{ $member->student_number }}

                        </td>

                        <!-- YEAR -->

                        <td class="px-3 py-3">

                            {{ $member->year_level }}

                        </td>

                        <!-- SECTION -->

                        <td class="px-3 py-3">

                            {{ $member->section }}

                        </td>

                        <!-- ROLE -->

                        <td class="px-3 py-3">

                            @switch($member->user->role)
                                @case('admin')
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-blue-100 text-blue-700">

                                        Admin

                                    </span>
                                @break

                                @case('officer')
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-purple-100 text-purple-700">

                                        Officer

                                    </span>
                                @break

                                @case('member')
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-green-100 text-green-700">

                                        Member

                                    </span>
                                @break

                                @case('applicant')
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-yellow-100 text-yellow-700">

                                        Applicant

                                    </span>
                                @break
                            @endswitch

                        </td>

                        <!-- STATUS -->

                        <td class="px-3 py-3">

                            @switch($member->user->status)
                                @case('active')
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-green-100 text-green-700">

                                        Active

                                    </span>
                                @break

                                @case('pending')
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-yellow-100 text-yellow-700">

                                        Pending

                                    </span>
                                @break

                                @case('suspended')
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-red-100 text-red-700">

                                        Suspended

                                    </span>
                                @break

                                @case('expired')
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-gray-200 text-gray-700">

                                        Expired

                                    </span>
                                @break
                            @endswitch

                        </td>

                        <!-- ACTIONS -->

                        <td class="px-3 py-3">

                            @php

                                $restricted =
                                    auth()->user()->role === 'officer' &&
                                    in_array($member->user->role, ['admin', 'officer']);

                            @endphp

                            <div class="flex items-center justify-center gap-2">

                                <!-- VIEW ALWAYS ALLOWED -->

                                <button
                                    onclick="openMemberModal(
@js($member->first_name . ' ' . $member->last_name),
@js($member->student_number),
'{{ $member->user->email }}',
'{{ $member->mobile_number ?? 'N/A' }}',
'{{ $member->facebook_link ?? 'N/A' }}',
'{{ $member->emergencyContact->guardian_name ?? 'N/A' }}',
'{{ $member->emergencyContact->contact_number ?? 'N/A' }}',
@js($member->emergencyContact ? $member->emergencyContact->street_address . ', ' . $member->emergencyContact->barangay . ', ' . $member->emergencyContact->city . ', ' . $member->emergencyContact->province : 'N/A'),
'{{ $member->course ?? 'N/A' }}',
'{{ $member->year_level ?? 'N/A' }}',
'{{ $member->section ?? 'N/A' }}',
'{{ $member->user->role }}',
'{{ $member->user->status }}',
'{{ $member->created_at->format('F d, Y h:i A') }}',
'{{ $member->membership_id ?? 'Not Assigned Yet' }}'
)"
                                    class="hover:opacity-80 transition">

                                    <img src="{{ asset('Images/member-mngt-imgs/view.png') }}"
                                        class="w-4 h-4 object-contain">

                                </button>


                                @if (!$restricted)
                                    <!-- EDIT -->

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

                                        <img src="{{ asset('Images/member-mngt-imgs/pencil.png') }}"
                                            class="w-4 h-4 object-contain">

                                    </button>


                                    <!-- MENU -->

                                    <div class="relative">

                                        <button onclick="toggleMemberMenu({{ $member->id }})"
                                            class="hover:opacity-80 transition">

                                            <img src="{{ asset('Images/member-mngt-imgs/dots.png') }}"
                                                class="w-4 h-4 object-contain">

                                        </button>

                                        <div id="member-menu-{{ $member->id }}"
                                            class="hidden absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg z-50">

                                            {{-- APPROVE APPLICANT --}}

                                            @if ($member->user->role === 'applicant' && $member->user->status === 'pending')
                                                <form action="{{ route('admin.members.approve', $member->id) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="block w-full text-left px-3 py-2 text-xs text-green-600 hover:bg-gray-100">

                                                        Approve Applicant

                                                    </button>

                                                </form>
                                            @endif


                                            {{-- SUSPEND ACCOUNT --}}

                                            @if ($member->user->status === 'active')
                                                <form action="{{ route('admin.members.suspend', $member->id) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="block w-full text-left px-3 py-2 text-xs text-yellow-600 hover:bg-gray-100">

                                                        Suspend Account

                                                    </button>

                                                </form>
                                            @endif


                                            {{-- ACTIVATE ACCOUNT --}}

                                            @if ($member->user->status === 'suspended')
                                                <form action="{{ route('admin.members.activate', $member->id) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="block w-full text-left px-3 py-2 text-xs text-blue-600 hover:bg-gray-100">

                                                        Activate Account

                                                    </button>

                                                </form>
                                            @endif


                                            {{-- DELETE USER --}}

                                            <form action="{{ route('admin.members.destroy', $member->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Archive this user? The account can still be restored or permanently deleted later.')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="block w-full text-left px-3 py-2 text-xs text-red-600 hover:bg-gray-100">

                                                    Archive User

                                                </button>

                                            </form>

                                        </div>

                                    </div>
                                @else
                                    <!-- LOCKED FOR OFFICERS -->

                                    <div class="opacity-30 cursor-not-allowed">

                                        <img src="{{ asset('Images/member-mngt-imgs/lock.png') }}"
                                            class="w-4 h-4 object-contain">

                                    </div>
                                @endif

                            </div>

                        </td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>

</div>


<script>
    function toggleMemberMenu(memberId) {

        document
            .querySelectorAll('[id^="member-menu-"]')
            .forEach(menu => {

                if (menu.id !== 'member-menu-' + memberId) {

                    menu.classList.add('hidden');

                }

            });

        document
            .getElementById('member-menu-' + memberId)
            .classList.toggle('hidden');

    }


    document.addEventListener('click', function(event) {

        if (!event.target.closest('.relative')) {

            document
                .querySelectorAll('[id^="member-menu-"]')
                .forEach(menu => {

                    menu.classList.add('hidden');

                });

        }

    });
</script>
