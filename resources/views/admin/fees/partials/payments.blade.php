{{-- ========================================================= --}}
{{-- PAYMENT RECORDS SECTION --}}
{{-- ========================================================= --}}

<div class="bg-white rounded-xl shadow border h-full flex flex-col overflow-hidden">

    @php
        $tab = request('tab', 'payments');
    @endphp

    <!-- TABS -->

    <div class="border-b flex-shrink-0">

        <div class="flex items-center">

            <a href="{{ route('admin.fees.index', ['tab' => 'fees']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'fees' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Create Fee

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'payments']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'payments' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Fee Payments

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'expenses']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'expenses' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Expenses

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'qr']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'qr' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Change Payment QR

            </a>

        </div>

    </div>


    <!-- HEADER -->

    <div class="p-4 border-b flex-shrink-0">

        <h2 class="font-semibold text-sm text-gray-800">

            Payment Records

        </h2>

        <p class="text-xs text-gray-500 mt-1">

            Review and manage all submitted membership payments.

        </p>

    </div>


    <!-- FILTERS -->

    <div class="p-4 border-b flex-shrink-0">

        <form method="GET">

            <input type="hidden" name="tab" value="payments">

            <div class="flex flex-wrap items-center gap-3">

                <!-- SEARCH -->

                <div class="relative">

                    <img src="{{ asset('Images/event-mngt-imgs/search (1).png') }}" alt="Search"
                        class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search member..."
                        class="h-10 w-64 border rounded-lg pl-11 pr-4 text-sm">

                </div>


                <!-- TYPE -->

                <select name="type" class="h-10 w-40 border rounded-lg px-3 text-sm">

                    <option value="" {{ request('type') == '' ? 'selected' : '' }}>

                        All Type

                    </option>

                    <option value="membership" {{ request('type') == 'membership' ? 'selected' : '' }}>

                        Membership Fee

                    </option>

                    <option value="event" {{ request('type') == 'event' ? 'selected' : '' }}>

                        Event Fee

                    </option>

                    <option value="merchandise" {{ request('type') == 'merchandise' ? 'selected' : '' }}>

                        Merchandise Fee

                    </option>

                </select>


                <!-- STATUS -->

                <select name="status" class="h-10 w-36 border rounded-lg px-3 text-sm">

                    <option value="" {{ request('status') == '' ? 'selected' : '' }}>

                        All Status

                    </option>

                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>

                        Pending

                    </option>

                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>

                        Verified

                    </option>

                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>

                        Rejected

                    </option>

                </select>


                <!-- APPLY -->

                <button type="submit" class="h-10 px-4 bg-[#123f5e] text-white rounded-lg text-sm">

                    Apply

                </button>

                <!-- EXPORT -->

                <button type="button" onclick="openFeeReportModal()"
                    class="h-10 px-5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm ml-auto">

                    Generate Report

                </button>

            </div>

        </form>

    </div>

    <!-- TABLE -->

    <div class="flex-1 p-4 overflow-hidden">

        <div class="h-[400px] border border-[#133A50] rounded-xl overflow-hidden">

            <div class="h-full overflow-y-auto">

                <table class="w-full text-[12px]">

                    <thead class="sticky top-0 bg-white z-20">

                        <tr class="border-b border-[#133A50]">

                            <th class="px-4 py-3 text-left font-medium">

                                Member

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Fee Type

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Amount

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Date Submitted

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Status

                            </th>

                            <th class="px-4 py-3 text-center font-medium">

                                Actions

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($payments as $payment)
                            <tr class="border-b border-[#d6dde5] hover:bg-gray-50 h-[54px]">

                                <!-- MEMBER -->

                                <td class="px-4 py-3">

                                    <div class="font-medium text-[11px]">

                                        {{ $payment->user->memberProfile->first_name ?? '' }}
                                        {{ $payment->user->memberProfile->last_name ?? '' }}

                                    </div>

                                    <div class="text-[10px] text-gray-500">

                                        {{ $payment->user->memberProfile->student_number ?? 'N/A' }}

                                    </div>

                                </td>


                                <!-- TYPE -->

                                <td class="px-4 py-3">

                                    @switch($payment->fee_type)
                                        @case('membership')
                                            Membership Fee
                                        @break

                                        @case('event')
                                            Event Fee
                                        @break

                                        @case('merchandise')
                                            Merchandise Fee
                                        @break

                                        @default
                                            {{ ucfirst(str_replace('_', ' ', $payment->fee_type)) }}
                                    @endswitch

                                </td>


                                <!-- AMOUNT -->

                                <td class="px-4 py-3">

                                    ₱{{ number_format($payment->amount, 2) }}

                                </td>


                                <!-- DATE -->

                                <td class="px-4 py-3">

                                    {{ $payment->created_at->format('F d, Y') }}

                                </td>


                                <!-- STATUS -->

                                <td class="px-4 py-3">

                                    @if ($payment->payment_status === 'pending')
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-yellow-100 text-yellow-700">

                                            Pending

                                        </span>
                                    @elseif($payment->payment_status === 'approved')
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-green-100 text-green-700">

                                            Verified

                                        </span>
                                    @else
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-red-100 text-red-700">

                                            Rejected

                                        </span>
                                    @endif

                                </td>


                                <!-- ACTIONS -->

                                <td class="px-4 py-3">

                                    <div class="relative">

                                        <div class="flex items-center justify-center gap-2">

                                            <button
                                                onclick="openPaymentModal(
