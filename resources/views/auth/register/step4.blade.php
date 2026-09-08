@extends('layouts.registration')

@section('page-title', isset($rejectedPayment) ? 'Resubmit Payment' : 'Complete Payment')

@section('page-subtitle')
    @if (isset($rejectedPayment))
        Your previous payment was rejected. Please review the reason below and submit a new payment.
    @else
        Please scan the QR code below to make a payment and upload your proof of payment.
    @endif
@endsection

@section('progress')
    <x-progress-bar :step="4" />
@endsection

@section('content')
    @if (isset($rejectedPayment))
        <div class="mb-6 rounded-lg border border-red-300 bg-red-50 p-4">

            <h3 class="text-sm font-bold text-red-800">
                Payment Rejected
            </h3>

            <p class="mt-1 text-xs text-red-700">
                Your previous membership payment was rejected by the administrator.
            </p>

            <div class="mt-3 rounded-md border border-red-200 bg-white p-3">

                <p class="text-xs font-semibold text-gray-700">
                    Rejection Reason
                </p>

                <p class="mt-1 text-sm text-gray-600">
                    {{ $rejectedPayment->rejection_reason ?: 'No rejection reason was provided.' }}
                </p>

            </div>

            <p class="mt-3 text-xs text-gray-500">
                Please correct the issue and upload a new proof of payment below.
            </p>

        </div>
    @endif

    <form method="POST" action="{{ route('register.complete') }}" enctype="multipart/form-data">

        @csrf

        <div class="flex flex-col lg:flex-row gap-8">

            <!-- LEFT SECTION -->

            <div class="w-full lg:w-[280px]">

                <h3 class="font-bold text-xl lg:text-2xl mb-4 text-center lg:text-left">
                    Scan to Pay
                </h3>

                @if ($paymentQr && $paymentQr->qr_code)
                    <img src="{{ Storage::url($paymentQr->qr_code) }}" alt="Payment QR" onclick="openQrModal()"
                        class="w-80 h-80 lg:w-96 lg:h-96 object-contain mx-auto cursor-zoom-in transition hover:scale-105">

                    <!-- GCASH NUMBER UNDER QR -->
                    <div class="mt-4 flex items-center justify-center gap-3">
                        <img src="{{ asset('Images/Auth/phone_call.png') }}" alt="GCash" class="w-5 h-5">

                        <div class="text-center">
                            <p class="text-[10px] font-semibold text-gray-500">
                                GCash Number
                            </p>

                            <span class="text-sm font-medium text-gray-700">
                                {{ $paymentQr->gcash_number ?? 'No GCash number available' }}
                            </span>
                        </div>
                    </div>
                @else
                    <div
                        class="w-64 h-64 mx-auto border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center text-gray-500">
                        QR Code Not Available
                    </div>
                @endif

            </div>

            <!-- DIVIDER DESKTOP ONLY -->

            <div class="hidden lg:block border-r border-gray-300"></div>

            <!-- RIGHT SECTION -->

            <div class="flex-1">

                <!-- CONTACT -->

                <h3 class="font-bold text-lg lg:text-xl">
                    Need Help?
                </h3>

                <p class="text-xs text-gray-400 mb-3">
                    If you have any concerns regarding your registration or payment, you may contact us through:
                </p>

                <div class="space-y-3 mb-6">

                    <!-- CONTACT NUMBER -->
                    <div class="border rounded-lg px-4 py-3 flex items-center gap-3 w-fit">
                        <img src="{{ asset('Images/Auth/phone_call.png') }}" alt="Phone" class="w-5 h-5">

                        <span class="text-sm font-medium text-gray-700">
                            {{ $paymentQr->contact_number ?? 'No contact number available' }}
                        </span>
                    </div>

                    <!-- EMAIL -->
                    <div class="border rounded-lg px-4 py-3 flex items-center gap-3 w-fit">
                        <img src="{{ asset('Images/Auth/email.png') }}" alt="Email" class="w-5 h-5">

                        @if ($paymentQr?->email)
                            <a href="mailto:{{ $paymentQr->email }}"
                                class="text-sm font-medium text-gray-700 hover:text-[#163f5c]">
                                {{ $paymentQr->email }}
                            </a>
                        @else
                            <span class="text-sm font-medium text-gray-500">
                                No email available
                            </span>
                        @endif
                    </div>

                    <!-- FACEBOOK -->
                    <div class="border rounded-lg px-4 py-3 flex items-center gap-3 w-fit">
                        <img src="{{ asset('Images/Auth/facebook.png') }}" alt="Facebook" class="w-5 h-5">

                        @if ($paymentQr?->facebook_link)
                            <a href="{{ $paymentQr->facebook_link }}" target="_blank" rel="noopener noreferrer"
                                class="text-sm font-medium text-gray-700 hover:text-[#163f5c]">
                                {{ $paymentQr->facebook_link }}
                            </a>
                        @else
                            <span class="text-sm font-medium text-gray-500">
                                No Facebook link available
                            </span>
                        @endif
                    </div>

                </div>

                <div id="corDocumentContainer" class="mt-6">

                    <label class="block font-bold text-lg lg:text-xl mb-2">
                        Certificate of Registration (COR)
                    </label>

                    <p class="text-xs text-gray-400 mb-3">
                        Upload a copy of your Certificate of Registration for this semester.
                    </p>

                    <label id="corUploadBox" for="cor_document"
                        class="w-full max-w-[340px] h-[120px] bg-[#d8e1ea] border-2 border-dashed border-gray-400 rounded-xl flex flex-col items-center justify-center cursor-pointer hover:bg-[#cfd9e3] transition">

                        <div id="corUploadPlaceholder" class="flex flex-col items-center">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-[#163f5c] mb-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M7 16a4 4 0 01.88-7.903A5 5 0 0117.9 9A3.5 3.5 0 0118 16h-2m-4 0v-6m0 0l-3 3m3-3l3 3" />

                            </svg>

                            <div class="text-center">

                                <span class="block text-sm font-medium text-gray-700">
                                    Click to upload or drag and drop
                                </span>

                                <span class="block mt-1 text-xs text-gray-500">
                                    Accepted formats: JPG, JPEG, PNG, PDF
                                </span>

                                <span class="block text-xs text-gray-500">
                                    Maximum file size: 2 MB
                                </span>

                            </div>

                        </div>

                        <div id="corUploadedFile" class="hidden flex-col items-center justify-center text-center px-3">

                            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 mb-2">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />

                                </svg>

                            </div>

                            <span class="text-sm font-semibold text-green-700">
                                File uploaded successfully
                            </span>

                            <span id="cor-file-name" class="mt-1 text-xs font-medium text-[#163f5c] break-all">
                            </span>

                            <span class="mt-1 text-[10px] text-gray-500">
                                Click to replace file
                            </span>

                        </div>

                    </label>

                    <input id="cor_document" type="file" name="cor_document" accept=".jpg,.jpeg,.png,.pdf"
                        class="hidden">

                </div>

                <!-- PAYMENT MODE -->

                <div class="mb-6">

                    <label class="block font-bold text-lg lg:text-xl mb-2">

                        Payment Method

                    </label>

                    <p class="text-xs text-gray-400 mb-3">

                        Select how you completed your payment.

                    </p>

                    <select id="paymentMethod" name="payment_method"
                        class="w-full max-w-[340px] border rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#163f5c]"
                        required>

                        <option value="online">

                            Online Payment

                        </option>

                        <option value="cash">

                            Cash Payment

                        </option>

                    </select>

                </div>

                <!-- REFERENCE NUMBER -->

                <div id="referenceNumberContainer" class="mb-6">

                    <label class="block font-bold text-lg lg:text-xl mb-2">

                        Reference ID

                    </label>

                    <p class="text-xs text-gray-400 mb-3">

                        Enter the reference number or transaction ID from your payment.

                    </p>

                    <input type="text" id="referenceNumber" name="reference_number" placeholder="Enter reference ID"
                        maxlength="20" pattern="[A-Za-z0-9]+" autocomplete="off"
                        class="w-full max-w-[340px] border rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#163f5c]">

                </div>

                <!-- MEMBERSHIP PLAN -->

                <div class="mb-6">

                    <label class="block font-bold text-lg lg:text-xl mb-2">
                        Membership Plan
                    </label>

                    <p class="text-xs text-gray-400 mb-3">
                        Select the membership plan you want to apply for.
                    </p>

                    <div class="space-y-3">

                        @forelse($membershipFees as $fee)
                            <label
                                class="flex items-center gap-3 border rounded-lg px-4 py-3 cursor-pointer hover:border-[#163f5c]">

                                <input type="radio" name="fee_id" value="{{ $fee->id }}" class="text-[#163f5c]"
                                    required>

                                <div>

                                    <div class="font-medium">
                                        {{ $fee->title }}
                                    </div>

                                    <div class="text-xs text-gray-500">
                                        ₱{{ number_format($fee->amount, 2) }}
                                        •
                                        Valid for {{ $fee->duration_months }} months
                                    </div>

                                </div>

                            </label>

                        @empty

                            <div class="border rounded-lg p-4 text-sm text-red-600">
                                No membership plans are currently available.
                            </div>
                        @endforelse

                    </div>

                </div>

                <div id="proofOfPaymentContainer">

                    <label id="uploadBox" for="proof_of_payment"
                        class="w-full max-w-[340px] h-[120px] bg-[#d8e1ea] border-2 border-dashed border-gray-400 rounded-xl flex flex-col items-center justify-center cursor-pointer hover:bg-[#cfd9e3] transition">

                        <div id="uploadPlaceholder" class="flex flex-col items-center">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-[#163f5c] mb-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M7 16a4 4 0 01.88-7.903A5 5 0 0117.9 9A3.5 3.5 0 0118 16h-2m-4 0v-6m0 0l-3 3m3-3l3 3" />

                            </svg>

                            <div class="text-center">

                                <span class="block text-sm font-medium text-gray-700">
                                    Click to upload or drag and drop
                                </span>

                                <span class="block mt-1 text-xs text-gray-500">
                                    Accepted formats: JPG, JPEG, PNG, PDF
                                </span>

                                <span class="block text-xs text-gray-500">
                                    Maximum file size: 2 MB
                                </span>

                            </div>

                        </div>

                        <div id="uploadedFile" class="hidden flex-col items-center justify-center text-center px-3">

                            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-green-100 mb-2">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />

                                </svg>

                            </div>

                            <span class="text-sm font-semibold text-green-700">
                                File uploaded successfully
                            </span>

                            <span id="file-name" class="mt-1 text-xs font-medium text-[#163f5c] break-all">
                            </span>

                            <span class="mt-1 text-[10px] text-gray-500">
                                Click to replace file
                            </span>

                        </div>

                    </label>

                    <input id="proof_of_payment" type="file" name="proof_of_payment" accept=".jpg,.jpeg,.png,.pdf"
                        class="hidden">

                </div>



                <!-- BUTTONS -->

                <div class="flex gap-3 mt-8">

                    @if (isset($rejectedPayment))
                        <a href="{{ route('login') }}"
                            class="w-[120px] text-center border border-[#163f5c] text-[#163f5c] py-2 rounded-md font-medium">
                            Back
                        </a>
                    @else
                        <a href="{{ route('register.step3') }}"
                            class="w-[120px] text-center border border-[#163f5c] text-[#163f5c] py-2 rounded-md font-medium">
                            Back
                        </a>
                    @endif

                    <button type="submit" id="registerBtn" disabled
                        class="w-[160px] py-2 rounded-md text-white bg-gray-400 cursor-not-allowed font-medium">

                        @if (isset($rejectedPayment))
                            Resubmit Payment
                        @else
                            Register
                        @endif

                    </button>

                </div>

                <!-- TERMS -->

                <div class="flex items-start gap-2 mt-4">

                    <input type="checkbox" id="agreeTerms" name="agreement" value="1" class="hidden">

                    <label for="agreeTerms" class="cursor-pointer flex-shrink-0">

                        <img id="checkboxIcon" src="{{ asset('Images/Auth/unchecked.png') }}" alt="Checkbox"
                            class="w-5 h-5">

                    </label>

                    <label for="agreeTerms" class="text-xs cursor-pointer">

                        I agree to the

                        <button type="button" onclick="openTermsModal()" class="font-semibold">
                            Terms of Service
                        </button>

                        and

                        <button type="button" onclick="openPrivacyModal()" class="font-semibold">
                            Privacy Policy
                        </button>

                    </label>

                </div>

                <!-- LOGIN -->

                <div class="mt-4 text-sm">

                    Already have an account?

                    <a href="{{ route('login') }}" class="font-semibold italic">
                        Sign In
                    </a>

                </div>

            </div>

        </div>

    </form>

    <!-- TERMS MODAL -->

    <div id="termsModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

        <div
            class="flex h-[80vh] w-full max-w-[700px] flex-col overflow-hidden rounded-[24px] bg-white shadow-xl sm:h-[85vh] sm:max-w-[850px]">

            <!-- MODAL HEADER -->

            <div class="flex-shrink-0 px-6 pt-5 sm:px-8 sm:pt-7">

                <div class="flex items-center justify-end border-b border-gray-200 pb-3">

                    <button type="button" onclick="closeTermsModal()"
                        class="text-2xl font-light leading-none text-gray-500 transition hover:text-gray-800">

                        ×

                    </button>

                </div>

            </div>


            <!-- SCROLLABLE CONTENT -->

            <div class="flex-1 overflow-y-auto overscroll-contain px-6 pb-6 sm:px-8 sm:pb-8">

                <h2 class="mt-4 text-xl font-semibold text-gray-800 sm:text-2xl">

                    Terms and Conditions

                </h2>


                <p class="mt-3 text-sm leading-6 text-gray-500 sm:text-base sm:leading-7">

                    By registering and using BYTEHUB, you agree to the following terms:

                </p>


                <div class="mt-5 space-y-5 text-sm leading-6 text-gray-600 sm:text-base sm:leading-7">

                    <!-- 1. ELIGIBILITY -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            1. Eligibility

                        </strong>

                        <p class="mt-1">

                            BYTEHUB is intended solely for official members,
                            applicants, officers, advisers, and authorized users
                            of the CS-BYTE organization.

                        </p>

                    </div>


                    <!-- 2. USER RESPONSIBILITIES -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            2. User Responsibilities

                        </strong>

                        <p class="mt-1">

                            You agree to:

                        </p>

                        <ul class="mt-2 list-disc space-y-1 pl-5">

                            <li>

                                Provide complete and accurate registration information.

                            </li>

                            <li>

                                Keep your account credentials confidential.

                            </li>

                            <li>

                                Use the system responsibly and only for legitimate
                                organizational activities.

                            </li>

                            <li>

                                Respect fellow members when participating in
                                discussions and other collaborative features.

                            </li>

                        </ul>

                    </div>


                    <!-- 3. PROHIBITED ACTIVITIES -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            3. Prohibited Activities

                        </strong>

                        <p class="mt-1">

                            Users shall not:

                        </p>

                        <ul class="mt-2 list-disc space-y-1 pl-5">

                            <li>

                                Use another person's account.

                            </li>

                            <li>

                                Submit false or misleading information.

                            </li>

                            <li>

                                Attempt unauthorized access to any part of the system.

                            </li>

                            <li>

                                Upload or post offensive, abusive, defamatory,
                                or inappropriate content.

                            </li>

                            <li>

                                Disrupt or misuse any BYTEHUB feature.

                            </li>

                        </ul>

                    </div>


                    <!-- 4. ACCOUNT MANAGEMENT -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            4. Account Management

                        </strong>

                        <p class="mt-1">

                            Organization administrators may suspend or deactivate
                            accounts found to be violating these Terms and Conditions
                            or organizational policies.

                        </p>

                    </div>


                    <!-- 5. CHANGES TO THE SYSTEM -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            5. Changes to the System

                        </strong>

                        <p class="mt-1">

                            BYTEHUB administrators reserve the right to modify
                            system features, policies, or these Terms and Conditions
                            whenever necessary to improve system operations or comply
                            with applicable laws and organizational requirements.

                        </p>

                    </div>


                    <!-- 6. ACCEPTANCE -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            6. Acceptance

                        </strong>

                        <p class="mt-1">

                            By checking the consent box and clicking Create Account,
                            you confirm that you have read, understood, and agreed
                            to these Terms and Conditions and the BYTEHUB Privacy Notice.

                        </p>

                    </div>


                    <div class="border-t border-gray-200 pt-2">

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- PRIVACY MODAL -->

    <div id="privacyModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

        <div
            class="flex h-[80vh] w-full max-w-[700px] flex-col overflow-hidden rounded-[24px] bg-white shadow-xl sm:h-[85vh] sm:max-w-[850px]">

            <!-- MODAL HEADER -->

            <div class="flex-shrink-0 px-6 pt-5 sm:px-8 sm:pt-7">

                <div class="flex items-center justify-end border-b border-gray-200 pb-3">

                    <button type="button" onclick="closePrivacyModal()"
                        class="text-2xl font-light leading-none text-gray-500 transition hover:text-gray-800">

                        ×

                    </button>

                </div>

            </div>


            <!-- SCROLLABLE CONTENT -->

            <div class="flex-1 overflow-y-auto overscroll-contain px-6 pb-6 sm:px-8 sm:pb-8">

                <h2 class="mt-4 text-xl font-semibold text-gray-800 sm:text-2xl">

                    Privacy Policy

                </h2>


                <p class="mt-3 text-sm leading-6 text-gray-500 sm:text-base sm:leading-7">

                    BYTEHUB values your privacy and is committed to protecting
                    your personal information in accordance with the Data Privacy
                    Act of 2012 (Republic Act No. 10173).

                </p>


                <div class="mt-5 space-y-5 text-sm leading-6 text-gray-600 sm:text-base sm:leading-7">

                    <!-- 1. INFORMATION WE COLLECT -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            1. Information We Collect

                        </strong>

                        <p class="mt-1">

                            Upon registration, BYTEHUB may collect the
                            following personal information:

                        </p>

                        <ul class="mt-2 list-disc space-y-1 pl-5">

                            <li>

                                Full Name

                            </li>

                            <li>

                                Student Number

                            </li>

                            <li>

                                Email Address

                            </li>

                            <li>

                                Course and Year Level

                            </li>

                            <li>

                                Profile Photo, if uploaded

                            </li>

                            <li>

                                Other information necessary for organization management

                            </li>

                        </ul>

                    </div>


                    <!-- 2. PURPOSE OF COLLECTION -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            2. Purpose of Collection

                        </strong>

                        <p class="mt-1">

                            Your personal information is collected and processed
                            solely for legitimate organizational purposes, including:

                        </p>

                        <ul class="mt-2 list-disc space-y-1 pl-5">

                            <li>

                                Member registration and verification

                            </li>

                            <li>

                                Event registration and participation

                            </li>

                            <li>

                                Attendance monitoring through QR Code

                            </li>

                            <li>

                                Organization fee management

                            </li>

                            <li>

                                Discussion forums and communication

                            </li>

                            <li>

                                Meeting schedules and announcements

                            </li>

                        </ul>

                    </div>


                    <!-- 3. DATA PROTECTION -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            3. Data Protection

                        </strong>

                        <p class="mt-1">

                            Your information is stored securely within the
                            BYTEHUB database and is accessible only to authorized
                            CS-BYTE officers and designated system administrators.
                            Reasonable administrative, technical, and organizational
                            safeguards are implemented to help protect your personal
                            information from unauthorized access, disclosure,
                            alteration, or destruction.

                        </p>

                    </div>


                    <!-- 4. YOUR RIGHTS -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            4. Your Rights

                        </strong>

                        <p class="mt-1">

                            In accordance with the Data Privacy Act of 2012,
                            you may request to:

                        </p>

                        <ul class="mt-2 list-disc space-y-1 pl-5">

                            <li>

                                Access your personal information

                            </li>

                            <li>

                                Correct inaccurate information

                            </li>

                            <li>

                                Update your account information

                            </li>

                            <li>

                                Request deletion of your account, subject to
                                applicable organizational record-keeping requirements.

                            </li>

                        </ul>

                    </div>


                    <!-- 5. CONSENT -->

                    <div>

                        <strong class="font-semibold text-gray-800">

                            5. Consent

                        </strong>

                        <p class="mt-1">

                            By creating an account and using BYTEHUB, you acknowledge
                            that you have read this Privacy Notice and consent to the
                            collection and processing of your personal information
                            for the purposes stated above.

                        </p>

                    </div>


                    <div class="border-t border-gray-200 pt-2">

                    </div>

                </div>

            </div>

        </div>

    </div>

    @if ($paymentQr && $paymentQr->qr_code)
        <div id="qrModal" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4">

            <button onclick="closeQrModal()" class="absolute top-6 right-8 text-white text-4xl hover:text-gray-300">
                &times;
            </button>

            <img src="{{ Storage::url($paymentQr->qr_code) }}" alt="Payment QR"
                class="max-w-[90vw] max-h-[90vh] rounded-lg shadow-2xl">

        </div>
    @endif

    <script>
        const fileInput =
            document.getElementById('proof_of_payment');

        const proofOfPaymentContainer =
            document.getElementById('proofOfPaymentContainer');

        const checkbox =
            document.getElementById('agreeTerms');

        const registerBtn =
            document.getElementById('registerBtn');

        const checkboxIcon =
            document.getElementById('checkboxIcon');

        const placeholder =
            document.getElementById('uploadPlaceholder');

        const uploadedFile =
            document.getElementById('uploadedFile');

        const fileName =
            document.getElementById('file-name');

        const corFileInput =
            document.getElementById('cor_document');

        const corPlaceholder =
            document.getElementById('corUploadPlaceholder');

        const corUploadedFile =
            document.getElementById('corUploadedFile');

        const corFileName =
            document.getElementById('cor-file-name');

        const paymentMethod =
            document.getElementById('paymentMethod');

        const referenceNumber =
            document.getElementById('referenceNumber');

        const referenceNumberContainer =
            document.getElementById('referenceNumberContainer');

        function validateForm() {

            const method =
                paymentMethod.value;

            const hasAgreement =
                checkbox.checked;

            const hasFile =
                fileInput.files.length > 0;

            const hasCor =
                corFileInput.files.length > 0;

            const hasReferenceNumber =
                referenceNumber.value.trim().length > 0;

            let canRegister = false;

            if (method === 'online') {

                canRegister =
                    hasFile &&
                    hasCor &&
                    hasReferenceNumber &&
                    hasAgreement;

            } else if (method === 'cash') {

                canRegister =
                    hasFile &&
                    hasCor &&
                    hasAgreement;

            }

            if (canRegister) {

                registerBtn.disabled = false;

                registerBtn.classList.remove(
                    'bg-gray-400',
                    'cursor-not-allowed'
                );

                registerBtn.classList.add(
                    'bg-[#163f5c]'
                );

            } else {

                registerBtn.disabled = true;

                registerBtn.classList.add(
                    'bg-gray-400',
                    'cursor-not-allowed'
                );

                registerBtn.classList.remove(
                    'bg-[#163f5c]'
                );

            }

        }

        paymentMethod.addEventListener(
            'change',
            function() {

                if (paymentMethod.value === 'online') {

                    referenceNumberContainer.classList.remove(
                        'hidden'
                    );

                    referenceNumber.required = true;

                } else if (paymentMethod.value === 'cash') {

                    referenceNumberContainer.classList.add(
                        'hidden'
                    );

                    referenceNumber.required = false;

                    referenceNumber.value = '';

                }

                proofOfPaymentContainer.classList.remove(
                    'hidden'
                );

                fileInput.required = true;

                validateForm();

            }
        );

        referenceNumber.addEventListener(
            'input',
            function() {

                // Allow letters and numbers only
                this.value = this.value.replace(/[^A-Za-z0-9]/g, '');

                validateForm();

            }
        );

        fileInput.addEventListener(
            'change',
            function() {

                if (this.files.length > 0) {

                    fileName.textContent =
                        this.files[0].name;

                    placeholder.classList.add(
                        'hidden'
                    );

                    uploadedFile.classList.remove(
                        'hidden'
                    );

                } else {

                    placeholder.classList.remove(
                        'hidden'
                    );

                    uploadedFile.classList.add(
                        'hidden'
                    );

                }

                validateForm();

            }
        );

        corFileInput.addEventListener(
            'change',
            function() {

                if (this.files.length > 0) {

                    corFileName.textContent =
                        this.files[0].name;

                    corPlaceholder.classList.add(
                        'hidden'
                    );

                    corUploadedFile.classList.remove(
                        'hidden'
                    );

                } else {

                    corPlaceholder.classList.remove(
                        'hidden'
                    );

                    corUploadedFile.classList.add(
                        'hidden'
                    );

                }

                validateForm();

            }
        );

        checkbox.addEventListener(
            'change',
            function() {

                if (this.checked) {

                    checkboxIcon.src =
                        "{{ asset('Images/Auth/checkbox.png') }}";

                } else {

                    checkboxIcon.src =
                        "{{ asset('Images/Auth/unchecked.png') }}";

                }

                validateForm();

            }
        );

        paymentMethod.dispatchEvent(
            new Event('change')
        );

        function openTermsModal() {

            document
                .getElementById(
                    'termsModal'
                )
                .classList.remove(
                    'hidden'
                );

        }

        function closeTermsModal() {

            document
                .getElementById(
                    'termsModal'
                )
                .classList.add(
                    'hidden'
                );

        }

        function openPrivacyModal() {

            document
                .getElementById(
                    'privacyModal'
                )
                .classList.remove(
                    'hidden'
                );

        }

        function closePrivacyModal() {

            document
                .getElementById(
                    'privacyModal'
                )
                .classList.add(
                    'hidden'
                );

        }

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

        const qrModal =
            document.getElementById('qrModal');

        if (qrModal) {

            qrModal.addEventListener(
                'click',
                function(e) {

                    if (e.target === this) {

                        closeQrModal();

                    }

                }
            );

        }
    </script>

@endsection
