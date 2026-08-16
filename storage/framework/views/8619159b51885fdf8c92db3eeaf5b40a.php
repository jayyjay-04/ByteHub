<div id="saveModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">

        <div class="flex flex-col items-center text-center">

            <div class="w-16 h-16 rounded-full bg-[#123f5e] flex items-center justify-center mb-5">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />

                </svg>

            </div>

            <h2 class="text-2xl font-bold text-gray-900">

                Save Changes

            </h2>

            <p class="mt-3 text-sm text-gray-500">

                Are you sure you want to save your changes?

            </p>

        </div>

        <div class="flex justify-center gap-3 mt-8">

            <button type="button" onclick="closeSaveModal()"
                class="px-6 py-2.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-100">

                Cancel

            </button>

            <button id="confirmSaveBtn" type="button"
                class="px-6 py-2.5 rounded-lg bg-[#123f5e] text-white text-sm hover:bg-[#0f3550]">

                Save

            </button>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile-settings/partials/components/save-modal.blade.php ENDPATH**/ ?>