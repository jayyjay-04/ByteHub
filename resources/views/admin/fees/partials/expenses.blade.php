@php
    $tab = request('tab', 'payments');
@endphp

<div class="bg-white rounded-xl shadow border h-full flex flex-col overflow-hidden">

    <!-- TABS -->

    <div class="border-b flex-shrink-0">

        <div class="flex items-center">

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

        <div class="flex flex-wrap items-center gap-3">

            <input type="text" name="search" placeholder="Search expenses..."
                class="h-10 w-64 border rounded-lg px-3 text-sm">


            <select name="category" class="h-10 w-40 border rounded-lg px-3 text-sm">

                <option value="">All Category</option>
                <option value="Event">Event</option>
                <option value="Equipment">Equipment</option>
                <option value="Marketing">Marketing</option>
                <option value="Transportation">Transportation</option>
                <option value="Food">Food</option>
                <option value="Printing">Printing</option>
                <option value="Miscellaneous">Miscellaneous</option>

            </select>


            <select name="status" class="h-10 w-36 border rounded-lg px-3 text-sm">

                <option value="">All Status</option>
                <option value="approved">Approved</option>
                <option value="pending">Pending</option>
                <option value="rejected">Rejected</option>

            </select>


            <input type="date" class="h-10 border rounded-lg px-3 text-sm">


            <input type="date" class="h-10 border rounded-lg px-3 text-sm">


            <button type="button" onclick="document.getElementById('addExpenseModal').classList.remove('hidden')"
                class="ml-auto h-10 px-4 bg-[#123f5e] text-white rounded-lg text-sm">

                + Add Expense

            </button>

        </div>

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

                                    {{ $expense->description }}

                                </td>


                                <td class="px-4 py-3">

                                    {{ $expense->category }}

                                </td>


                                <td class="px-4 py-3">

                                    ₱{{ number_format($expense->amount, 2) }}

                                </td>


                                <td class="px-4 py-3">

                                    {{ $expense->creator->profile->first_name ?? '' }}
                                    {{ $expense->creator->profile->last_name ?? '' }}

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


                                <td class="px-4 py-3">

                                    <div class="flex items-center justify-center gap-2">

                                        <button
                                            onclick="openExpenseEditModal(
                                            '{{ $expense->id }}',
                                            '{{ $expense->title }}',
                                            '{{ $expense->amount }}',
                                            '{{ $expense->description }}'
                                        )"
                                            class="h-7 px-3 border border-[#133A50] rounded text-[11px] hover:bg-gray-50">

                                            Edit

                                        </button>


                                        <form action="{{ route('admin.expenses.destroy', $expense->id) }}"
                                            method="POST" onsubmit="return confirm('Delete expense record?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="h-7 px-3 border border-red-500 text-red-600 rounded text-[11px] hover:bg-red-50">

                                                Delete

                                            </button>

                                        </form>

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

        <!-- EXPORT -->

        <div class="p-4 flex justify-end flex-shrink-0 border-t">

            <a href="{{ route('admin.expenses.export') }}"
                class="px-4 py-2 border border-[#123f5e] rounded-lg text-[#123f5e] text-sm font-medium hover:bg-gray-50">

                Export Report

            </a>

        </div>

    </div>

</div>
