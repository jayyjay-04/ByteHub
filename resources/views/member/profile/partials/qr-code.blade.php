<div class="bg-white rounded-2xl border border-gray-200 shadow-sm flex-1 flex flex-col">

    <div class="px-6 py-5 border-b border-gray-200">

        <h2 class="text-xl font-bold text-gray-900">

            Member QR Code

        </h2>

        <p class="text-sm text-gray-500 mt-1">

            Present this QR code during attendance verification.

        </p>

    </div>

    <div class="flex-1 flex flex-col items-center justify-center p-6">

        @if ($profile && $profile->qr_code_path)
            <img src="{{ Storage::disk(config('filesystems.default'))->url($profile->qr_code_path) }}"
                class="w-56 h-56 object-contain border border-gray-200 rounded-xl" alt="Member QR Code">

            <button type="button" onclick="openQrModal()"
                class="mt-6 inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-gray-300 hover:bg-gray-50 transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 10l4.55-4.55M15 5h5v5M9 14l-4.55 4.55M9 19H4v-5" />

                </svg>

                Zoom QR Code

            </button>
        @else
            <div
                class="w-56 h-56 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center text-gray-400">

                No QR Code Available

            </div>
        @endif

    </div>

</div>

@if ($profile && $profile->qr_code_path)
    <div id="qrModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">

        <div class="bg-white rounded-xl p-6 relative">

            <button onclick="closeQrModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-2xl">

                &times;

            </button>

            <img src="{{ Storage::disk(config('filesystems.default'))->url($profile->qr_code_path) }}"
                class="w-[450px] h-[450px] object-contain" alt="Member QR Code">

        </div>

    </div>

    <script>
        function openQrModal() {

            document
                .getElementById('qrModal')
                .classList
                .remove('hidden');

        }

        function closeQrModal() {

            document
                .getElementById('qrModal')
                .classList
                .add('hidden');

        }

        document
            .getElementById('qrModal')
            .addEventListener('click', function(e) {

                if (e.target === this) {

                    closeQrModal();

                }

            });
    </script>
@endif
