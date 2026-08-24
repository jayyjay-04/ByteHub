@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp

@php
    $tab = request('tab', 'payments');
@endphp

<div class="bg-white rounded-xl shadow border h-full flex flex-col overflow-hidden">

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

            Expense Records

        </h2>

        <p class="text-xs text-gray-500 mt-1">

            View and manage organization expenses.

        </p>

    </div>


    <!-- FILTERS -->

    <div class="p-4 border-b flex-shrink-0">

        <form method="GET" action="{{ route('admin.fees.index') }}">

            <input type="hidden" name="tab" value="expenses">

            <div class="flex flex-wrap items-center gap-3">

                <!-- SEARCH -->

                <div class="relative">

                    <img src="{{ asset('Images/event-mngt-imgs/search (1).png') }}" alt="Search"
                        class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search expenses..." class="h-10 w-64 border rounded-lg pl-11 pr-4 text-sm">

                </div>


                <!-- CATEGORY -->

                <select name="category" class="h-10 w-40 border rounded-lg px-3 text-sm">

                    <option value="">All Category</option>

                    <option value="Event" {{ request('category') == 'Event' ? 'selected' : '' }}>
                        Event
                    </option>

                    <option value="Equipment" {{ request('category') == 'Equipment' ? 'selected' : '' }}>
                        Equipment
                    </option>

                    <option value="Marketing" {{ request('category') == 'Marketing' ? 'selected' : '' }}>
                        Marketing
                    </option>

                    <option value="Transportation" {{ request('category') == 'Transportation' ? 'selected' : '' }}>
                        Transportation
                    </option>

                    <option value="Food" {{ request('category') == 'Food' ? 'selected' : '' }}>
                        Food
                    </option>

                    <option value="Printing" {{ request('category') == 'Printing' ? 'selected' : '' }}>
                        Printing
                    </option>

                    <option value="Miscellaneous" {{ request('category') == 'Miscellaneous' ? 'selected' : '' }}>
                        Miscellaneous
                    </option>

                </select>


                <!-- STATUS -->

                <select name="status" class="h-10 w-36 border rounded-lg px-3 text-sm">

                    <option value="">All Status</option>

                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                        Approved
                    </option>

                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>

                </select>


                <!-- FROM DATE -->

                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="h-10 border rounded-lg px-3 text-sm">


                <!-- TO DATE -->

                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="h-10 border rounded-lg px-3 text-sm">


                <!-- APPLY FILTERS -->

                <button type="submit" class="h-10 px-4 bg-[#123f5e] text-white rounded-lg text-sm">

                    Apply

                </button>


                <!-- ADD EXPENSE -->

                <button type="button" onclick="document.getElementById('addExpenseModal').classList.remove('hidden')"
                    class="ml-auto h-10 px-4 bg-[#123f5e] hover:bg-[#0f3650] text-white rounded-lg text-sm transition">

                    + Add Expense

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

                                Date

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Title

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Description

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Category

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Amount

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Recorded By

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

                        @forelse($expenses as $expense)
                            <tr class="border-b border-[#d6dde5] hover:bg-gray-50 h-[54px]">

                                <td class="px-4 py-3">

                                    {{ \Carbon\Carbon::parse($expense->expense_date)->format('F d, Y') }}

                                </td>

                                <td class="px-4 py-3">

                                    {{ $expense->title }}

                                </td>

                                <td class="px-4 py-3">

                                    {{ Str::limit($expense->description, 40) }}

                                </td>


                                <td class="px-4 py-3">

                                    {{ $expense->category }}

                                </td>


                                <td class="px-4 py-3">

                                    ₱{{ number_format($expense->amount, 2) }}

                                </td>


                                <td class="px-4 py-3">

                                    {{ $expense->creator?->memberProfile?->first_name ?? '' }}
                                    {{ $expense->creator?->memberProfile?->last_name ?? '' }}

                                </td>


                                <td class="px-4 py-3">

                                    @if ($expense->status == 'approved')
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-green-100 text-green-700">

                                            Approved

                                        </span>
                                    @elseif($expense->status == 'pending')
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-yellow-100 text-yellow-700">

                                            Pending

                                        </span>
                                    @else
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-red-100 text-red-700">

                                            Rejected

                                        </span>
                                    @endif

                                </td>


                                <td class="px-4 py-3 text-center">

                                    <div class="relative inline-block">

                                        <!-- VIEW BUTTON -->

                                        <button type="button"
                                            class="expense-view-button h-7 px-3 border border-[#133A50] rounded text-[11px] hover:bg-gray-50"
                                            data-title="{{ $expense->title }}"
                                            data-description="{{ $expense->description }}"
                                            data-category="{{ $expense->category }}"
                                            data-amount="{{ $expense->amount }}"
                                            data-expense-date="{{ $expense->expense_date }}"
                                            data-status="{{ $expense->status }}"
                                            data-first-name="{{ $expense->creator?->memberProfile?->first_name ?? '' }}"
                                            data-last-name="{{ $expense->creator?->memberProfile?->last_name ?? '' }}"
                                            data-id="{{ $expense->id }}"
                                            data-attachment="{{ $expense->attachment ? Storage::disk(config('filesystems.default'))->url($expense->attachment) : '' }}">
                                            View
                                        </button>


                                        <!-- 3 DOTS -->

                                        <button onclick="toggleExpenseMenu('{{ $expense->id }}')"
                                            class="ml-1 h-7 w-7 hover:bg-gray-50">

                                            ⋮

                                        </button>


                                        <!-- DROPDOWN -->

                                        <div id="expense-menu-{{ $expense->id }}"
                                            class="hidden absolute right-0 mt-1 w-36 bg-white border rounded-lg shadow-lg z-50">

                                            <button
                                                onclick="openExpenseEditModal(
                    '{{ $expense->id }}',
                    '{{ $expense->title }}',
                    '{{ $expense->category }}',
                    '{{ $expense->amount }}',
                    '{{ $expense->expense_date }}',
                    '{{ $expense->status }}',
                    '{{ $expense->description }}'
                )"
                                                class="block w-full text-left px-4 py-2 text-xs hover:bg-gray-100">

                                                Edit Expense

                                            </button>


                                            <form action="{{ route('admin.expenses.destroy', $expense->id) }}"
                                                method="POST" onsubmit="return confirm('Delete expense record?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="block w-full text-left px-4 py-2 text-xs text-red-600 hover:bg-gray-100">

                                                    Delete Record

                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="py-10 text-center text-gray-500">

                                    No expenses found.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <!-- EXPORT -->

        <div class="p-4 flex justify-end flex-shrink-0 border-t">

            <button type="button" onclick="openExpenseReportModal()"
                class="h-10 px-5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm">

                Generate Report

            </button>

        </div>

    </div>


