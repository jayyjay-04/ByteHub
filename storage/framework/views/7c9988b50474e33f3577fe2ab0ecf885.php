<div id="reportModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white w-[420px] rounded-xl shadow-xl">

        <!-- HEADER -->

        <div class="px-6 py-5 border-b">

            <h2 class="text-xl font-bold text-gray-800">
                Create Report
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Select the report you want to generate.
            </p>

        </div>


        <!-- FORM -->

        <form id="reportForm" method="GET" target="_blank">

            <div class="p-6 space-y-4">

                <div>

                    <label class="block text-sm font-medium mb-2">
                        Report Type
                    </label>

                    <select id="reportType" name="type" class="w-full border rounded-lg px-3 py-2">

                        <option value="attendance">
                            Event Attendance Report
                        </option>

                        <option value="participants">
                            Event Participant List
                        </option>

                    </select>

                </div>

            </div>


            <!-- FOOTER -->

            <div class="px-6 py-4 border-t flex justify-end gap-3">

                <button type="button" onclick="closeReportModal()" class="px-5 py-2 border rounded-lg">
                    Cancel
                </button>

                <button type="submit" class="px-5 py-2 bg-[#123f5e] text-white rounded-lg">
                    Generate Report
                </button>

            </div>

        </form>

    </div>

</div>


<script>
    function closeReportModal() {

        document
            .getElementById("reportModal")
            .classList
            .add("hidden");

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/report-modal.blade.php ENDPATH**/ ?>