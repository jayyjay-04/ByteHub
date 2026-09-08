@php
    $tab = request('tab', 'payments');
    $hasPaymentQr = $paymentQr && $paymentQr->qr_code;
@endphp

<div class="bg-white rounded-xl shadow border h-full flex flex-col overflow-hidden">

    <!-- TABS -->

    <div class="border-b flex-shrink-0">

        <div class="flex items-center">

            <a href="{{ route('admin.fees.index', ['tab' => 'fees']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'fees' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Create Fee

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'payments']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'payments' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Fee Payments

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'expenses']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'expenses' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Expenses

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'qr']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'qr' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Payment QR Code

            </a>

        </div>

    </div>


    <!-- FORM -->

    <form action="{{ route('admin.payment-qr.update') }}" method="POST" enctype="multipart/form-data"
        class="flex-1 overflow-y-auto">

        @csrf

        <div class="p-4">

            <!-- HEADER -->

            <div>

                <h2 class="font-semibold text-sm text-gray-800">

                    Payment QR Code

                </h2>

                <p class="text-xs text-gray-500 mt-1">

                    Manage the QR code and payment contact information used for member payments.

                </p>

            </div>


            <!-- INFO BOX -->

            <div class="mt-4 bg-blue-50 border border-blue-200 rounded-xl p-4">

                <div class="flex items-start gap-3">

                    <div class="text-blue-600 text-base">

                        ⓘ

                    </div>

                    <div>

                        <h3 class="font-medium text-blue-700 text-sm">

                            Payment QR Code Information

                        </h3>

                        @if ($hasPaymentQr)
                            <p class="text-xs text-blue-600 mt-1 leading-relaxed">

                                A payment QR code is currently active.
                                Upload a new QR code to replace the current one.

                            </p>
                        @else
                            <p class="text-xs text-blue-600 mt-1 leading-relaxed">

                                No payment QR code has been uploaded yet.
                                Upload a QR code to enable member payments.

                            </p>
                        @endif

                    </div>

                </div>

            </div>

            <!-- QR + GCASH NUMBER -->

            <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- QR UPLOAD -->

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $hasPaymentQr ? 'Change Payment QR Code' : 'Upload Payment QR Code' }}
                    </label>

                    <label id="uploadBox"
                        class="relative block w-full h-[180px]
            border-2 border-dashed border-gray-300
            rounded-xl bg-[#eef3f7]
            hover:bg-[#e2e9ef]
            cursor-pointer overflow-hidden">

                        <!-- PLACEHOLDER -->

                        <div id="uploadPlaceholder"
                            class="absolute inset-0 flex flex-col items-center justify-center {{ $hasPaymentQr ? 'hidden' : '' }}">

                            <svg class="w-10 h-10 text-[#123f5e]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />

                            </svg>

                            <p class="mt-3 text-sm font-medium text-gray-700">
                                {{ $hasPaymentQr ? 'Click to change QR code' : 'Click to upload QR code' }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                PNG, JPG, JPEG (Max 5MB)
                            </p>

                        </div>

                        <!-- CURRENT / PREVIEW QR -->

                        <img id="qrPreviewImage" src="{{ $hasPaymentQr ? Storage::url($paymentQr->qr_code) : '' }}"
                            class="{{ $hasPaymentQr ? '' : 'hidden' }} w-full h-full object-contain p-4">

                        <!-- FILE INPUT -->

                        <input id="qrInput" type="file" name="qr_code" accept="image/*"
                            class="absolute inset-0 opacity-0 cursor-pointer">

                    </label>

                </div>


                <!-- GCASH NUMBER -->

                <div class="flex flex-col items-center justify-center text-center">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        E-Bank Number
                    </label>

                    <input type="text" name="gcash_number"
                        value="{{ old('gcash_number', $paymentQr->gcash_number ?? '') }}" placeholder="09123456789"
                        maxlength="11" inputmode="numeric" pattern="09[0-9]{9}"
                        title="Enter a valid 11-digit Philippine mobile number starting with 09"
                        class="w-[260px] h-10 border rounded-lg px-3 text-sm text-center
    focus:outline-none focus:ring-2 focus:ring-[#123f5e]"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);">

                    <p class="text-xs text-gray-500 mt-2">
                        This number will be displayed directly below the payment QR code.
                    </p>

                </div>

            </div>

            <hr class="my-6">

            <div>
                <h3 class="font-semibold text-sm text-gray-800">
                    Contact Information
                </h3>

                <p class="text-xs text-gray-500 mt-1">
                    Manage contact details displayed to members during payment.
                </p>
            </div>

            <div class="mt-4 flex flex-wrap justify-center gap-4">

                <!-- CONTACT NUMBER -->
                <div class="w-[260px]">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Contact Number
                    </label>

                    <input type="text" name="contact_number"
                        value="{{ old('contact_number', $paymentQr->contact_number ?? '') }}" placeholder="09123456789"
                        maxlength="11" inputmode="numeric" pattern="09[0-9]{9}"
                        title="Enter a valid 11-digit Philippine mobile number starting with 09"
                        class="w-full h-10 border rounded-lg px-3 text-sm text-center
    focus:outline-none focus:ring-2 focus:ring-[#123f5e]"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);">

                </div>


                <!-- EMAIL -->
                <div class="w-[260px]">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>

                    <input type="email" name="email" value="{{ old('email', $paymentQr->email ?? '') }}"
                        placeholder="example@gmail.com" maxlength="255"
                        pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" title="Enter a valid email address"
                        class="w-full h-10 border rounded-lg px-3 text-sm text-center
    focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                </div>


                <!-- FACEBOOK LINK -->
                <div class="w-[260px]">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Facebook Link
                    </label>

                    <input type="url" name="facebook_link"
                        value="{{ old('facebook_link', $paymentQr->facebook_link ?? '') }}"
                        placeholder="https://www.facebook.com/CSBYTEofficial" maxlength="255"
                        pattern="https://(www\.)?facebook\.com/.*"
                        title="Enter a valid Facebook URL starting with https://facebook.com/"
                        class="w-full h-10 border rounded-lg px-3 text-sm text-center
    focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                </div>

            </div>

            <!-- BUTTON -->

            <div class="flex justify-end mt-8">

                <button type="submit"
                    class="h-10 px-5 bg-[#123f5e] hover:bg-[#102f40]
                    text-white rounded-lg text-sm">

                    {{ $hasPaymentQr ? 'Update Payment QR Code' : 'Upload Payment QR Code' }}

                </button>

            </div>

        </div>

    </form>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const qrInput =
            document.getElementById('qrInput');

        const previewImage =
            document.getElementById('qrPreviewImage');

        const uploadPlaceholder =
            document.getElementById('uploadPlaceholder');


        if (!qrInput || !previewImage || !uploadPlaceholder) {
            return;
        }


        qrInput.addEventListener('change', function(e) {

            const file =
                e.target.files[0];

            if (!file) {
                return;
            }


            const reader =
                new FileReader();


            reader.onload = function(event) {

                previewImage.src =
                    event.target.result;

                uploadPlaceholder.classList.add(
                    'hidden'
                );

                previewImage.classList.remove(
                    'hidden'
                );

            };


            reader.readAsDataURL(file);

        });

    });
</script>
