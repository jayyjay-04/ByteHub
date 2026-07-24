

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
                    Username
                </label>

                <input type="text" name="username"
                    value="<?php echo e(old('username', session('registration.account.username'))); ?>"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm" required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Email Address
                </label>
                <input id="email" type="email" name="email"
                    value="<?php echo e(old('email', session('registration.account.email'))); ?>"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm"
                    placeholder="example@gmail.com" required>

            </div>

        </div>

        <!-- ROW 2 -->

        <div class="grid grid-cols-2 gap-8 mt-6">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Password
                </label>

                <input type="password" name="password"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm" required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Re-enter Password
                </label>

                <input type="password" name="password_confirmation"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm" required>

            </div>

        </div>

        <!-- OTP -->

        <div class="mt-6">

            <label class="block text-sm text-gray-700 mb-2">
                Authentication Code
            </label>

            <div class="flex gap-3">

                <input id="otp" type="text" name="otp" maxlength="6"
                    class="w-[220px] h-[42px] border border-gray-400 rounded-md px-3 text-sm">

                <button id="verifyOtpBtn" type="button" class="bg-green-600 text-white px-6 rounded shadow">

                    Verify OTP

                </button>

            </div>

            <button id="sendOtpBtn" type="button" class="mt-3 bg-[#5E7A94] text-white px-6 py-2 rounded shadow">

                Send OTP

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

    </div>

</form>

<script>
    const sendBtn = document.getElementById('sendOtpBtn');

    const verifyBtn = document.getElementById('verifyOtpBtn');

    const nextBtn = document.getElementById('nextBtn');

    const email = document.getElementById('email');

    const otp = document.getElementById('otp');

    const message = document.getElementById('otpMessage');

    sendBtn.addEventListener('click', async function() {

        message.innerHTML = '';

        const response = await fetch("<?php echo e(route('register.send-otp')); ?>", {

            method: "POST",

            headers: {

                "Content-Type": "application/json",

                "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"

            },

            body: JSON.stringify({

                email: email.value

            })

        });

        const data = await response.json();

        message.innerHTML = data.message;

        if (data.success) {

            message.className = "mt-2 text-green-600 text-sm";

            let seconds = 60;

            sendBtn.disabled = true;

            const timer = setInterval(function() {

                sendBtn.innerHTML = "Resend (" + seconds + ")";

                seconds--;

                if (seconds < 0) {

                    clearInterval(timer);

                    sendBtn.disabled = false;

                    sendBtn.innerHTML = "Send OTP";

                }

            }, 1000);

        } else {

            message.className = "mt-2 text-red-600 text-sm";

        }

    });

    verifyBtn.addEventListener('click', async function() {

        const response = await fetch("<?php echo e(route('register.verify-otp')); ?>", {

            method: "POST",

            headers: {

                "Content-Type": "application/json",

                "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"

            },

            body: JSON.stringify({

                email: email.value,

                otp: otp.value

            })

        });

        const data = await response.json();

        if (data.success) {

            message.innerHTML = "Email verified successfully.";

            message.className = "mt-2 text-green-600 text-sm";

            nextBtn.disabled = false;

            email.readOnly = true;

            sendBtn.disabled = true;

            verifyBtn.disabled = true;

            otp.readOnly = true;

        } else {

            message.innerHTML = data.message;

            message.className = "mt-2 text-red-600 text-sm";

        }

    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.registration', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/auth/register/step3.blade.php ENDPATH**/ ?>