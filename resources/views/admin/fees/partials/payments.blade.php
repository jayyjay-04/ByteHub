{{-- ========================================================= --}}
{{-- PAYMENT RECORDS SECTION --}}
{{-- ========================================================= --}}

<div id="paymentsSection" class="overflow-hidden">

    @php
        $tab = request('tab', 'payments');
    @endphp

    <div class="bg-white rounded-lg border">

        <div class="flex items-center">

            <a href="{{ route('admin.fees.index', ['tab' => 'payments']) }}"
                class="px-5 py-3 text-sm font-medium
            {{ $tab == 'payments' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-600 hover:text-[#123f5e]' }}">
                Fee Payments
            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'expenses']) }}"
                class="px-5 py-3 text-sm font-medium
            {{ $tab == 'expenses' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-600 hover:text-[#123f5e]' }}">
                Expenses
            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'qr']) }}"
                class="px-5 py-3 text-sm font-medium
            {{ $tab == 'qr' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-600 hover:text-[#123f5e]' }}">
                Change Payment QR
            </a>

        </div>

    </div>

    <div class="bg-white border rounded-lg overflow-hidden">

        {{-- Header --}}
        <div class="p-3 border-b">

            <h2 class="font-semibold text-sm text-gray-800">
                Fee Records
            </h2>

            <p class="text-xs text-gray-500 mt-1">
                View and manage all recorded payments.
            </p>

        </div>

        {{-- Filters --}}
        <div class="p-4 border-b flex flex-wrap items-center justify-between gap-3">

            <form method="GET" class="flex flex-wrap items-center gap-2">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search member..."
                    class="h-10 w-64 border rounded-lg px-3 text-sm">

                <select name="type" class="h-10 w-36 border rounded-lg px-3 text-sm">

                    <option value="">All Type</option>
                    <option value="membership">Membership Fee</option>
                    <option value="event">Event Fee</option>
                    <option value="merchandise">Merchandise Fee</option>

                </select>

                <select name="status" class="h-10 w-36 border rounded-lg px-3 text-sm">

                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>

                </select>

            </form>

            <button class="h-10 px-4 border border-[#133A50] rounded-lg text-[#133A50] font-medium text-sm">

                Export Report

            </button>

        </div>

        {{-- Table Container --}}
        <div class="p-4">

            <div class="w-[95%] mx-auto border border-[#133A50] rounded-xl overflow-hidden flex flex-col h-[430px]">

                {{-- Fixed Header --}}
                <div class="flex-shrink-0">

                    <table class="w-full text-xs table-fixed">

                        <thead>

                            <tr>

                                <th class="w-[24%] px-4 py-3 text-left border-b border-[#133A50]">
                                    Member
                                </th>

                                <th class="w-[18%] px-4 py-3 text-left border-b border-[#133A50]">
                                    Fee Type
                                </th>

                                <th class="w-[12%] px-4 py-3 text-left border-b border-[#133A50]">
                                    Amount
                                </th>

                                <th class="w-[20%] px-4 py-3 text-left border-b border-[#133A50]">
                                    Date Submitted
                                </th>

                                <th class="w-[12%] px-4 py-3 text-left border-b border-[#133A50]">
                                    Status
                                </th>

                                <th class="w-[14%] px-4 py-3 text-center border-b border-[#133A50]">
                                    Actions
                                </th>

                            </tr>

                        </thead>

                    </table>

                </div>

                {{-- Scrollable Body --}}
                <div class="flex-1 overflow-y-auto">

                    <table class="w-full text-xs table-fixed">

                        <tbody>

                            @forelse($payments as $payment)
                                <tr class="hover:bg-slate-50">

                                    <td class="w-[24%] px-4 py-3 border-b border-[#133A50]">

                                        <div class="font-medium text-[11px]">

                                            {{ $payment->user->memberProfile->first_name ?? '' }}
                                            {{ $payment->user->memberProfile->last_name ?? '' }}

                                        </div>

                                        <div class="text-[10px] text-gray-500">

                                            {{ $payment->user->memberProfile->student_number ?? 'N/A' }}

                                        </div>

                                    </td>

                                    <td class="w-[18%] px-4 py-3 border-b border-[#133A50]">

                                        Membership Fee

                                    </td>

                                    <td class="w-[12%] px-4 py-3 border-b border-[#133A50]">

                                        ₱{{ number_format($payment->amount, 2) }}

                                    </td>

                                    <td class="w-[20%] px-4 py-3 border-b border-[#133A50]">

                                        {{ $payment->created_at->format('F d, Y') }}

                                    </td>

                                    <td class="w-[12%] px-4 py-3 border-b border-[#133A50]">

                                        @if ($payment->payment_status === 'pending')
                                            <span class="px-2 py-1 text-[10px] rounded bg-yellow-100 text-yellow-700">

                                                Pending

                                            </span>
                                        @elseif($payment->payment_status === 'approved')
                                            <span class="px-2 py-1 text-[10px] rounded bg-green-100 text-green-700">

                                                Verified

                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-[10px] rounded bg-red-100 text-red-700">

                                                Rejected

                                            </span>
                                        @endif

                                    </td>

                                    <td class="w-[14%] px-4 py-3 border-b border-[#133A50]">

                                        <div class="relative">

                                            <div class="flex items-center justify-center gap-2">

                                                <button
                                                    onclick="openPaymentModal(
                                                '{{ $payment->id }}',
                                                '{{ $payment->user->memberProfile->first_name }} {{ $payment->user->memberProfile->last_name }}',
                                                '{{ $payment->amount }}',
                                                '{{ $payment->payment_status }}',
                                                '{{ $payment->created_at->format('M d, Y h:i A') }}',
                                                '{{ asset('storage/' . $payment->proof_of_payment) }}'
                                            )"
                                                    class="h-7 min-w-[60px] border border-[#133A50] rounded bg-white text-[11px] hover:bg-gray-50">

                                                    View

                                                </button>

                                                <button onclick="toggleMenu({{ $payment->id }})"
                                                    class="w-7 h-7 flex items-center justify-center text-sm">

                                                    ⋮

                                                </button>

                                            </div>

                                            <div id="menu-{{ $payment->id }}"
                                                class="hidden absolute right-0 top-8 w-44 bg-white border rounded-lg shadow-lg z-50">

                                                <button type="button"
                                                    onclick="openEditModal(
                                                '{{ $payment->id }}',
                                                '{{ $payment->amount }}',
                                                '{{ $payment->payment_status }}',
                                                '{{ $payment->remarks }}'
                                            )"
                                                    class="block w-full text-left px-4 py-2 hover:bg-gray-100">

                                                    Edit Details

                                                </button>

                                                <a href="{{ asset('storage/' . $payment->proof_of_payment) }}" download
                                                    class="block px-4 py-2 hover:bg-gray-100">

                                                    Download Receipt

                                                </a>

                                                <form action="{{ route('admin.fees.destroy', $payment) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Delete this payment record?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">

                                                        Delete Record

                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">

                                        No payment records found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <div id="paymentModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

            <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl">

                <div class="flex items-center justify-between border-b p-5">

                    <h2 class="text-xl font-bold">
                        Payment Review
                    </h2>

                    <button onclick="closePaymentModal()" class="text-gray-500 hover:text-gray-700 text-xl">
                        ×
                    </button>

                </div>

                <div class="p-6">

                    <div class="grid grid-cols-2 gap-4 mb-6">

                        <div>

                            <p class="text-sm text-gray-500">
                                Member
                            </p>

                            <p id="modalName" class="font-medium">
                            </p>

                        </div>

                        <div>

                            <p class="text-sm text-gray-500">
                                Amount
                            </p>

                            <p id="modalAmount" class="font-medium">
                            </p>

                        </div>

                        <div>

                            <p class="text-sm text-gray-500">
                                Payment Date
                            </p>

                            <p id="modalDate" class="font-medium">
                            </p>

                        </div>

                        <div>

                            <p class="text-sm text-gray-500">
                                Status
                            </p>

                            <p id="modalStatus" class="font-medium">
                            </p>

                        </div>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500 mb-2">
                            Proof of Payment
                        </p>

                        <img id="modalProof" src=""
                            class="w-48 border rounded cursor-pointer hover:opacity-90" onclick="openImagePreview()">

                        <p class="text-xs text-gray-500 mt-2">
                            Click image to enlarge
                        </p>

                    </div>

                    <div class="flex gap-3 mt-8">

                        <form id="approveForm" method="POST">
                            @csrf

                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg">
                                Approve
                            </button>

                        </form>

                        <form id="rejectForm" method="POST">
                            @csrf

                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">
                                Reject
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>


        <div id="imagePreviewModal"
            class="hidden fixed inset-0 bg-black/80 z-[60] flex items-center justify-center p-4">

            <button onclick="closeImagePreview()" class="absolute top-5 right-5 text-white text-4xl">
                ×
            </button>

            <img id="previewImage" src="" class="max-w-[90vw] max-h-[90vh] rounded-lg">

        </div>

        <div id="editModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

            <div class="bg-white rounded-xl shadow-lg w-full max-w-lg">

                <div class="flex items-center justify-between border-b p-5">

                    <h2 class="text-xl font-bold">
                        Edit Payment
                    </h2>

                    <button type="button" onclick="closeEditModal()" class="text-xl">
                        ×
                    </button>

                </div>

                <form id="editForm" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="p-6 space-y-4">

                        <div>

                            <label class="block text-sm font-medium mb-1">
                                Amount
                            </label>

                            <input type="number" step="0.01" name="amount" id="editAmount"
                                class="w-full border rounded-lg px-3 py-2">

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-1">
                                Status
                            </label>

                            <select name="payment_status" id="editStatus" class="w-full border rounded-lg px-3 py-2">

                                <option value="pending">
                                    Pending
                                </option>

                                <option value="approved">
                                    Approved
                                </option>

                                <option value="rejected">
                                    Rejected
                                </option>

                            </select>

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-1">
                                Remarks
                            </label>

                            <textarea name="remarks" id="editRemarks" rows="3" class="w-full border rounded-lg px-3 py-2"></textarea>

                        </div>

                    </div>

                    <div class="flex gap-3 p-6 border-t">

                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                            Save Changes
                        </button>

                        <button type="button" onclick="closeEditModal()" class="px-4 py-2 border rounded-lg">
                            Cancel
                        </button>

                    </div>

                </form>

            </div>

        </div>

        <script>
            function showTab(tab) {

                const paymentsSection = document.getElementById('paymentsSection');
                const expensesSection = document.getElementById('expensesSection');
                const qrSection = document.getElementById('qrSection');

                if (paymentsSection) paymentsSection.classList.add('hidden');
                if (expensesSection) expensesSection.classList.add('hidden');
                if (qrSection) qrSection.classList.add('hidden');

                document.querySelectorAll('.tab-btn').forEach(button => {

                    button.classList.remove(
                        'border-b-2',
                        'border-[#123f5e]',
                        'text-[#123f5e]',
                        'font-semibold'
                    );

                    button.classList.add(
                        'text-gray-600'
                    );

                });

                if (tab === 'payments') {

                    if (paymentsSection) {
                        paymentsSection.classList.remove('hidden');
                    }

                    const btn = document.getElementById('paymentsTab');

                    if (btn) {

                        btn.classList.remove('text-gray-600');

                        btn.classList.add(
                            'border-b-2',
                            'border-[#123f5e]',
                            'text-[#123f5e]',
                            'font-semibold'
                        );

                    }

                }

                if (tab === 'expenses') {

                    if (expensesSection) {
                        expensesSection.classList.remove('hidden');
                    }

                    const btn = document.getElementById('expensesTab');

                    if (btn) {

                        btn.classList.remove('text-gray-600');

                        btn.classList.add(
                            'border-b-2',
                            'border-[#123f5e]',
                            'text-[#123f5e]',
                            'font-semibold'
                        );

                    }

                }

                if (tab === 'qr') {

                    if (qrSection) {
                        qrSection.classList.remove('hidden');
                    }

                    const btn = document.getElementById('qrTab');

                    if (btn) {

                        btn.classList.remove('text-gray-600');

                        btn.classList.add(
                            'border-b-2',
                            'border-[#123f5e]',
                            'text-[#123f5e]',
                            'font-semibold'
                        );

                    }

                }

                const url = new URL(window.location);

                url.searchParams.set('tab', tab);

                window.history.replaceState({}, '', url);
            }

            document.addEventListener('DOMContentLoaded', function() {

                const params = new URLSearchParams(window.location.search);

                const activeTab = params.get('tab');

                if (activeTab === 'expenses') {

                    showTab('expenses');

                } else if (activeTab === 'qr') {

                    showTab('qr');

                } else {

                    showTab('payments');

                }

            });
        </script>