</div>

<!-- EXPENSE DETAILS MODAL -->

<div id="expenseDetailsModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-black/50 p-3">

    <div class="w-full max-w-[760px] rounded-xl bg-white shadow-xl">

        <!-- HEADER -->

        <div class="border-b border-gray-300 px-5 py-3">

            <h2 class="text-[15px] font-semibold text-gray-800">

                Expense Details

            </h2>

            <p class="mt-0.5 text-[10px] text-gray-500">

                View expense details and receipt.

            </p>

        </div>


        <!-- CONTENT -->

        <div class="grid grid-cols-1 gap-3 p-4 md:grid-cols-2">

            <!-- EXPENSE DETAILS -->

            <div class="overflow-hidden rounded border border-[#5c7180]">

                <div class="bg-[#456377] px-3 py-2">

                    <h3 class="text-[11px] font-semibold text-white">

                        Expense Details

                    </h3>

                </div>


                <div class="text-[10px]">

                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">

                            Description

                        </div>

                        <div id="expenseDetailsTitle" class="px-3 py-1.5 font-semibold text-gray-700">

                        </div>

                    </div>


                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">

                            Category

                        </div>

                        <div id="expenseDetailsCategory" class="px-3 py-1.5 font-semibold text-gray-700">

                        </div>

                    </div>


                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">

                            Amount

                        </div>

                        <div id="expenseDetailsAmount" class="px-3 py-1.5 font-semibold text-gray-700">

                        </div>

                    </div>


                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">

                            Status

                        </div>

                        <div id="expenseDetailsStatus" class="px-3 py-1.5 font-semibold">

                        </div>

                    </div>


                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">

                            Recorded By

                        </div>

                        <div id="expenseDetailsRecordedBy" class="px-3 py-1.5 font-semibold text-gray-700">

                        </div>

                    </div>


                    <div class="grid grid-cols-2 border-b border-gray-300">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">

                            Reference Number

                        </div>

                        <div id="expenseDetailsReference" class="px-3 py-1.5 font-semibold text-gray-700">

                        </div>

                    </div>


                    <div class="grid grid-cols-2">

                        <div class="bg-gray-100 px-3 py-1.5 text-gray-500">

                            Recorded On

                        </div>

                        <div id="expenseDetailsDate" class="px-3 py-1.5 font-semibold text-gray-700">

                        </div>

                    </div>

                </div>

            </div>


            <!-- EXPENSE RECEIPT -->

            <div class="overflow-hidden rounded border border-[#5c7180]">

                <div class="bg-[#456377] px-3 py-2">

                    <h3 class="text-[11px] font-semibold text-white">

                        Expense Receipt

                    </h3>

                </div>


                <div class="p-3">

                    <div
                        class="flex h-[150px] items-center justify-center overflow-hidden rounded border border-gray-200 bg-gray-100">

                        <img id="expenseReceiptImage" src="" alt="Expense Receipt"
                            class="hidden h-full w-full object-contain">

                        <p id="noExpenseReceipt" class="text-[11px] text-gray-400">

                            No receipt uploaded.

                        </p>

                    </div>


                    <button type="button" onclick="viewFullExpenseReceipt()"
                        class="mt-2 w-full rounded bg-[#133A50] py-1.5 text-[10px] text-white hover:bg-[#0d2b3c]">

                        View Receipt

                    </button>

                </div>

            </div>

        </div>


        <!-- FOOTER -->

        <div class="flex items-center justify-between border-t px-5 py-3">

            <div class="flex gap-2">

                <button type="button" id="approveExpenseButton" onclick="approveCurrentExpense()"
                    class="rounded bg-[#3f8067] px-5 py-1.5 text-[11px] text-white">

                    Approve

                </button>


                <button type="button" id="rejectExpenseButton" onclick="rejectCurrentExpense()"
                    class="rounded bg-[#a34f4f] px-5 py-1.5 text-[11px] text-white">

                    Reject

                </button>

            </div>


            <button type="button" onclick="closeExpenseDetailsModal()"
                class="rounded border border-gray-400 px-5 py-1.5 text-[11px] hover:bg-gray-50">

                Close

            </button>

        </div>

    </div>

