{{-- ========================================================= --}}
{{-- EXPENSE MANAGEMENT SECTION --}}
{{-- ========================================================= --}}

{{-- Header --}}

@php
    $tab = request('tab', 'payments');
@endphp

<div class="bg-white rounded-lg border overflow-hidden">

    {{-- Tabs --}}
    <div class="border-b">

        <div class="flex items-center">

            <a href="{{ route('admin.fees.index', ['tab' => 'payments']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'payments' ? 'border-b-2 border-[#133A50] text-[#133A50]' : 'text-gray-600' }}">

                Fee Payments

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'expenses']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'expenses' ? 'border-b-2 border-[#133A50] text-[#133A50]' : 'text-gray-600' }}">

                Expenses

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'qr']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'qr' ? 'border-b-2 border-[#133A50] text-[#133A50]' : 'text-gray-600' }}">

                Change Payment QR

            </a>

        </div>

    </div>

    {{-- Title --}}
    <div class="px-5 pt-4">

        <h2 class="text-2xl font-bold text-gray-800">
            Fee Records
        </h2>

        <p class="text-sm text-gray-500">
            View and manage all recorded payments.
        </p>

    </div>

    {{-- Filters --}}
    <div class="px-5 py-4 flex flex-wrap items-center gap-3">

        <input type="text" name="search" placeholder="Search expenses..."
            class="h-10 w-64 border rounded-lg px-3 text-sm">

        <select name="category" class="h-10 w-40 border rounded-lg px-3 text-sm">

            <option value="">
                All Category
            </option>

            <option value="Event">
                Event
            </option>

            <option value="Equipment">
                Equipment
            </option>

            <option value="Marketing">
                Marketing
            </option>

            <option value="Transportation">
                Transportation
            </option>

            <option value="Food">
                Food
            </option>

            <option value="Printing">
                Printing
            </option>

            <option value="Miscellaneous">
                Miscellaneous
            </option>

        </select>

        <select name="status" class="h-10 w-36 border rounded-lg px-3 text-sm">

            <option value="">
                All Status
            </option>

            <option value="approved">
                Approved
            </option>

            <option value="pending">
                Pending
            </option>

            <option value="rejected">
                Rejected
            </option>

        </select>

        <input type="date" class="h-10 border rounded-lg px-3 text-sm">

        <input type="date" class="h-10 border rounded-lg px-3 text-sm">

        <button type="button" onclick="document.getElementById('addExpenseModal').classList.remove('hidden')"
            class="ml-auto h-10 px-5 bg-[#133A50] text-white rounded-lg text-sm">

            + Add Expenses

        </button>

    </div>

    {{-- Table --}}
    <div class="px-5">

        <div class="border border-[#133A50] rounded-xl overflow-hidden">

            <table class="w-full table-fixed text-xs">

                <thead>

                    <tr>

                        <th class="w-[16%] px-3 py-3 text-left border-b border-[#133A50]">
                            Date
                        </th>

                        <th class="w-[24%] px-3 py-3 text-left border-b border-[#133A50]">
                            Description
                        </th>

                        <th class="w-[14%] px-3 py-3 text-left border-b border-[#133A50]">
                            Category
                        </th>

                        <th class="w-[14%] px-3 py-3 text-left border-b border-[#133A50]">
                            Amount
                        </th>

                        <th class="w-[18%] px-3 py-3 text-left border-b border-[#133A50]">
                            Recorded By
                        </th>

                        <th class="w-[12%] px-3 py-3 text-left border-b border-[#133A50]">
                            Status
                        </th>

                        <th class="w-[12%] px-3 py-3 text-center border-b border-[#133A50]">
                            Actions
                        </th>

                    </tr>

                </thead>

            </table>

            <div class="h-[360px] overflow-y-auto">

                <table class="w-full table-fixed text-xs">

                    <tbody>

                        @forelse($expenses as $expense)
                            <tr>

                                <td class="w-[16%] px-3 py-3 border-b border-[#133A50]">
                                    {{ \Carbon\Carbon::parse($expense->expense_date)->format('F d, Y') }}
                                </td>

                                <td class="w-[24%] px-3 py-3 border-b border-[#133A50]">
                                    {{ $expense->description }}
                                </td>

                                <td class="w-[14%] px-3 py-3 border-b border-[#133A50]">
                                    {{ $expense->category }}
                                </td>

                                <td class="w-[14%] px-3 py-3 border-b border-[#133A50]">
                                    ₱{{ number_format($expense->amount, 2) }}
                                </td>

                                <td class="w-[18%] px-3 py-3 border-b border-[#133A50]">
                                    {{ $expense->creator->profile->first_name ?? '' }}
                                    {{ $expense->creator->profile->last_name ?? '' }}
                                </td>

                                <td class="w-[12%] px-3 py-3 border-b border-[#133A50]">

                                    @if ($expense->status == 'approved')
                                        <span class="px-2 py-1 text-[10px] rounded bg-green-100 text-green-700">
                                            Approved
                                        </span>
                                    @elseif($expense->status == 'pending')
                                        <span class="px-2 py-1 text-[10px] rounded bg-yellow-100 text-yellow-700">
                                            Pending
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-[10px] rounded bg-red-100 text-red-700">
                                            Rejected
                                        </span>
                                    @endif

                                </td>

                                <td class="w-[12%] px-3 py-3 border-b border-[#133A50]">

                                    <div class="flex items-center justify-center gap-2">

                                        <button
                                            class="h-7 min-w-[60px] border border-[#133A50] rounded bg-white text-[11px]">

                                            View

                                        </button>

                                        <button
                                            class="w-7 h-7 flex items-center justify-center rounded hover:bg-gray-100">

                                            ⋮

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-8 text-gray-500 border-b border-[#133A50]">

                                    No expenses found.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Export --}}
    <div class="p-5 flex justify-end">

        <a href="{{ route('admin.expenses.export') }}"
            class="px-4 py-2 border border-[#133A50] rounded-lg text-[#133A50] text-sm font-medium">

            Export Report

        </a>

    </div>

