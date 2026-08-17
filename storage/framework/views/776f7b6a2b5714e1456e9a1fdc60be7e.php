    

    <?php $__env->startSection('page-title', 'Complete Payment'); ?>

    <?php $__env->startSection('page-subtitle'); ?>
        Please scan the QR code below to make a payment and upload your proof of payment.
    <?php $__env->stopSection(); ?>

    <?php $__env->startSection('progress'); ?>
        <?php if (isset($component)) { $__componentOriginalc1838dab69175fa625a76ca35492c358 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1838dab69175fa625a76ca35492c358 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.progress-bar','data' => ['step' => 4]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('progress-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['step' => 4]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc1838dab69175fa625a76ca35492c358)): ?>
<?php $attributes = $__attributesOriginalc1838dab69175fa625a76ca35492c358; ?>
<?php unset($__attributesOriginalc1838dab69175fa625a76ca35492c358); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc1838dab69175fa625a76ca35492c358)): ?>
<?php $component = $__componentOriginalc1838dab69175fa625a76ca35492c358; ?>
<?php unset($__componentOriginalc1838dab69175fa625a76ca35492c358); ?>
<?php endif; ?>
    <?php $__env->stopSection(); ?>

    <?php $__env->startSection('content'); ?>

        <form method="POST" action="<?php echo e(route('register.complete')); ?>" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <div class="flex flex-col lg:flex-row gap-8">

                <!-- LEFT SECTION -->

                <div class="w-full lg:w-[280px]">

                    <h3 class="font-bold text-xl lg:text-2xl mb-4 text-center lg:text-left">
                        Scan to Pay
                    </h3>

                    <?php if($paymentQr && $paymentQr->qr_code): ?>
                        <img src="<?php echo e(Storage::url($paymentQr->qr_code)); ?>" alt="Payment QR" onclick="openQrModal()"
                            class="w-80 h-80 lg:w-96 lg:h-96 object-contain mx-auto cursor-zoom-in transition hover:scale-105">
                    <?php else: ?>
                        <div
                            class="w-64 h-64 mx-auto border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center text-gray-500">
                            QR Code Not Available
                        </div>
                    <?php endif; ?>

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

                        <!-- Contact Number -->

                        <div class="border rounded-lg px-4 py-3 flex items-center gap-3 w-fit">

                            <img src="<?php echo e(asset('Images/Auth/phone_call.png')); ?>" alt="Phone" class="w-5 h-5">

                            <span class="text-sm font-medium">
                                <?php echo e($paymentQr->contact_number ?? 'No contact number available'); ?>

                            </span>

                        </div>

                        <!-- Email -->

                        <div class="border rounded-lg px-4 py-3 flex items-center gap-3 w-fit">

                            <img src="<?php echo e(asset('Images/Auth/email_icon.png')); ?>" alt="Email" class="w-5 h-5">

                            <a href="mailto:csbyte.bulsu.mc@gmail.com"
                                class="text-sm font-medium text-blue-600 hover:underline">

                                csbyte.bulsu.mc@gmail.com

                            </a>

                        </div>

                        <!-- Facebook -->

                        <div class="border rounded-lg px-4 py-3 flex items-center gap-3 w-fit">

                            <img src="<?php echo e(asset('Images/Auth/facebook.png')); ?>" alt="Facebook" class="w-5 h-5">

                            <a href="https://www.facebook.com/CSBYTEofficial" target="_blank"
                                class="text-sm font-medium text-blue-600 hover:underline">

                                facebook.com/CSBYTEofficial

                            </a>

                        </div>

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

                            <?php $__empty_1 = true; $__currentLoopData = $membershipFees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <label
                                    class="flex items-center gap-3 border rounded-lg px-4 py-3 cursor-pointer hover:border-[#163f5c]">

                                    <input type="radio" name="fee_id" value="<?php echo e($fee->id); ?>" class="text-[#163f5c]"
                                        required>

                                    <div>

                                        <div class="font-medium">
                                            <?php echo e($fee->title); ?>

                                        </div>

                                        <div class="text-xs text-gray-500">
                                            ₱<?php echo e(number_format($fee->amount, 2)); ?>

                                            •
                                            Valid for <?php echo e($fee->duration_months); ?> months
                                        </div>

                                    </div>

                                </label>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                <div class="border rounded-lg p-4 text-sm text-red-600">
                                    No membership plans are currently available.
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>

                    <!-- UPLOAD -->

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


                        <div id="uploadedFile" class="hidden flex flex-col items-center text-center px-3">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-[#163f5c] mb-2"
                                fill="currentColor" viewBox="0 0 24 24">

                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zm0 2.5L18.5 9H14z" />

                            </svg>

                            <span id="file-name" class="text-sm font-medium text-[#163f5c] break-all">

                            </span>

                        </div>

                    </label>


                    <input id="proof_of_payment" type="file" name="proof_of_payment" accept=".jpg,.jpeg,.png,.pdf"
                        class="hidden" required>

                    <!-- BUTTONS -->

                    <div class="flex gap-3 mt-8">

                        <a href="<?php echo e(route('register.step3')); ?>"
                            class="w-[120px] text-center border border-[#163f5c] text-[#163f5c] py-2 rounded-md font-medium">
                            Back
                        </a>

                        <button type="submit" id="registerBtn" disabled
                            class="w-[160px] py-2 rounded-md text-white bg-gray-400 cursor-not-allowed font-medium">
                            Register
                        </button>

                    </div>

                    <!-- TERMS -->

                    <div class="flex items-start gap-2 mt-4">

                        <input type="checkbox" id="agreeTerms" name="agreement" value="1" class="hidden">

                        <label for="agreeTerms" class="cursor-pointer flex-shrink-0">

                            <img id="checkboxIcon" src="<?php echo e(asset('Images/Auth/unchecked.png')); ?>" alt="Checkbox"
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

                        <a href="<?php echo e(route('login')); ?>" class="font-semibold italic">
                            Sign In
                        </a>

                    </div>

                </div>

            </div>

        </form>

        <!-- TERMS MODAL -->

        <div id="termsModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">

            <div class="bg-white rounded-[30px] w-full max-w-[420px] max-h-[90vh] overflow-y-auto p-7 shadow-xl">

                <div class="flex justify-end mb-4">

                    <button type="button" onclick="closeTermsModal()" class="text-[#163f5c] text-2xl font-light">
                        ✕
                    </button>

                </div>

                <h2 class="text-[16px] font-bold text-gray-800 mb-2">
                    Terms of Service
                </h2>

                <p class="text-[11px] text-gray-500 leading-4 mb-8">
                    By creating an account and using this system, you agree to the following terms:
                </p>

                <div class="space-y-5 text-[11px] text-gray-600 leading-4">

                    <div>
                        <strong>1. Account Responsibility</strong>
                        <p>
                            You are responsible for maintaining the confidentiality of your account credentials.
                            Any activity under your account is your responsibility.
                        </p>
                    </div>

                    <div>
                        <strong>2. Accurate Information</strong>
                        <p>
                            All information provided during registration must be true and updated.
                            Providing false information may result in account suspension.
                        </p>
                    </div>

                    <div>
                        <strong>3. Proper Use</strong>
                        <p>
                            This platform is intended for academic and organizational purposes only.
                            Any misuse, including harassment, spamming, or unauthorized access,
                            is strictly prohibited.
                        </p>
                    </div>

                    <div>
                        <strong>4. Privacy</strong>
                        <p>
                            Your personal data will be handled securely and will only be used
                            for system-related purposes in accordance with data privacy policies.
                        </p>
                    </div>

                    <div>
                        <strong>5. Content and Conduct</strong>
                        <p>
                            Users must respect other members. Any inappropriate, offensive,
                            or harmful content may be removed and may lead to account restrictions.
                        </p>
                    </div>

                    <div>
                        <strong>6. System Access</strong>
                        <p>
                            The organization reserves the right to modify, suspend,
                            or terminate access to the system at any time.
                        </p>
                    </div>

                    <div>
                        <strong>7. Agreement</strong>
                        <p>
                            By clicking "I Agree", you confirm that you have read and accepted
                            these Terms of Service.
                        </p>
                    </div>

                </div>

            </div>

        </div>

        <!-- PRIVACY MODAL -->

        <div id="privacyModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">

            <div class="bg-white rounded-[30px] w-full max-w-[420px] max-h-[90vh] overflow-y-auto p-7 shadow-xl">

                <div class="flex justify-end mb-4">

                    <button type="button" onclick="closePrivacyModal()" class="text-[#163f5c] text-2xl font-light">
                        ✕
                    </button>

                </div>

                <h2 class="text-[16px] font-bold text-gray-800 mb-2">
                    Privacy Policy
                </h2>

                <p class="text-[11px] text-gray-500 leading-4 mb-8">
                    Your privacy is important to us.
                </p>

                <div class="space-y-5 text-[11px] text-gray-600 leading-4">

                    <div>
                        <strong>1. Information We Collect</strong>
                        <p>
                            We collect personal information that you provide during registration,
                            such as your name, email address, student details, and other necessary information.
                        </p>
                    </div>

                    <div>
                        <strong>2. How We Use Your Information</strong>
                        <p>
                            Your information is used solely for system access, academic purposes,
                            and organizational activities within CS-BYTE.
                        </p>
                    </div>

                    <div>
                        <strong>3. Data Protection</strong>
                        <p>
                            We implement appropriate security measures to protect your personal data.
                        </p>
                    </div>

                    <div>
                        <strong>4. Data Sharing</strong>
                        <p>
                            We do not sell or share your personal information with third parties.
                        </p>
                    </div>

                    <div>
                        <strong>5. Your Rights</strong>
                        <p>
                            You have the right to access, update, or request deletion of your personal data.
                        </p>
                    </div>

                    <div>
                        <strong>6. Cookies and Tracking</strong>
                        <p>
                            We may use cookies to improve system performance and user experience.
                        </p>
                    </div>

                    <div>
                        <strong>7. Changes to This Policy</strong>
                        <p>
                            We may update this Privacy Policy from time to time.
                        </p>
                    </div>

                </div>

            </div>

        </div>

        <?php if($paymentQr && $paymentQr->qr_code): ?>
            <div id="qrModal" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4">

                <button onclick="closeQrModal()" class="absolute top-6 right-8 text-white text-4xl hover:text-gray-300">
                    &times;
                </button>

                <img src="<?php echo e(Storage::url($paymentQr->qr_code)); ?>" alt="Payment QR"
                    class="max-w-[90vw] max-h-[90vh] rounded-lg shadow-2xl">

            </div>
        <?php endif; ?>

        <script>
            const fileInput =
                document.getElementById('proof_of_payment');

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

            const paymentMethod =
                document.getElementById('paymentMethod');

            const uploadBox =
                document.getElementById('uploadBox');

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

                const hasReferenceNumber =
                    referenceNumber.value.trim().length > 0;

                let canRegister = false;

                if (method === 'online') {

                    canRegister =
                        hasFile &&
                        hasReferenceNumber &&
                        hasAgreement;

                } else {

                    canRegister =
                        hasFile &&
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

                    } else {

                        referenceNumberContainer.classList.add(
                            'hidden'
                        );

                        referenceNumber.required = false;

                        referenceNumber.value = '';

                    }

                    validateForm();

                }
            );

            referenceNumber.addEventListener(
                'input',
                function() {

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


            checkbox.addEventListener(
                'change',
                function() {

                    if (this.checked) {

                        checkboxIcon.src =
                            "<?php echo e(asset('Images/Auth/checkbox.png')); ?>";

                    } else {

                        checkboxIcon.src =
                            "<?php echo e(asset('Images/Auth/unchecked.png')); ?>";
                    }

                    validateForm();
                }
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


            paymentMethod.dispatchEvent(
                new Event('change')
            );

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

    <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.registration', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/auth/register/step4.blade.php ENDPATH**/ ?>