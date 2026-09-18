<div id="archivedPaymentsModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-xl w-[1000px] max-h-[85vh] overflow-hidden flex flex-col">

        <!-- HEADER -->

        <div class="flex items-center justify-between px-6 py-4 border-b">

            <div>

                <h2 class="text-2xl font-bold text-gray-800">
                    Archived Payments
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Restore archived payments or permanently delete them.
                </p>

            </div>

            <button type="button" onclick="closeArchivedPaymentsModal()"
                class="text-gray-500 hover:text-gray-700 text-2xl">
                &times;
            </button>

        </div>

        <!-- CONTENT -->

        <div id="archivedPaymentsContent" class="flex-1 overflow-y-auto p-6">

            <div class="text-center text-gray-500 py-10">
                Loading...
            </div>

        </div>

    </div>

</div>
