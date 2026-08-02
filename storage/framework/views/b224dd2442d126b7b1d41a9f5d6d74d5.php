<div id="reportModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-xl w-[500px] p-6">

        <h2 class="text-2xl font-bold text-gray-800">

            Generate Member Report

        </h2>

        <p class="text-sm text-gray-500 mt-1 mb-6">

            Select the report you want to generate.

        </p>

        <form method="GET" action="<?php echo e(route('admin.members.reports.generate')); ?>">

            <?php echo csrf_field(); ?>

            <div class="space-y-5">

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Report Type

                    </label>

                    <select id="reportType" name="report_type" class="w-full border rounded-lg px-3 py-2">

                        <option value="complete">

                            Complete Member List

                        </option>

                        <option value="registration">

                            Member Registration Status Report

                        </option>

                    </select>

                </div>

                <div id="registrationFilter" class="hidden">

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Registration Status

                    </label>

                    <select name="registration_status" class="w-full border rounded-lg px-3 py-2">

                        <option value="valid">

                            Valid Registration

                        </option>

                        <option value="expired">

                            Expired Registration

                        </option>

                    </select>

                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <button type="button" onclick="closeReportModal()" class="px-5 py-2 border rounded-lg">

                    Cancel

                </button>

                <button type="submit" class="px-5 py-2 bg-[#123f5e] text-white rounded-lg">

                    Generate

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/partials/report-modal.blade.php ENDPATH**/ ?>