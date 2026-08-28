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
                    @php

                        /*
                        |--------------------------------------------------------------------------
                        | Officer Restrictions
                        |--------------------------------------------------------------------------
                        */

                        $restricted =
                            auth()->user()->role === 'officer' && in_array($member->user->role, ['admin', 'officer']);

                        /*
                        |--------------------------------------------------------------------------
                        | Latest Payment
                        |--------------------------------------------------------------------------
                        */

                        $latestPayment = $member->user->payments->sortByDesc('created_at')->first();

                        /*
                        |--------------------------------------------------------------------------
                        | Applicant Payment
                        |--------------------------------------------------------------------------
                        */

                        $hasApplicantPayment =
                            $member->user->role === 'applicant' && $member->user->payments->isNotEmpty();

                    @endphp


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


                        <!-- YEAR LEVEL -->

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

                            <div class="flex items-center justify-center gap-4">


                                <!-- VIEW DETAILS -->

                                <button type="button"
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
                                    class="flex items-center justify-center transition hover:opacity-70"
                                    title="View Details" aria-label="View Details">

                                    <img src="{{ asset('Images/member-mngt-imgs/view.png') }}" alt="View Details"
                                        class="w-5 h-5 object-contain">

                                </button>


                                <!-- MANAGE MEMBERS -->

                                @if (!$restricted)
                                    <button type="button"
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
                                        class="flex items-center justify-center transition hover:opacity-70"
                                        title="Manage Members" aria-label="Manage Members">

                                        <img src="{{ asset('Images/member-mngt-imgs/mem_profile_settings.png') }}"
                                            alt="Manage Members" class="w-5 h-5 object-contain">

                                    </button>
                                @endif


                                <!-- ARCHIVE -->

                                @if (!$restricted)
                                    <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST"
                                        class="flex items-center"
                                        onsubmit="return confirm('Archive this user? The account can still be restored or permanently deleted later.')">

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit"
                                            class="flex items-center justify-center transition hover:opacity-70"
                                            title="Archive" aria-label="Archive">

                                            <img src="{{ asset('Images/member-mngt-imgs/Archive.png') }}"
                                                alt="Archive" class="w-5 h-5 object-contain">

                                        </button>

                                    </form>
                                @endif


                                <!-- VIEW PAYMENT / RECEIPT SHORTCUT -->

                                @if ($hasApplicantPayment && $latestPayment)
                                    @php

                                        $proofUrl = null;

                                        if ($latestPayment->proof_of_payment) {
                                            $proofUrl = \Illuminate\Support\Facades\Storage::disk(
                                                config('filesystems.default'),
                                            )->url($latestPayment->proof_of_payment);
                                        }

                                    @endphp


                                    <button type="button"
                                        onclick='openPaymentModal(
                                            @json($latestPayment->id),
                                            @json(($member->first_name ?? 'Unknown') . ' ' . ($member->last_name ?? '')),
                                            @json($latestPayment->fee_type),
                                            @json($latestPayment->payment_title),
                                            @json($latestPayment->amount),
                                            @json($latestPayment->payment_method),
                                            @json($latestPayment->reference_number),
                                            @json($latestPayment->created_at ? $latestPayment->created_at->format('M d, Y h:i A') : ''),
                                            @json($latestPayment->approved_at ? $latestPayment->approved_at->format('M d, Y h:i A') : ''),
                                            @json($latestPayment->approver?->username ?? ''),
                                            @json($proofUrl)
                                        )'
                                        class="flex items-center justify-center transition hover:opacity-70"
                                        title="View Receipt" aria-label="View Receipt">

                                        <img src="{{ asset('Images/member-mngt-imgs/payment_shortcut.png') }}"
                                            alt="View Receipt" class="w-5 h-5 object-contain">

                                    </button>
                                @endif


                            </div>

                        </td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>

</div>
