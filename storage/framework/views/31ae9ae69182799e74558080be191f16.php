

<?php $__env->startSection('progress'); ?>
    <?php if (isset($component)) { $__componentOriginalc1838dab69175fa625a76ca35492c358 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1838dab69175fa625a76ca35492c358 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.progress-bar','data' => ['step' => 3]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('progress-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['step' => 3]); ?>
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

<?php $__env->startSection('page-title', 'Register new account'); ?>

<?php $__env->startSection('page-subtitle'); ?>
    Join ByteHub and start connecting, creating, and collaborating in one place.
<?php $__env->stopSection(); ?>

<h2 class="text-2xl font-bold text-gray-800 mb-10">
    Account Details
</h2>

<form method="POST" action="<?php echo e(url('/register/step-3')); ?>">
    <?php echo csrf_field(); ?>

    <div class="max-w-[700px] mx-auto">

        <!-- ROW 1 -->

        <div class="grid grid-cols-2 gap-8">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Username <span class="text-red-500">*</span>
                </label>

                <input id="username" type="text" name="username" minlength="4" maxlength="30"
                    value="<?php echo e(old('username', session('registration.account.username'))); ?>"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm" placeholder="juan_D"
                    required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Email Address <span class="text-red-500">*</span>
                </label>

                <input id="email" type="email" name="email" maxlength="254"
                    value="<?php echo e(old('email', session('registration.account.email'))); ?>"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm"
                    placeholder="eg., juandelacruz@gmail.com" required>

            </div>

        </div>

        <!-- ROW 2 -->

        <div class="grid grid-cols-2 gap-8 mt-6">

            <!-- PASSWORD -->

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Password <span class="text-red-500">*</span>
                </label>

                <div class="relative">

                    <input id="password" type="password" name="password" minlength="8" maxlength="64"
                        placeholder="Enter your password"
                        class="w-full h-[42px] border border-gray-400 rounded-md px-3 pr-12 text-sm" required>

                    <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2">

                        <img id="passwordIcon" src="<?php echo e(asset('Images/Auth/show_password.png')); ?>" alt="Show Password"
                            class="w-5 h-5 object-contain">

                    </button>

                </div>

                <!-- PASSWORD REQUIREMENTS -->

                <p id="passwordRequirement" class="text-xs mt-2"></p>

            </div>

            <!-- CONFIRM PASSWORD -->

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Re-enter Password <span class="text-red-500">*</span>
                </label>

                <div class="relative">

                    <input id="password_confirmation" type="password" name="password_confirmation" maxlength="64"
                        placeholder="Re-enter your password"
                        class="w-full h-[42px] border border-gray-400 rounded-md px-3 pr-12 text-sm" required>

                    <button type="button" id="toggleConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2">

                        <img id="confirmPasswordIcon" src="<?php echo e(asset('Images/Auth/show_password.png')); ?>"
                            alt="Show Password" class="w-5 h-5 object-contain">

                    </button>

                </div>

                <p id="passwordMatch" class="text-xs mt-2"></p>

            </div>

        </div>

        <!-- OTP -->

        <div class="mt-6">

            <label class="block text-sm text-gray-700 mb-2">
                Authentication Code <span class="text-red-500">*</span>
            </label>

            <div class="flex gap-3">

                <input id="otp" type="text" name="otp" maxlength="6" inputmode="numeric"
                    autocomplete="one-time-code" placeholder="Enter 6-digit code"
                    class="w-[220px] h-[42px] border border-gray-400 rounded-md px-3 text-sm" disabled>

            </div>

            <!-- SEND / RESEND OTP -->

            <button id="sendOtpBtn" type="button" class="mt-3 bg-[#5E7A94] text-white px-6 py-2 rounded shadow">
                Send OTP
            </button>

            <!-- VERIFY OTP -->

            <button id="verifyOtpBtn" type="button"
                class="hidden mt-3 bg-green-600 text-white px-6 py-2 rounded shadow disabled:opacity-50 disabled:cursor-not-allowed"
                disabled>
                Verify OTP
            </button>

            <p id="otpMessage" class="mt-2 text-sm">
            </p>

        </div>

    </div>

    <!-- BUTTONS -->

    <div class="flex justify-center items-center gap-6 mt-8">

        <a href="<?php echo e(route('register.step2')); ?>"
            class="border border-[#163f5c] text-[#163f5c] px-10 py-2 rounded-md font-medium">
            Back
        </a>

        <button id="nextBtn" type="submit"
            class="bg-[#163f5c] text-white px-16 py-2 rounded-md font-medium disabled:opacity-50 disabled:cursor-not-allowed">
            Next
        </button>

    </div>

    <!-- LOGIN -->

    <div class="text-center mt-5">

        <span class="text-sm text-gray-600">
            Already have an account?
        </span>

        <a href="<?php echo e(route('login')); ?>" class="font-semibold italic text-sm">
            Sign In
        </a>

    </div>

