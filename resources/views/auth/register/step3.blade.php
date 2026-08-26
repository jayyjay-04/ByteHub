@extends('layouts.registration')

@section('progress')
    <x-progress-bar :step="3" />
@endsection

@section('content')

@section('page-title', 'Register new account')

@section('page-subtitle')
    Join ByteHub and start connecting, creating, and collaborating in one place.
@endsection

<h2 class="text-2xl font-bold text-gray-800 mb-10">
    Account Details
</h2>

<form method="POST" action="{{ url('/register/step-3') }}">
    @csrf

    <div class="max-w-[700px] mx-auto">

        <!-- ROW 1 -->

        <div class="grid grid-cols-2 gap-8">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Username
                </label>

                <input id="username" type="text" name="username" minlength="4" maxlength="30"
                    value="{{ old('username', session('registration.account.username')) }}"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm" placeholder="juan_D"
                    required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Email Address
                </label>
                <input id="email" type="email" name="email"
                    value="{{ old('email', session('registration.account.email')) }}"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm"
                    placeholder="eg., juandelacruz@gmail.com" required>

            </div>

        </div>

        <!-- ROW 2 -->

        <div class="grid grid-cols-2 gap-8 mt-6">

            <!-- PASSWORD -->

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Password
                </label>

                <div class="relative">

                    <input id="password" type="password" name="password" minlength="8"
                        placeholder="Enter your password"
                        class="w-full h-[42px] border border-gray-400 rounded-md px-3 pr-12 text-sm" required>

                    <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2">

                        <img id="passwordIcon" src="{{ asset('Images/Auth/show_password.png') }}" alt="Show Password"
                            class="w-5 h-5 object-contain">

                    </button>

                </div>

                <!-- PASSWORD REQUIREMENTS -->

                <p id="passwordRequirement" class="text-xs mt-2"></p>

            </div>


            <!-- CONFIRM PASSWORD -->

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Re-enter Password
                </label>

                <div class="relative">

                    <input id="password_confirmation" type="password" name="password_confirmation"
                        placeholder="Re-enter your password"
                        class="w-full h-[42px] border border-gray-400 rounded-md px-3 pr-12 text-sm" required>

                    <button type="button" id="toggleConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2">

                        <img id="confirmPasswordIcon" src="{{ asset('Images/Auth/show_password.png') }}"
                            alt="Show Password" class="w-5 h-5 object-contain">

                    </button>

                </div>

                <p id="passwordMatch" class="text-xs mt-2"></p>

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

        <a href="{{ route('register.step2') }}"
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

        <a href="{{ route('login') }}" class="font-semibold italic text-sm">
            Sign In
        </a>

    </div>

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
    | OTP - SEND
    |--------------------------------------------------------------------------
    */

    sendBtn.addEventListener('click', async function() {

        message.innerHTML = '';

        const response = await fetch(
            "{{ route('register.send-otp') }}", {
                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },

                body: JSON.stringify({
                    email: email.value
                })
            }
        );

        const data =
            await response.json();

        message.innerHTML =
            data.message;

        if (data.success) {

            message.className =
                "mt-2 text-green-600 text-sm";

            let seconds = 60;

            sendBtn.disabled = true;

            const timer =
                setInterval(function() {

                    sendBtn.innerHTML =
                        "Resend (" + seconds + ")";

                    seconds--;

                    if (seconds < 0) {

                        clearInterval(timer);

                        sendBtn.disabled = false;

                        sendBtn.innerHTML =
                            "Send OTP";

                    }

                }, 1000);

        } else {

            message.className =
                "mt-2 text-red-600 text-sm";

        }

    });


    /*
    |--------------------------------------------------------------------------
    | OTP - VERIFY
    |--------------------------------------------------------------------------
    */

    verifyBtn.addEventListener('click', async function() {

        const response = await fetch(
            "{{ route('register.verify-otp') }}", {
                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },

                body: JSON.stringify({
                    email: email.value,
                    otp: otp.value
                })
            }
        );

        const data =
            await response.json();

        if (data.success) {

            message.innerHTML =
                "Email verified successfully.";

            message.className =
                "mt-2 text-green-600 text-sm";

            nextBtn.disabled = false;

            email.readOnly = true;

            sendBtn.disabled = true;

            verifyBtn.disabled = true;

            otp.readOnly = true;

        } else {

            message.innerHTML =
                data.message;

            message.className =
                "mt-2 text-red-600 text-sm";

        }

    });


    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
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
        "{{ asset('Images/Auth/show_password.png') }}";

    const hidePasswordIcon =
        "{{ asset('Images/Auth/hide_password.png') }}";


    /*
    |--------------------------------------------------------------------------
    | SHOW / HIDE PASSWORD
    |--------------------------------------------------------------------------
    */

    document.getElementById('togglePassword').onclick =
        function() {

            if (password.type === 'password') {

                password.type = 'text';

                passwordIcon.src =
                    hidePasswordIcon;

                passwordIcon.alt =
                    'Hide Password';

            } else {

                password.type = 'password';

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
    | PASSWORD REQUIREMENT CHECK
    |--------------------------------------------------------------------------
    */

    function checkPasswordRequirements() {

        const value =
            password.value;

        const missingRequirements = [];


        /*
        |----------------------------------------------------------------------
        | LENGTH
        |----------------------------------------------------------------------
        */

        if (value.length < 8) {

            missingRequirements.push(
                'at least 8 characters'
            );

        }


        /*
        |----------------------------------------------------------------------
        | UPPERCASE
        |----------------------------------------------------------------------
        */

        if (!/[A-Z]/.test(value)) {

            missingRequirements.push(
                '1 uppercase letter'
            );

        }


        /*
        |----------------------------------------------------------------------
        | LOWERCASE
        |----------------------------------------------------------------------
        */

        if (!/[a-z]/.test(value)) {

            missingRequirements.push(
                '1 lowercase letter'
            );

        }


        /*
        |----------------------------------------------------------------------
        | NUMBER
        |----------------------------------------------------------------------
        */

        if (!/[0-9]/.test(value)) {

            missingRequirements.push(
                '1 number'
            );

        }


        /*
        |----------------------------------------------------------------------
        | SPECIAL CHARACTER
        |----------------------------------------------------------------------
        */

        if (!/[@$!%*?&^#()_\-+=]/.test(value)) {

            missingRequirements.push(
                '1 special character'
            );

        }


        /*
        |----------------------------------------------------------------------
        | EMPTY PASSWORD
        |----------------------------------------------------------------------
        */

        if (!value) {

            passwordRequirement.innerHTML =
                '';

            passwordRequirement.className =
                'text-xs mt-2';

            return;

        }


        /*
        |----------------------------------------------------------------------
        | PASSWORD IS VALID
        |----------------------------------------------------------------------
        */

        if (missingRequirements.length === 0) {

            passwordRequirement.innerHTML =
                'Strong password';

            passwordRequirement.className =
                'text-xs mt-2 text-green-600';

            return;

        }


        /*
        |----------------------------------------------------------------------
        | PASSWORD IS MISSING REQUIREMENTS
        |----------------------------------------------------------------------
        */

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


        /*
        |----------------------------------------------------------------------
        | EMPTY CONFIRM PASSWORD
        |----------------------------------------------------------------------
        */

        if (!confirmValue) {

            passwordMatch.innerHTML =
                '';

            passwordMatch.classList.remove(
                'text-green-600',
                'text-red-600'
            );

            return;

        }


        /*
        |----------------------------------------------------------------------
        | PASSWORDS MATCH
        |----------------------------------------------------------------------
        */

        if (passwordValue === confirmValue) {

            passwordMatch.innerHTML =
                'Passwords match';

            passwordMatch.classList.remove(
                'text-red-600'
            );

            passwordMatch.classList.add(
                'text-green-600'
            );

        }


        /*
        |----------------------------------------------------------------------
        | PASSWORDS DO NOT MATCH
        |----------------------------------------------------------------------
        */
        else {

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

@endsection
