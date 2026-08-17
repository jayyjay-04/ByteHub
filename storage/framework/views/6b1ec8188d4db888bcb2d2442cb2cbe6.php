<div id="expenseReportModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-xl w-[500px] p-6">

        <h2 class="text-2xl font-bold text-gray-800">

            Generate Expense Report

        </h2>

        <p class="text-sm text-gray-500 mt-1 mb-6">

            Select the report you want to generate.

        </p>

        <form method="GET" action="<?php echo e(route('admin.expenses.reports.generate')); ?>" target="_blank">

            <div class="space-y-5">

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Report Type

                    </label>

                    <select id="expenseReportType" name="report_type" class="w-full border rounded-lg px-3 py-2">

                        <option value="expense-records">

                            Expense Records Report

                        </option>

                        <option value="expense-summary">

                            Expense Summary Report

                        </option>

                    </select>

                </div>

                <div id="expenseStatusFilter">

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Expense Status

                    </label>

                    <select name="status" class="w-full border rounded-lg px-3 py-2">

                        <option value="all">

                            All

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

                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <button type="button" onclick="closeExpenseReportModal()" class="px-5 py-2 border rounded-lg">

                    Cancel

                </button>

                <button type="submit" class="px-5 py-2 bg-[#123f5e] text-white rounded-lg">

                    Generate

                </button>

            </div>

        </form>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        const reportType = document.getElementById('expenseReportType');

        const statusFilter = document.getElementById('expenseStatusFilter');

        function toggleExpenseFilters() {

            if (reportType.value === 'expense-records') {

                statusFilter.classList.remove('hidden');

            } else {

                statusFilter.classList.add('hidden');

            }

        }

        toggleExpenseFilters();

        reportType.addEventListener(
            'change',
            toggleExpenseFilters
        );

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/expense-report-modal.blade.php ENDPATH**/ ?>