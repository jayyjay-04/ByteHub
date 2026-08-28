<div id="expenseReportModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40">

    <div class="w-[500px] rounded-xl bg-white p-6 shadow-xl">

        <h2 class="text-2xl font-bold text-gray-800">
            Generate Expense Report
        </h2>

        <p class="mt-1 mb-6 text-sm text-gray-500">
            Generate a report using the filters currently applied to the expense records.
        </p>

        <form method="GET" action="{{ route('admin.expenses.reports.generate') }}" target="_blank">

            <input type="hidden" name="report_type" value="expense-records">

            {{-- Current Search Filter --}}
            <input type="hidden" name="search" value="{{ request('search') }}">

            {{-- Current Category Filter --}}
            <input type="hidden" name="category" value="{{ request('category') }}">

            {{-- Current Status Filter --}}
            <input type="hidden" name="status" value="{{ request('status') }}">

            {{-- Current Date Filters --}}
            <input type="hidden" name="date_from" value="{{ request('date_from') }}">

            <input type="hidden" name="date_to" value="{{ request('date_to') }}">

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">

                <p class="text-sm font-medium text-gray-700">
                    Current Filters
                </p>

                <div class="mt-3 space-y-2 text-xs text-gray-500">

                    <div>
                        <span class="font-medium text-gray-700">
                            Search:
                        </span>

                        {{ request('search') ?: 'All' }}
                    </div>

                    <div>
                        <span class="font-medium text-gray-700">
                            Category:
                        </span>

                        {{ request('category') ?: 'All' }}
                    </div>

                    <div>
                        <span class="font-medium text-gray-700">
                            Status:
                        </span>

                        {{ request('status') ? ucfirst(request('status')) : 'All' }}
                    </div>

                    @if (request('date_from') || request('date_to'))
                        <div>
                            <span class="font-medium text-gray-700">
                                Date:
                            </span>

                            {{ request('date_from') ?: 'Any' }}
                            -
                            {{ request('date_to') ?: 'Any' }}
                        </div>
                    @endif

                </div>

            </div>

            <div class="mt-8 flex justify-end gap-3">

                <button type="button" onclick="closeExpenseReportModal()" class="rounded-lg border px-5 py-2">
                    Cancel
                </button>

                <button type="submit" class="rounded-lg bg-[#123f5e] px-5 py-2 text-white">
                    Generate
                </button>

            </div>

        </form>

    </div>

</div>
