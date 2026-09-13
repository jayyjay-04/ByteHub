<!-- ================================
Forgot Password - Step 1
================================ -->

<div id="forgotPasswordModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-full max-w-md p-8 relative">

        <button type="button" onclick="closeForgotPasswordModal()" class="absolute top-4 right-5 text-2xl">

            &times;

        </button>

        <h2 class="text-2xl font-bold text-center mb-2">

            Forgot Password

        </h2>

        <p class="text-gray-500 text-sm text-center mb-8">

            Enter the email associated with your account.

        </p>

        <div>

            <label class="block text-sm mb-2">

                Email Address

            </label>

            <input id="forgotEmail" type="email" class="w-full border rounded-lg px-4 py-3">

        </div>

        <p id="forgotMessage" class="text-sm mt-4">
        </p>

        <button id="sendForgotOtp" type="button" class="mt-8 w-full bg-[#163f5c] text-white py-3 rounded-lg">

            Send OTP

        </button>

    </div>

</div>

<!-- ================================
Verify OTP
================================ -->

<div id="verifyOtpModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-full max-w-md p-8 relative">

        <button type="button" onclick="closeForgotPasswordModal()"
            class="absolute top-4 right-5 text-2xl text-gray-500 hover:text-black">

            &times;

        </button>

        <h2 class="text-2xl font-bold text-center mb-2">

            Verify OTP

        </h2>

        <p class="text-gray-500 text-sm text-center mb-8">

            Enter the authentication code sent to your email.

        </p>

        <input id="forgotOtp" maxlength="6"
            class="w-full border rounded-lg px-4 py-3 text-center tracking-[10px] text-xl">

        <p id="verifyMessage" class="mt-4 text-sm">
        </p>

        <button id="verifyForgotOtp" type="button" class="mt-8 w-full bg-[#163f5c] text-white py-3 rounded-lg">

            Verify OTP

        </button>

    </div>

</div>

<!-- ================================
Reset Password
================================ -->

<div id="resetPasswordModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-full max-w-md p-8 relative">

        <button type="button" onclick="closeForgotPasswordModal()"
            class="absolute top-4 right-5 text-2xl text-gray-500 hover:text-black">

            &times;

        </button>

        <h2 class="text-2xl font-bold text-center mb-8">

            Create New Password

        </h2>

        <!-- NEW PASSWORD -->

        <div class="relative mb-5">

            <input id="newPassword" type="password" placeholder="New Password"
                class="w-full border rounded-lg px-4 py-3 pr-12">

            <button type="button" id="toggleNewPassword" class="absolute right-3 top-1/2 -translate-y-1/2">

                <img id="newPasswordIcon" src="<?php echo e(asset('Images/Auth/show_password.png')); ?>" alt="Show Password"
                    class="w-5 h-5 object-contain">

            </button>

        </div>


        <!-- CONFIRM PASSWORD -->

        <div class="relative">

            <input id="confirmPassword" type="password" placeholder="Confirm Password"
                class="w-full border rounded-lg px-4 py-3 pr-12">

            <button type="button" id="toggleConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2">

                <img id="confirmPasswordIcon" src="<?php echo e(asset('Images/Auth/show_password.png')); ?>" alt="Show Password"
                    class="w-5 h-5 object-contain">

            </button>

        </div>

        <p id="resetMessage" class="mt-4 text-sm">
        </p>

        <button id="resetPasswordBtn" type="button" class="mt-8 w-full bg-[#163f5c] text-white py-3 rounded-lg">

            Change Password

        </button>

    </div>

</div>

<script>
    /*
|--------------------------------------------------------------------------
| PASSWORD SHOW / HIDE
|--------------------------------------------------------------------------
*/

    const newPassword =
        document.getElementById('newPassword');

    const confirmPassword =
        document.getElementById('confirmPassword');

    const newPasswordIcon =
        document.getElementById('newPasswordIcon');

    const confirmPasswordIcon =
        document.getElementById('confirmPasswordIcon');


    const showPasswordIcon =
        "<?php echo e(asset('Images/Auth/show_password.png')); ?>";

    const hidePasswordIcon =
        "<?php echo e(asset('Images/Auth/hide_password.png')); ?>";


    /*
    |--------------------------------------------------------------------------
    | SHOW / HIDE NEW PASSWORD
    |--------------------------------------------------------------------------
    */

    document.getElementById('toggleNewPassword').addEventListener(
        'click',
        function() {

            if (newPassword.type === 'password') {

                newPassword.type = 'text';

                newPasswordIcon.src =
                    hidePasswordIcon;

                newPasswordIcon.alt =
                    'Hide Password';

            } else {

                newPassword.type = 'password';

                newPasswordIcon.src =
                    showPasswordIcon;

                newPasswordIcon.alt =
                    'Show Password';

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | SHOW / HIDE CONFIRM PASSWORD
    |--------------------------------------------------------------------------
    */

    document.getElementById('toggleConfirmPassword').addEventListener(
        'click',
        function() {

            if (confirmPassword.type === 'password') {

                confirmPassword.type = 'text';

                confirmPasswordIcon.src =
                    hidePasswordIcon;

                confirmPasswordIcon.alt =
                    'Hide Password';

            } else {

                confirmPassword.type = 'password';

                confirmPasswordIcon.src =
                    showPasswordIcon;

                confirmPasswordIcon.alt =
                    'Show Password';

            }

        }
    );
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/auth/partials/forgot-password-modal.blade.php ENDPATH**/ ?>