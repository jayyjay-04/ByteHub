<div id="archivedEventsModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-xl w-[1000px] max-h-[85vh] overflow-hidden flex flex-col">

        <div class="flex items-center justify-between px-6 py-4 border-b">

            <div>

                <h2 class="text-2xl font-bold text-gray-800">

                    Archived Events

                </h2>

                <p class="text-sm text-gray-500 mt-1">

                    Restore archived events or permanently delete them.

                </p>

            </div>

            <button onclick="closeArchivedEventsModal()" class="text-gray-500 hover:text-gray-700 text-2xl">

                &times;

            </button>

        </div>

        <div id="archivedEventsContent" class="flex-1 overflow-y-auto p-6">

            <div class="text-center text-gray-500 py-10">

                Loading...

            </div>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/archived-events-modal.blade.php ENDPATH**/ ?>