</div>


{{-- ========================================================= --}}
{{-- ADD EXPENSE MODAL --}}
{{-- ========================================================= --}}

<div id="addExpenseModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg">

        <div class="flex items-center justify-between border-b p-5">

            <h2 class="text-xl font-bold">
                Add Expense
            </h2>

            <button type="button" onclick="document.getElementById('addExpenseModal').classList.add('hidden')"
                class="text-xl">
                ×
            </button>

        </div>

        <form action="{{ route('admin.expenses.store') }}" method="POST">

            @csrf

            <div class="p-6 space-y-4">

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Expense Title
                    </label>

                    <input type="text" name="title" class="w-full border rounded-lg px-3 py-2" required>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Category
                    </label>

                    <select name="category" class="w-full border rounded-lg px-3 py-2" required>

                        <option value="">
                            Select Category
                        </option>

                        <option value="Event">
                            Event
                        </option>

                        <option value="Equipment">
                            Equipment
                        </option>

                        <option value="Marketing">
                            Marketing
                        </option>

                        <option value="Transportation">
                            Transportation
                        </option>

                        <option value="Food">
                            Food & Refreshments
                        </option>

                        <option value="Printing">
                            Printing
                        </option>

                        <option value="Miscellaneous">
                            Miscellaneous
                        </option>

                    </select>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Amount
                    </label>

                    <input type="number" step="0.01" name="amount" class="w-full border rounded-lg px-3 py-2"
                        required>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Expense Date
                    </label>

                    <input type="date" name="expense_date" class="w-full border rounded-lg px-3 py-2" required>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Description
                    </label>

                    <textarea name="description" rows="1" class="w-full border rounded-lg px-3 py-2"></textarea>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Status
                    </label>

                    <select name="status" class="w-full border rounded-lg px-3 py-2">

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

            </div>

            <div class="p-6 border-t flex gap-3">

                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">
                    Save Expense
                </button>

                <button type="button" onclick="document.getElementById('addExpenseModal').classList.add('hidden')"
                    class="px-4 py-2 border rounded-lg">
                    Cancel
                </button>

            </div>

        </form>

    </div>

</div>

{{-- ========================================================= --}}
{{-- EDIT EXPENSE MODAL --}}
{{-- ========================================================= --}}

<div id="editExpenseModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg">

        <div class="flex items-center justify-between border-b p-5">

            <h2 class="text-xl font-bold">
                Edit Expense
            </h2>

            <button type="button" onclick="closeExpenseEditModal()" class="text-xl">
                ×
            </button>

        </div>

        <form id="editExpenseForm" method="POST">

            @csrf
            @method('PUT')

            <div class="p-6 space-y-4">

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Expense Title
                    </label>

                    <input type="text" id="expenseTitle" name="title"
                        class="w-full border rounded-lg px-3 py-2" required>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Category
                    </label>

                    <select name="category" class="w-full border rounded-lg px-3 py-2" required>

                        <option value="">
                            Select Category
                        </option>

                        <option value="Event">
                            Event
                        </option>

                        <option value="Equipment">
                            Equipment
                        </option>

                        <option value="Marketing">
                            Marketing
                        </option>

                        <option value="Transportation">
                            Transportation
                        </option>

                        <option value="Food">
                            Food & Refreshments
                        </option>

                        <option value="Printing">
                            Printing
                        </option>

                        <option value="Miscellaneous">
                            Miscellaneous
                        </option>

                    </select>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Amount
                    </label>

                    <input type="number" step="0.01" id="expenseAmount" name="amount"
                        class="w-full border rounded-lg px-3 py-2" required>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Expense Date
                    </label>

                    <input type="date" name="expense_date" class="w-full border rounded-lg px-3 py-2" required>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Description
                    </label>

                    <textarea id="expenseDescription" name="description" rows="3" class="w-full border rounded-lg px-3 py-2"></textarea>

                </div>

                <div>

                    <label class="block text-sm font-medium mb-1">
                        Status
                    </label>

                    <select name="status" class="w-full border rounded-lg px-3 py-2">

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

            </div>

            <div class="p-6 border-t flex gap-3">

                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                    Save Changes
                </button>

                <button type="button" onclick="closeExpenseEditModal()" class="px-4 py-2 border rounded-lg">
                    Cancel
                </button>

            </div>

        </form>

    </div>

</div>

{{-- ========================================================= --}}
{{-- EXPENSE JAVASCRIPT --}}
{{-- ========================================================= --}}

<script>
    function openExpenseEditModal(
        id,
        title,
        amount,
        description
    ) {

        document.getElementById('expenseTitle').value =
            title;

        document.getElementById('expenseAmount').value =
            amount;

        document.getElementById('expenseDescription').value =
            description ?? '';

        document.getElementById('editExpenseForm').action =
            '/admin/expenses/' + id;

        document.getElementById('editExpenseModal')
            .classList.remove('hidden');

    }

    function closeExpenseEditModal() {

        document.getElementById('editExpenseModal')
            .classList.add('hidden');

    }
</script>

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