</div>


<!-- FULL RECEIPT MODAL -->

<div id="fullExpenseReceiptModal"
    class="hidden fixed inset-0 z-[70] flex items-center justify-center bg-black/70 p-5">

    <div class="relative max-h-full max-w-4xl">

        <button type="button" onclick="closeFullExpenseReceipt()"
            class="absolute -right-3 -top-3 flex h-8 w-8 items-center justify-center rounded-full bg-white text-lg text-gray-700 shadow">

            ×

        </button>

        <img id="fullExpenseReceiptImage" src="" alt="Full Expense Receipt"
            class="max-h-[85vh] max-w-full rounded-lg bg-white object-contain">

    </div>

</div>

<form id="approveExpenseForm" method="POST" class="hidden">
    @csrf
</form>

<form id="rejectExpenseForm" method="POST" class="hidden">
    @csrf
</form>

<script>
    let currentExpenseReceipt = null;
    let currentExpenseId = null;


    function openExpenseDetailsModal(
        title,
        description,
        category,
        amount,
        expenseDate,
        status,
        firstName,
        lastName,
        id,
        attachment
    ) {

        currentExpenseId = id;

        document.getElementById(
            'expenseDetailsTitle'
        ).textContent = description || '-';


        document.getElementById(
            'expenseDetailsCategory'
        ).textContent = category || '-';


        document.getElementById(
                'expenseDetailsAmount'
            ).textContent =
            '₱' + Number(amount).toLocaleString(
                'en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }
            );


        const statusElement =
            document.getElementById(
                'expenseDetailsStatus'
            );

        statusElement.textContent =
            status ?
            status.charAt(0).toUpperCase() +
            status.slice(1) :
            '-';


        statusElement.className =
            'px-3 py-1.5 font-semibold ';


        if (status === 'approved') {

            statusElement.classList.add(
                'text-green-700'
            );

        } else if (status === 'pending') {

            statusElement.classList.add(
                'text-yellow-700'
            );

        } else {

            statusElement.classList.add(
                'text-red-700'
            );

        }


        document.getElementById(
                'expenseDetailsRecordedBy'
            ).textContent =
            (firstName + ' ' + lastName).trim() || '-';


        document.getElementById(
                'expenseDetailsReference'
            ).textContent =
            '#' + id;


        const date = new Date(
            expenseDate
        );


        document.getElementById(
                'expenseDetailsDate'
            ).textContent =
            date.toLocaleDateString(
                'en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric'
                }
            );


        const receiptImage =
            document.getElementById(
                'expenseReceiptImage'
            );


        const noReceipt =
            document.getElementById(
                'noExpenseReceipt'
            );


        currentExpenseReceipt =
            attachment;


        if (attachment) {

            receiptImage.src =
                attachment;

            receiptImage.classList.remove(
                'hidden'
            );

            noReceipt.classList.add(
                'hidden'
            );

        } else {

            receiptImage.src = '';

            receiptImage.classList.add(
                'hidden'
            );

            noReceipt.classList.remove(
                'hidden'
            );

        }


        document.getElementById(
            'expenseDetailsModal'
        ).classList.remove(
            'hidden'
        );

    }


    function closeExpenseDetailsModal() {

        document.getElementById(
            'expenseDetailsModal'
        ).classList.add(
            'hidden'
        );

    }


    function viewFullExpenseReceipt() {

        if (!currentExpenseReceipt) {

            return;

        }


        document.getElementById(
                'fullExpenseReceiptImage'
            ).src =
            currentExpenseReceipt;


        document.getElementById(
            'fullExpenseReceiptModal'
        ).classList.remove(
            'hidden'
        );

    }


    function closeFullExpenseReceipt() {

        document.getElementById(
            'fullExpenseReceiptModal'
        ).classList.add(
            'hidden'
        );

    }

    function toggleExpenseMenu(id) {

        const menu =
            document.getElementById(
                'expense-menu-' + id
            );

        document.querySelectorAll('[id^="expense-menu-"]')
            .forEach(item => {

                if (item !== menu) {

                    item.classList.add('hidden');

                }

            });

        menu.classList.toggle('hidden');

    }


    document.addEventListener('click', function(event) {

        if (
            !event.target.closest('.relative')
        ) {

            document
                .querySelectorAll('[id^="expense-menu-"]')
                .forEach(menu => {

                    menu.classList.add('hidden');

                });

        }

    });

    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('.expense-view-button').forEach(function(button) {

            button.addEventListener('click', function() {

                openExpenseDetailsModal(
                    this.dataset.title,
                    this.dataset.description,
                    this.dataset.category,
                    this.dataset.amount,
                    this.dataset.expenseDate,
                    this.dataset.status,
                    this.dataset.firstName,
                    this.dataset.lastName,
                    this.dataset.id,
                    this.dataset.attachment || null
                );

            });

        });

    });

    function approveCurrentExpense() {

        if (!currentExpenseId) {
            return;
        }

        if (!confirm('Approve this expense?')) {
            return;
        }

        const form = document.getElementById(
            'approveExpenseForm'
        );

        form.action =
            '/admin/expenses/' +
            currentExpenseId +
            '/approve';

        form.submit();

    }


    function rejectCurrentExpense() {

        if (!currentExpenseId) {
            return;
        }

        if (!confirm('Reject this expense?')) {
            return;
        }

        const form = document.getElementById(
            'rejectExpenseForm'
        );

        form.action =
            '/admin/expenses/' +
            currentExpenseId +
            '/reject';

        form.submit();

    }
</script>
