<!DOCTYPE html>
<html lang="en">

<?php if (isset($component)) { $__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-error','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3)): ?>
<?php $attributes = $__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3; ?>
<?php unset($__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3)): ?>
<?php $component = $__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3; ?>
<?php unset($__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3); ?>
<?php endif; ?>

<?php if (isset($component)) { $__componentOriginal9d684e94d8294933a712f81f8101e557 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d684e94d8294933a712f81f8101e557 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-success','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-success'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d684e94d8294933a712f81f8101e557)): ?>
<?php $attributes = $__attributesOriginal9d684e94d8294933a712f81f8101e557; ?>
<?php unset($__attributesOriginal9d684e94d8294933a712f81f8101e557); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d684e94d8294933a712f81f8101e557)): ?>
<?php $component = $__componentOriginal9d684e94d8294933a712f81f8101e557; ?>
<?php unset($__componentOriginal9d684e94d8294933a712f81f8101e557); ?>
<?php endif; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">

    <title>ByteHub Login</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="min-h-screen overflow-hidden bg-[#eef0f3]">

    <div class="relative min-h-screen overflow-hidden">

        <!-- MOBILE BACKGROUND DESIGN -->
        <div class="absolute inset-0 overflow-hidden lg:hidden">

            <!-- LIGHT BACKGROUND -->
            <div class="absolute inset-0 bg-[#eef0f3]"></div>

            <!-- TOP RIGHT CIRCLE -->
            <div
                class="absolute
                       right-[-180px]
                       top-[120px]
                       h-[500px]
                       w-[500px]
                       rounded-full
                       bg-[#dce6ee]">
            </div>

            <!-- LEFT LOWER CIRCLE -->
            <div
                class="absolute
                       left-[-280px]
                       bottom-[-120px]
                       h-[650px]
                       w-[650px]
                       rounded-full
                       bg-[#9fb8cc]">
            </div>

            <!-- DARK BLUE CIRCLE -->
            <div
                class="absolute
                       left-[-170px]
                       bottom-[-200px]
                       h-[620px]
                       w-[620px]
                       rounded-full
                       bg-[#4b6780]">
            </div>

            <!-- MAIN BLUE CIRCLE -->
            <div
                class="absolute
                       right-[-220px]
                       bottom-[-220px]
                       h-[600px]
                       w-[600px]
                       rounded-full
                       bg-[#163f5c]">
            </div>

            <!-- CS-BYTE LOGO BACKGROUND -->
            <div class="absolute
           bottom-[-100px]
           right-[-100px]
           w-[500px]">

                <img src="<?php echo e(asset('Images/Logos/CSBYTE_LOGO.png')); ?>" alt="CS-BYTE"
                    class="w-full opacity-95 drop-shadow-2xl">

            </div>

        </div>


        <!-- MOBILE + DESKTOP CONTENT -->
        <div class="relative z-10 flex min-h-screen">

            <!-- LOGIN SIDE -->
            <div
                class="flex
                       w-full
                       items-center
                       justify-center
                       px-6
                       py-10
                       lg:w-1/2
                       lg:px-6">

                <!-- LOGIN CARD -->
                <div
                    class="w-full
                           max-w-[500px]
                           rounded-[25px]
                           bg-white max-[639px]:bg-white/85
                           px-12
                           py-10
                           shadow-lg
                           sm:max-w-[500px]
                           lg:px-12
                           lg:py-10

                           max-[639px]:max-w-[322px]
                           max-[639px]:rounded-[20px]
                           max-[639px]:px-5
                           max-[639px]:py-6">

                    <!-- LOGO -->
                    <div class="flex justify-center">

                        <img src="<?php echo e(asset('Images/Logos/colored_logo.png')); ?>" alt="ByteHub"
                            class="w-82 max-[639px]:w-[155px]">

                    </div>


                    <!-- DIVIDER -->
                    <div
                        class="mt-8 mb-8 border-t border-gray-300
                               max-[639px]:mt-5
                               max-[639px]:mb-5">

                    </div>


                    <!-- SESSION STATUS -->
                    <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['class' => 'mb-4 text-sm max-[639px]:mb-3 max-[639px]:text-[11px]','status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-4 text-sm max-[639px]:mb-3 max-[639px]:text-[11px]','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>


                    <!-- VALIDATION ERRORS -->
                    <?php if($errors->any()): ?>

                        <div class="mb-4 text-sm text-red-500 max-[639px]:text-[11px]">

                            <ul>

                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li>
                                        <?php echo e($error); ?>

                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </ul>

                        </div>

                    <?php endif; ?>


                    <!-- FORM -->
                    <form method="POST" action="<?php echo e(route('login')); ?>">

                        <?php echo csrf_field(); ?>


                        <!-- USERNAME -->
                        <div class="mb-6 max-[639px]:mb-4">

                            <div class="relative">

                                <span
                                    class="absolute
                                           left-4
                                           top-1/2
                                           -translate-y-1/2
                                           max-[639px]:left-3">

                                    <img src="<?php echo e(asset('Images/Auth/user_icon.png')); ?>" alt="Username"
                                        class="w-5 max-[639px]:w-4">

                                </span>


                                <input id="login" type="text" name="login" value="<?php echo e(old('login')); ?>"
                                    placeholder="Username" required autofocus
                                    class="w-full
                                           rounded-lg
                                           border
                                           border-[#234f70]
                                           py-3
                                           pl-12
                                           pr-4
                                           focus:outline-none

                                           max-[639px]:py-2
                                           max-[639px]:pl-9
                                           max-[639px]:pr-3
                                           max-[639px]:text-[11px]">

                            </div>

                        </div>


                        <!-- PASSWORD -->
                        <div>

                            <div class="relative">

                                <span
                                    class="absolute
                                           left-4
                                           top-1/2
                                           -translate-y-1/2
                                           max-[639px]:left-3">

                                    <img src="<?php echo e(asset('Images/Auth/password_icon.png')); ?>" alt="Password"
                                        class="w-5 max-[639px]:w-4">

                                </span>


                                <input id="password" type="password" name="password" placeholder="Password" required
                                    class="w-full
                                           rounded-lg
                                           border
                                           border-[#234f70]
                                           py-3
                                           pl-12
                                           pr-12
                                           focus:outline-none

                                           max-[639px]:py-2
                                           max-[639px]:pl-9
                                           max-[639px]:pr-9
                                           max-[639px]:text-[11px]">


                                <button type="button" onclick="togglePassword()"
                                    class="absolute
                                           right-4
                                           top-1/2
                                           -translate-y-1/2
                                           max-[639px]:right-3">

                                    <img id="password-toggle-icon" src="<?php echo e(asset('Images/Auth/hide_password.png')); ?>"
                                        alt="Toggle Password" class="h-5 w-5 max-[639px]:h-4 max-[639px]:w-4">

                                </button>

                            </div>

                        </div>


                        <!-- FORGOT PASSWORD -->
                        <div class="mt-3 text-right
                                   max-[639px]:mt-2">

                            <button type="button" onclick="openForgotPasswordModal()"
                                class="text-sm font-semibold max-[639px]:text-[10px]">

                                Forgot password?

                            </button>

                        </div>


                        <!-- LOGIN BUTTON -->
                        <div class="mt-10 flex justify-center
                                   max-[639px]:mt-4">

                            <button type="submit"
                                class="w-[260px]
                                       rounded-lg
                                       bg-[#163f5c]
                                       py-3
                                       font-semibold
                                       text-white
                                       hover:opacity-90

                                       max-[639px]:w-full
                                       max-[639px]:py-2
                                       max-[639px]:text-[11px]">

                                Login

                            </button>

                        </div>


                        <!-- REGISTER -->
                        <div
                            class="mt-8 text-center text-sm
                                   max-[639px]:mt-4
                                   max-[639px]:text-[10px]">

                            No Account?

                            <a href="<?php echo e(route('register.step1')); ?>" class="font-bold italic">

                                Register

                            </a>

                        </div>

                    </form>

                </div>

            </div>


            <!-- DESKTOP RIGHT SIDE -->
            <div class="relative hidden overflow-hidden lg:block lg:w-1/2">

                <!-- BIG CIRCLES -->
                <div
                    class="absolute
                           right-[-150px]
                           top-[-100px]
                           h-[900px]
                           w-[900px]
                           rounded-full
                           bg-[#dce6ee]">
                </div>

                <div
                    class="absolute
                           right-[-100px]
                           bottom-[-200px]
                           h-[800px]
                           w-[800px]
                           rounded-full
                           bg-[#9fb8cc]">
                </div>

                <div
                    class="absolute
                           right-[-20px]
                           bottom-[-120px]
                           h-[650px]
                           w-[650px]
                           rounded-full
                           bg-[#4b6780]">
                </div>

                <div
                    class="absolute
                           right-[50px]
                           bottom-[50px]
                           h-[500px]
                           w-[500px]
                           rounded-full
                           bg-[#163f5c]">
                </div>


                <!-- CS BYTE LOGO -->
                <div class="absolute inset-0 flex items-center justify-center">

                    <img src="<?php echo e(asset('Images/Logos/CSBYTE_LOGO.png')); ?>" alt="CS-BYTE"
                        class="w-[600px] drop-shadow-2xl">

                </div>

            </div>

        </div>

    </div>

    <?php echo $__env->make('auth.partials.forgot-password-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        function togglePassword() {

            const password = document.getElementById('password');
            const icon = document.getElementById('password-toggle-icon');

            if (password.type === 'password') {

                password.type = 'text';

                icon.src = "<?php echo e(asset('Images/Auth/show_password.png')); ?>";

            } else {

                password.type = 'password';

                icon.src = "<?php echo e(asset('Images/Auth/hide_password.png')); ?>";

            }

        }

        const forgotModal = document.getElementById('forgotPasswordModal');
        const verifyModal = document.getElementById('verifyOtpModal');
        const resetModal = document.getElementById('resetPasswordModal');

        function openForgotPasswordModal() {

            forgotModal.classList.remove('hidden');
            forgotModal.classList.add('flex');

        }

        function closeForgotPasswordModal() {

            forgotModal.classList.remove('flex');
            forgotModal.classList.add('hidden');

            verifyModal.classList.remove('flex');
            verifyModal.classList.add('hidden');

            resetModal.classList.remove('flex');
            resetModal.classList.add('hidden');

        }

        document.getElementById('sendForgotOtp').addEventListener('click', async function() {

            const btn = this;
            const message = document.getElementById('forgotMessage');

            btn.disabled = true;
            btn.innerHTML = "Sending...";

            const response = await fetch("<?php echo e(route('forgot-password.send-otp')); ?>", {

                method: "POST",

                headers: {

                    "Content-Type": "application/json",

                    "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"

                },

                body: JSON.stringify({

                    email: document.getElementById('forgotEmail').value

                })

            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {

                btn.disabled = false;
                btn.innerHTML = "Send OTP";

                message.innerHTML = data.message ?? "Unable to send OTP.";
                message.className = "mt-4 text-red-600 text-sm";

                return;

            }

            message.innerHTML = data.message;
            message.className = "mt-4 text-green-600 text-sm";

            let seconds = 60;

            const timer = setInterval(function() {

                btn.innerHTML = "Resend OTP (" + seconds + ")";

                seconds--;

                if (seconds < 0) {

                    clearInterval(timer);

                    btn.disabled = false;
                    btn.innerHTML = "Send OTP";

                }

            }, 1000);

            setTimeout(function() {

                forgotModal.classList.remove('flex');
                forgotModal.classList.add('hidden');

                verifyModal.classList.remove('hidden');
                verifyModal.classList.add('flex');

            }, 1000);

        });

        document.getElementById('verifyForgotOtp').addEventListener('click', async function() {

            const btn = this;
            const message = document.getElementById('verifyMessage');

            btn.disabled = true;
            btn.innerHTML = "Verifying...";

            const response = await fetch("<?php echo e(route('forgot-password.verify-otp')); ?>", {

                method: "POST",

                headers: {

                    "Content-Type": "application/json",

                    "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"

                },

                body: JSON.stringify({

                    otp: document.getElementById('forgotOtp').value

                })

            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.success) {

                btn.disabled = false;
                btn.innerHTML = "Verify OTP";

                message.innerHTML = data.message ?? "Invalid OTP.";
                message.className = "mt-4 text-red-600 text-sm";

                return;

            }

            verifyModal.classList.remove('flex');
            verifyModal.classList.add('hidden');

            resetModal.classList.remove('hidden');
            resetModal.classList.add('flex');

        });

        document.getElementById('resetPasswordBtn').addEventListener('click', async function() {

            const btn = this;
            const message = document.getElementById('resetMessage');

            const password = document.getElementById('newPassword').value;
            const confirm = document.getElementById('confirmPassword').value;

            const regex =
                /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&^#()_\-+=]).{8,}$/;

            if (!regex.test(password)) {

                message.innerHTML =
                    "Password must contain at least one uppercase letter, one lowercase letter, one number, one special character and be at least 8 characters.";

                message.className = "mt-4 text-red-600 text-sm";

                return;

            }

            if (password !== confirm) {

                message.innerHTML = "Passwords do not match.";

                message.className = "mt-4 text-red-600 text-sm";

                return;

            }

            btn.disabled = true;
            btn.innerHTML = "Changing Password...";

            const response = await fetch("<?php echo e(route('forgot-password.reset')); ?>", {

                method: "POST",

                headers: {

                    "Content-Type": "application/json",

                    "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"

                },

                body: JSON.stringify({

                    password: password,

                    password_confirmation: confirm

                })

            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.success) {

                btn.disabled = false;
                btn.innerHTML = "Change Password";

                message.innerHTML = data.message ?? "Unable to change password.";

                message.className = "mt-4 text-red-600 text-sm";

                return;

            }

            message.innerHTML = data.message;
            message.className = "mt-4 text-green-600 text-sm";

            setTimeout(function() {

                window.location.href = "<?php echo e(route('login')); ?>";

            }, 1500);



        });
    </script>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/auth/login.blade.php ENDPATH**/ ?>