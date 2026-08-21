<div id="feeReportModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-xl w-[500px] p-6">

        <h2 class="text-2xl font-bold text-gray-800">

            Generate Fee Report

        </h2>

        <p class="text-sm text-gray-500 mt-1 mb-6">

            Select the report you want to generate.

        </p>

        <form method="GET" action="<?php echo e(route('admin.fees.reports.generate')); ?>" target="_blank">

            <div class="space-y-5">

                <!-- REPORT TYPE -->

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Report Type

                    </label>

                    <select id="feeReportType" name="report_type" class="w-full border rounded-lg px-3 py-2">

                        <option value="payment-status">

                            Member Payment Status Report

                        </option>

                        <option value="categorized-transactions">

                            Categorized Fee Transaction Report

                        </option>

                        <option value="financial-summary">

                            Financial Summary Report

                        </option>

                    </select>

                </div>

                <!-- PAYMENT STATUS -->

                <div id="paymentStatusFilter">

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Payment Status

                    </label>

                    <select name="payment_status" class="w-full border rounded-lg px-3 py-2">

                        <option value="all">

                            All

                        </option>

                        <option value="paid">

                            Paid

                        </option>

                        <option value="unpaid">

                            Unpaid

                        </option>

                    </select>

                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <button type="button" onclick="closeFeeReportModal()" class="px-5 py-2 border rounded-lg">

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

        const reportType =
            document.getElementById('feeReportType');

        const paymentStatus =
            document.getElementById('paymentStatusFilter');

        function toggleFilters() {

            if (reportType.value === 'payment-status') {

                paymentStatus.classList.remove('hidden');

            } else {

                paymentStatus.classList.add('hidden');

            }

        }

        toggleFilters();

        reportType.addEventListener(
            'change',
            toggleFilters
        );

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/report-modal.blade.php ENDPATH**/ ?>