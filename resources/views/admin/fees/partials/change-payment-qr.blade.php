<div class="bg-white rounded-xl shadow h-[calc(100vh-180px)] flex flex-col overflow-hidden">

    @php
        $tab = request('tab', 'payments');
    @endphp

    <!-- Tabs -->
    <div class="border-b">

        <div class="flex items-center">

            <a href="{{ route('admin.fees.index', ['tab' => 'payments']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'payments' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-600 hover:text-[#123f5e]' }}">
                Fee Payments
            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'expenses']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'expenses' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-600 hover:text-[#123f5e]' }}">
                Expenses
            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'qr']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'qr' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-600 hover:text-[#123f5e]' }}">
                Change Payment QR
            </a>

        </div>

    </div>

    <form action="{{ route('admin.payment-qr.update') }}" method="POST" enctype="multipart/form-data"
        class="flex-1 overflow-y-auto">

        @csrf

        <div class="p-5">

            <!-- Header -->
            <div>

                <h2 class="text-3xl font-bold text-gray-800">
                    Change Payment QR
                </h2>

                <p class="text-sm text-gray-500">
                    Update the QR code and payment details.
                </p>

            </div>

            <!-- Info Box -->
            <div class="mt-5 bg-blue-100 border border-blue-400 rounded-lg p-4">

                <div class="flex items-start gap-3">

                    <div class="text-blue-600 text-xl">
                        ⓘ
                    </div>

                    <div>

                        <h3 class="font-semibold text-blue-700">
                            How it works
                        </h3>

                        <p class="text-sm text-blue-600 mt-1">

                            Upload a new QR code image to replace the current payment QR.
                            Members will use this QR code for all future fee and payment transactions.

                        </p>

                    </div>

                </div>

            </div>

            <!-- Upload Section -->
            <div class="mt-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    Upload New QR Code

                </label>

                <label id="uploadBox"
                    class="relative block w-full h-[180px]
                    border-2 border-dashed border-gray-300
                    rounded-xl bg-[#dfe7ee]
                    hover:bg-[#d8e1e8]
                    cursor-pointer overflow-hidden">

                    <div id="uploadPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center">

                        <svg class="w-14 h-14 text-[#123f5e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />

                        </svg>

                        <p class="mt-3 font-semibold text-gray-700">
                            Click to upload or drag and drop
                        </p>

                        <p class="text-xs text-gray-500 mt-2">
                            PNG, JPEG or JPG (Max. 5MB)
                        </p>

                    </div>

                    <img id="qrPreviewImage" src="" class="hidden w-full h-full object-contain p-4">

                    <input id="qrInput" type="file" name="qr_code" accept="image/*"
                        class="absolute inset-0 opacity-0 cursor-pointer">

                </label>

            </div>

            <hr class="my-6">

            <!-- Contact Information -->
            <div>

                <h3 class="text-xl font-bold text-gray-800">
                    Contact Information
                </h3>

                <p class="text-sm text-gray-500">

                    Update the contact details that members will use for payment concerns.

                </p>

            </div>

            <div class="mt-4">

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    Contact Number

                </label>

                <input type="text" name="contact_number" value="{{ $paymentQr->contact_number ?? '' }}"
                    placeholder="0912-345-6789" class="w-[240px] border rounded-md px-3 py-2">

            </div>

            <!-- Save Button -->
            <div class="flex justify-end mt-10">

                <button type="submit"
                    class="bg-[#123f5e]
                    hover:bg-[#0f324c]
                    text-white
                    px-6
                    py-2
                    rounded-md
                    text-sm
                    font-medium">

                    Save Changes

                </button>

            </div>

        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const qrInput = document.getElementById('qrInput');
        const previewImage = document.getElementById('qrPreviewImage');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');

        console.log(qrInput);
        console.log(previewImage);
        console.log(uploadPlaceholder);

        qrInput.addEventListener('change', function(e) {

            console.log('File selected');

            const file = e.target.files[0];

            console.log(file);

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function(event) {

                console.log('Reader loaded');

                previewImage.src = event.target.result;

                uploadPlaceholder.classList.add('hidden');

                previewImage.classList.remove('hidden');

                previewImage.style.display = 'block';

                console.log(previewImage);

            };

            reader.readAsDataURL(file);

        });

    });
</script>

<script>
    function showTab(tab) {

        const paymentsSection = document.getElementById('paymentsSection');
        const expensesSection = document.getElementById('expensesSection');
        const qrSection = document.getElementById('qrSection');

        if (paymentsSection) paymentsSection.classList.add('hidden');
        if (expensesSection) expensesSection.classList.add('hidden');
        if (qrSection) qrSection.classList.add('hidden');

        document.querySelectorAll('.tab-btn').forEach(button => {

            button.classList.remove(
                'border-b-2',
                'border-[#123f5e]',
                'text-[#123f5e]',
                'font-semibold'
            );

            button.classList.add(
                'text-gray-600'
            );

        });

        if (tab === 'payments') {

            if (paymentsSection) {
                paymentsSection.classList.remove('hidden');
            }

            const btn = document.getElementById('paymentsTab');

            if (btn) {

                btn.classList.remove('text-gray-600');

                btn.classList.add(
                    'border-b-2',
                    'border-[#123f5e]',
                    'text-[#123f5e]',
                    'font-semibold'
                );

            }

        }

        if (tab === 'expenses') {

            if (expensesSection) {
                expensesSection.classList.remove('hidden');
            }

            const btn = document.getElementById('expensesTab');

            if (btn) {

                btn.classList.remove('text-gray-600');

                btn.classList.add(
                    'border-b-2',
                    'border-[#123f5e]',
                    'text-[#123f5e]',
                    'font-semibold'
                );

            }

        }

        if (tab === 'qr') {

            if (qrSection) {
                qrSection.classList.remove('hidden');
            }

            const btn = document.getElementById('qrTab');

            if (btn) {

                btn.classList.remove('text-gray-600');

                btn.classList.add(
                    'border-b-2',
                    'border-[#123f5e]',
                    'text-[#123f5e]',
                    'font-semibold'
                );

            }

        }

        const url = new URL(window.location);

        url.searchParams.set('tab', tab);

        window.history.replaceState({}, '', url);
    }

    document.addEventListener('DOMContentLoaded', function() {

        const params = new URLSearchParams(window.location.search);

        const activeTab = params.get('tab');

        if (activeTab === 'expenses') {

            showTab('expenses');

        } else if (activeTab === 'qr') {

            showTab('qr');

        } else {

            showTab('payments');

        }

    });
</script>
