@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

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

                <input type="date" name="date_from" value="{{ request('date_from') }}" max="2100-12-31"
                    class="h-10 border rounded-lg px-3 text-sm">


                <!-- TO DATE -->

                <input type="date" name="date_to" value="{{ request('date_to') }}" max="2100-12-31"
                    class="h-10 border rounded-lg px-3 text-sm">


                <!-- APPLY FILTERS -->

                @if (request()->filled('search') ||
                        request()->filled('category') ||
                        request()->filled('status') ||
                        request()->filled('date_from') ||
                        request()->filled('date_to'))
                    <a href="{{ route('admin.fees.index', ['tab' => 'expenses']) }}"
                        class="h-10 px-4 bg-gray-100 text-gray-700 rounded-lg text-sm flex items-center justify-center hover:bg-gray-200 transition">

                        Clear

                    </a>
                @else
                    <button type="submit" class="h-10 px-4 bg-[#123f5e] text-white rounded-lg text-sm">

                        Apply

                    </button>
                @endif


                <!-- ACTIONS -->

                <div class="ml-auto flex items-center gap-2">

                    <!-- GENERATE REPORT -->

                    <a href="{{ route(
                        'admin.expenses.reports.generate',
                        array_merge(request()->only(['search', 'category', 'status', 'date_from', 'date_to']), [
                            'report_type' => 'expenses',
                        ]),
                    ) }}"
                        target="_blank" rel="noopener"
                        class="h-10 px-5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm inline-flex items-center">

                        Generate Report

                    </a>


                    <!-- ADD EXPENSE -->

                    <button type="button"
                        onclick="document.getElementById('addExpenseModal').classList.remove('hidden')"
                        class="h-10 px-4 bg-[#123f5e] hover:bg-[#0f3650] text-white rounded-lg text-sm transition">

                        + Add Expense

                    </button>

                </div>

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


                                <!-- ACTIONS -->

                                <td class="px-4 py-3 text-center">

                                    <div class="relative inline-flex items-center justify-center gap-3">

                                        <!-- VIEW DETAILS -->

                                        <button type="button" title="View Details" aria-label="View Details"
                                            onclick="openExpenseDetailsModal(
                                                @js($expense->id),
                                                @js($expense->title),
                                                @js($expense->description),
                                                @js($expense->category),
                                                @js($expense->amount),
                                                @js($expense->status),
                                                @js($expense->expense_date),
                                                @js(($expense->creator?->memberProfile?->first_name ?? '') . ' ' . ($expense->creator?->memberProfile?->last_name ?? '')),
                                                @js($expense->attachment ? Storage::disk(config('filesystems.default'))->temporaryUrl($expense->attachment, now()->addMinutes(10)) : '')
                                            )"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 transition">

                                            <img src="{{ asset('Images/member-mngt-imgs/view.png') }}"
                                                alt="View Details" class="w-5 h-5 object-contain">

                                        </button>


                                        <!-- 3 DOTS / MORE -->

                                        @if ($expense->status !== 'approved')
                                            <button type="button" onclick="toggleExpenseMenu('{{ $expense->id }}')"
                                                title="More" aria-label="More"
                                                class="h-8 w-8 flex items-center justify-center rounded-lg text-lg hover:bg-gray-100 transition">

                                                ⋮

                                            </button>
                                        @endif


                                        <!-- DROPDOWN -->

                                        <div id="expense-menu-{{ $expense->id }}"
                                            class="hidden absolute right-0 top-full mt-1 w-36 bg-white border rounded-lg shadow-lg z-50">

                                            @if ($expense->status !== 'approved')
                                                <!-- EDIT EXPENSE -->

                                                <button
                                                    onclick="openExpenseEditModal(
                '{{ $expense->id }}',
                '{{ addslashes($expense->title) }}',
                '{{ $expense->category }}',
                '{{ $expense->amount }}',
                '{{ $expense->expense_date }}',
                '{{ $expense->status }}',
                '{{ addslashes($expense->description) }}',
                '{{ $expense->attachment
                    ? Storage::disk(config('filesystems.default'))->temporaryUrl($expense->attachment, now()->addMinutes(10))
                    : '' }}'
            )"
                                                    class="block w-full text-left px-4 py-2 text-xs hover:bg-gray-100">

                                                    Edit Expense

                                                </button>


                                                <!-- DELETE EXPENSE -->

                                                <form action="{{ route('admin.expenses.destroy', $expense->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Delete expense record?')">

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

                                <td colspan="7" class="py-10 text-center text-gray-500">

                                    No expenses found.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    @include('admin.fees.modals.expense-details-modal')

</div>


<script>
    function toggleExpenseMenu(expenseId) {

        const menu = document.getElementById(
            'expense-menu-' + expenseId
        );

        if (!menu) {

            return;

        }

        document
            .querySelectorAll('[id^="expense-menu-"]')
            .forEach(function(otherMenu) {

                if (otherMenu !== menu) {

                    otherMenu.classList.add('hidden');

                }

            });

        menu.classList.toggle('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE EXPENSE MENU WHEN CLICKING OUTSIDE
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        function(event) {

            if (
                event.target.closest(
                    '[id^="expense-menu-"]'
                ) ||
                event.target.closest(
                    'button[onclick^="toggleExpenseMenu"]'
                )
            ) {

                return;

            }

            document
                .querySelectorAll('[id^="expense-menu-"]')
                .forEach(function(menu) {

                    menu.classList.add('hidden');

                });

        }
    );
</script>