</form>

<script>
    /*
    |--------------------------------------------------------------------------
    | OTP ELEMENTS
    |--------------------------------------------------------------------------
    */

    const sendBtn =
        document.getElementById('sendOtpBtn');

    const verifyBtn =
        document.getElementById('verifyOtpBtn');

    const nextBtn =
        document.getElementById('nextBtn');

    const email =
        document.getElementById('email');

    const otp =
        document.getElementById('otp');

    const message =
        document.getElementById('otpMessage');


    /*
    |--------------------------------------------------------------------------
    | OTP INPUT
    |--------------------------------------------------------------------------
    */

    otp.addEventListener('input', function() {

        /*
        |----------------------------------------------------------------------
        | ALLOW NUMBERS ONLY
        |----------------------------------------------------------------------
        */

        this.value =
            this.value.replace(/\D/g, '').slice(0, 6);


        /*
        |----------------------------------------------------------------------
        | ENABLE VERIFY WHEN OTP IS ENTERED
        |----------------------------------------------------------------------
        */

        if (this.value.length > 0) {

            verifyBtn.disabled = false;

        } else {

            verifyBtn.disabled = true;

        }

    });


    /*
    |--------------------------------------------------------------------------
    | OTP - SEND
    |--------------------------------------------------------------------------
    */

    sendBtn.addEventListener('click', async function() {

        /*
        |----------------------------------------------------------------------
        | PREVENT MULTIPLE CLICKS
        |----------------------------------------------------------------------
        */

        if (sendBtn.disabled) {
            return;
        }


        /*
        |----------------------------------------------------------------------
        | REQUIRE EMAIL
        |----------------------------------------------------------------------
        */

        if (!email.value.trim()) {

            message.innerHTML =
                'Please enter your email address first.';

            message.className =
                'mt-2 text-red-600 text-sm';

            email.focus();

            return;

        }


        /*
        |----------------------------------------------------------------------
        | DISABLE IMMEDIATELY
        |----------------------------------------------------------------------
        */

        sendBtn.disabled = true;

        sendBtn.innerHTML =
            'Sending...';

        message.innerHTML =
            '';


        try {

            const response = await fetch(
                "<?php echo e(route('register.send-otp')); ?>", {

                    method: "POST",

                    headers: {

                        "Content-Type": "application/json",

                        "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>",

                        "Accept": "application/json"

                    },

                    body: JSON.stringify({

                        email: email.value.trim()

                    })

                }
            );


            const data =
                await response.json().catch(() => ({}));


            /*
            |----------------------------------------------------------------------
            | REQUEST FAILED
            |----------------------------------------------------------------------
            */

            if (!response.ok || !data.success) {

                sendBtn.disabled = false;

                sendBtn.innerHTML =
                    'Send OTP';

                message.innerHTML =
                    data.message ??
                    'Unable to send OTP.';

                message.className =
                    'mt-2 text-red-600 text-sm';

                return;

            }


            /*
            |----------------------------------------------------------------------
            | OTP SENT SUCCESSFULLY
            |----------------------------------------------------------------------
            */

            message.innerHTML =
                data.message ??
                'OTP sent successfully.';

            message.className =
                'mt-2 text-green-600 text-sm';


            /*
            |----------------------------------------------------------------------
            | ENABLE OTP INPUT
            |----------------------------------------------------------------------
            */

            otp.disabled = false;

            otp.focus();


            /*
            |----------------------------------------------------------------------
            | SHOW VERIFY BUTTON
            |----------------------------------------------------------------------
            */

            verifyBtn.classList.remove('hidden');

            verifyBtn.disabled = true;


            /*
            |----------------------------------------------------------------------
            | 60 SECOND RESEND COOLDOWN
            |----------------------------------------------------------------------
            */

            let seconds = 60;

            sendBtn.innerHTML =
                'Resend (' + seconds + ')';

            sendBtn.disabled = true;


            const timer =
                setInterval(function() {

                    seconds--;


                    if (seconds > 0) {

                        sendBtn.innerHTML =
                            'Resend (' + seconds + ')';

                    } else {

                        clearInterval(timer);

                        sendBtn.disabled = false;

                        sendBtn.innerHTML =
                            'Resend OTP';

                    }

                }, 1000);


        } catch (error) {

            /*
            |----------------------------------------------------------------------
            | NETWORK ERROR
            |----------------------------------------------------------------------
            */

            sendBtn.disabled = false;

            sendBtn.innerHTML =
                'Send OTP';

            message.innerHTML =
                'Unable to connect to the server. Please try again.';

            message.className =
                'mt-2 text-red-600 text-sm';

            console.error(
                'OTP send error:',
                error
            );

        }

    });


    /*
    |--------------------------------------------------------------------------
    | OTP - VERIFY
    |--------------------------------------------------------------------------
    */

    verifyBtn.addEventListener('click', async function() {

        /*
        |----------------------------------------------------------------------
        | REQUIRE OTP
        |----------------------------------------------------------------------
        */

        if (!otp.value.trim()) {

            message.innerHTML =
                'Please enter the OTP first.';

            message.className =
                'mt-2 text-red-600 text-sm';

            otp.focus();

            return;

        }


        /*
        |----------------------------------------------------------------------
        | DISABLE VERIFY BUTTON
        |----------------------------------------------------------------------
        */

        verifyBtn.disabled = true;

        verifyBtn.innerHTML =
            'Verifying...';


        try {

            const response = await fetch(
                "<?php echo e(route('register.verify-otp')); ?>", {

                    method: "POST",

                    headers: {

                        "Content-Type": "application/json",

                        "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>",

                        "Accept": "application/json"

                    },

                    body: JSON.stringify({

                        email: email.value.trim(),

                        otp: otp.value.trim()

                    })

                }
            );


            const data =
                await response.json().catch(() => ({}));


            /*
            |----------------------------------------------------------------------
            | OTP VERIFIED
            |----------------------------------------------------------------------
            */

            if (response.ok && data.success) {

                message.innerHTML =
                    'Email verified successfully.';

                message.className =
                    'mt-2 text-green-600 text-sm';


                /*
                |----------------------------------------------------------------------
                | ENABLE NEXT BUTTON
                |----------------------------------------------------------------------
                */

                nextBtn.disabled =
                    false;


                /*
                |----------------------------------------------------------------------
                | LOCK VERIFIED FIELDS
                |----------------------------------------------------------------------
                */

                email.readOnly =
                    true;

                otp.readOnly =
                    true;


                /*
                |----------------------------------------------------------------------
                | DISABLE OTP ACTIONS
                |----------------------------------------------------------------------
                */

                sendBtn.disabled =
                    true;

                verifyBtn.disabled =
                    true;

                verifyBtn.innerHTML =
                    'Verified';


                return;

            }


            /*
            |----------------------------------------------------------------------
            | INVALID OTP
            |----------------------------------------------------------------------
            */

            verifyBtn.disabled =
                false;

            verifyBtn.innerHTML =
                'Verify OTP';

            message.innerHTML =
                data.message ??
                'Invalid OTP.';

            message.className =
                'mt-2 text-red-600 text-sm';


        } catch (error) {

            verifyBtn.disabled =
                false;

            verifyBtn.innerHTML =
                'Verify OTP';

            message.innerHTML =
                'Unable to connect to the server. Please try again.';

            message.className =
                'mt-2 text-red-600 text-sm';

            console.error(
                'OTP verification error:',
                error
            );

        }

    });


    /*
    |--------------------------------------------------------------------------
    | OTHER ELEMENTS
    |--------------------------------------------------------------------------
    */

    const username =
        document.getElementById('username');

    const password =
        document.getElementById('password');

    const confirmPassword =
        document.getElementById('password_confirmation');

    const passwordIcon =
        document.getElementById('passwordIcon');

    const confirmPasswordIcon =
        document.getElementById('confirmPasswordIcon');

    const passwordRequirement =
        document.getElementById('passwordRequirement');

    const passwordMatch =
        document.getElementById('passwordMatch');


    /*
    |--------------------------------------------------------------------------
    | PASSWORD ICONS
    |--------------------------------------------------------------------------
    */

    const showPasswordIcon =
        "<?php echo e(asset('Images/Auth/show_password.png')); ?>";

    const hidePasswordIcon =
        "<?php echo e(asset('Images/Auth/hide_password.png')); ?>";


    /*
    |--------------------------------------------------------------------------
    | SHOW / HIDE PASSWORD
    |--------------------------------------------------------------------------
    */

    document.getElementById('togglePassword').onclick =
        function() {

            if (password.type === 'password') {

                password.type =
                    'text';

                passwordIcon.src =
                    hidePasswordIcon;

                passwordIcon.alt =
                    'Hide Password';

            } else {

                password.type =
                    'password';

                passwordIcon.src =
                    showPasswordIcon;

                passwordIcon.alt =
                    'Show Password';

            }

        };


    /*
    |--------------------------------------------------------------------------
    | SHOW / HIDE CONFIRM PASSWORD
    |--------------------------------------------------------------------------
    */

    document.getElementById('toggleConfirmPassword').onclick =
        function() {

            if (confirmPassword.type === 'password') {

                confirmPassword.type =
                    'text';

                confirmPasswordIcon.src =
                    hidePasswordIcon;

                confirmPasswordIcon.alt =
                    'Hide Password';

            } else {

                confirmPassword.type =
                    'password';

                confirmPasswordIcon.src =
                    showPasswordIcon;

                confirmPasswordIcon.alt =
                    'Show Password';

            }

        };


    /*
    |--------------------------------------------------------------------------
    | USERNAME
    |--------------------------------------------------------------------------
    */

    username.addEventListener('input', function() {

        this.value =
            this.value.replace(
                /[^a-zA-Z0-9._]/g,
                ''
            );

    });


    /*
    |--------------------------------------------------------------------------
    | PASSWORD REQUIREMENTS
    |--------------------------------------------------------------------------
    */

    function checkPasswordRequirements() {

        const value =
            password.value;

        const missingRequirements = [];


        if (value.length < 8) {

            missingRequirements.push(
                'at least 8 characters'
            );

        }


        if (!/[A-Z]/.test(value)) {

            missingRequirements.push(
                '1 uppercase letter'
            );

        }


        if (!/[a-z]/.test(value)) {

            missingRequirements.push(
                '1 lowercase letter'
            );

        }


        if (!/[0-9]/.test(value)) {

            missingRequirements.push(
                '1 number'
            );

        }


        if (!/[@$!%*?&^#()_\-+=]/.test(value)) {

            missingRequirements.push(
                '1 special character'
            );

        }


        if (!value) {

            passwordRequirement.innerHTML =
                '';

            passwordRequirement.className =
                'text-xs mt-2';

            return;

        }


        if (missingRequirements.length === 0) {

            passwordRequirement.innerHTML =
                'Strong password';

            passwordRequirement.className =
                'text-xs mt-2 text-green-600';

            return;

        }


        passwordRequirement.innerHTML =
            'Needs ' +
            missingRequirements.join(', ');

        passwordRequirement.className =
            'text-xs mt-2 text-red-600';

    }


    /*
    |--------------------------------------------------------------------------
    | PASSWORD MATCH
    |--------------------------------------------------------------------------
    */

    function checkPasswordMatch() {

        const passwordValue =
            password.value;

        const confirmValue =
            confirmPassword.value;


        if (!confirmValue) {

            passwordMatch.innerHTML =
                '';

            passwordMatch.classList.remove(
                'text-green-600',
                'text-red-600'
            );

            return;

        }


        if (passwordValue === confirmValue) {

            passwordMatch.innerHTML =
                'Passwords match';

            passwordMatch.classList.remove(
                'text-red-600'
            );

            passwordMatch.classList.add(
                'text-green-600'
            );

        } else {

            passwordMatch.innerHTML =
                'Passwords do not match';

            passwordMatch.classList.remove(
                'text-green-600'
            );

            passwordMatch.classList.add(
                'text-red-600'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | PASSWORD INPUT
    |--------------------------------------------------------------------------
    */

    password.addEventListener('input', function() {

        checkPasswordRequirements();

        checkPasswordMatch();

    });


    /*
    |--------------------------------------------------------------------------
    | CONFIRM PASSWORD INPUT
    |--------------------------------------------------------------------------
    */

    confirmPassword.addEventListener(
        'input',
        function() {

            checkPasswordMatch();

        }
    );
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.registration', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/auth/register/step3.blade.php ENDPATH**/ ?>