'{{ $payment->id }}',
'{{ $payment->user?->memberProfile?->first_name ?? 'Unknown' }} {{ $payment->user?->memberProfile?->last_name ?? '' }}',
'{{ $payment->fee_type }}',
'{{ $payment->payment_title }}',
'{{ $payment->amount }}',
'{{ $payment->payment_method }}',
'{{ $payment->reference_number }}',
'{{ $payment->created_at->format('M d, Y h:i A') }}',
'{{ $payment->approved_at ? $payment->approved_at->format('M d, Y h:i A') : '' }}',
'{{ $payment->approver?->username ?? '' }}',
'{{ $payment->proof_of_payment ? Storage::disk(config('filesystems.default'))->url($payment->proof_of_payment) : '' }}'
)"
                                                class="h-7 px-3 border border-[#133A50] rounded text-[11px] hover:bg-gray-50">

                                                View

                                            </button>


                                            <button onclick="toggleMenu({{ $payment->id }})"
                                                class="w-7 h-7 flex items-center justify-center text-sm">

                                                ⋮

                                            </button>

                                        </div>


                                        <div id="menu-{{ $payment->id }}"
                                            class="hidden absolute right-0 mt-2 w-44 bg-white border rounded-lg shadow-lg z-50">

                                            <button type="button"
                                                onclick="openEditModal(
    '{{ $payment->id }}',
    '{{ $payment->amount }}',
    '{{ $payment->fee_type }}',
    '{{ $payment->user?->memberProfile?->first_name ?? 'Unknown' }} {{ $payment->user?->memberProfile?->last_name ?? '' }}',
'{{ $payment->user?->memberProfile?->student_number ?? 'N/A' }}',
'{{ $payment->user?->memberProfile?->membership_id ?? 'Not Assigned' }}',
'{{ $payment->approver?->memberProfile?->first_name ?? 'N/A' }} {{ $payment->approver?->memberProfile?->last_name ?? '' }}',
    '{{ $payment->approver->memberProfile->first_name ?? 'N/A' }} {{ $payment->approver->memberProfile->last_name ?? '' }}',
    '{{ $payment->approved_at ? \Carbon\Carbon::parse($payment->approved_at)->format('F d, Y') : 'N/A' }}',
    '{{ $payment->updated_at->format('F d, Y h:i A') }}'
)"
                                                class="block w-full text-left px-4 py-2 text-xs hover:bg-gray-100">

                                                Edit Details

                                            </button>


                                            @if ($payment->proof_of_payment)
                                                <a href="{{ Storage::disk(config('filesystems.default'))->url($payment->proof_of_payment) }}"
                                                    download class="block px-4 py-2 text-xs hover:bg-gray-100">
                                                    Download Receipt
                                                </a>
                                            @else
                                                <span class="block px-4 py-2 text-xs text-gray-400">
                                                    No receipt uploaded
                                                </span>
                                            @endif


                                            @if ($payment->payment_status !== 'approved')
                                                <form action="{{ route('admin.fees.destroy', $payment) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Delete this payment record?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="block w-full text-left px-4 py-2 text-xs text-red-600 hover:bg-gray-100">

                                                        Delete Record

                                                    </button>

                                                </form>
                                            @endif

                                        </div>

                                    </div>

                                </td>

                            </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="py-10 text-center text-gray-500">

                                        No payment records found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <script>
        function toggleMenu(id) {

            const menu =
                document.getElementById('menu-' + id);

            document
                .querySelectorAll('[id^="menu-"]')
                .forEach(item => {

                    if (item !== menu) {

                        item.classList.add('hidden');

                    }

                });

            menu.classList.toggle('hidden');

        }


        document.addEventListener('click', function(event) {

            if (!event.target.closest('.relative')) {

                document
                    .querySelectorAll('[id^="menu-"]')
                    .forEach(menu => {

                        menu.classList.add('hidden');

                    });

            }

        });
    </script>

    <script>
        function openFeeReportModal() {

            document
                .getElementById('feeReportModal')
                .classList.remove('hidden');

        }

        function closeFeeReportModal() {

            document
                .getElementById('feeReportModal')
                .classList.add('hidden');

        }
    </script>
