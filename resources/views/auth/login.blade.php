<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ByteHub Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#eef0f3] min-h-screen overflow-hidden">

    <div class="flex min-h-screen">

        <!-- LEFT SIDE -->
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6">

            <div class="bg-white rounded-[25px] shadow-lg w-full max-w-[500px] px-12 py-10">

                <!-- LOGO -->
                <div class="flex justify-center">
                    <img src="{{ asset('Images/Logos/colored_logo.png') }}" alt="ByteHub" class="w-82" />

                </div>

                <!-- DIVIDER -->
                <div class="border-t border-gray-300 mt-8 mb-8"></div>

                <!-- SESSION STATUS -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- VALIDATION ERRORS -->
                @if ($errors->any())
                    <div class="mb-4 text-red-500 text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- USERNAME -->
                    <div class="mb-6">

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2">
                                <img src="{{ asset('Images/Auth/user_icon.png') }}" alt="ByteHub" class="w-5" />
                            </span>

                            <input id="email" type="text" name="email" value="{{ old('email') }}"
                                placeholder="Email" required autofocus
                                class="w-full pl-12 pr-4 py-3 border border-[#234f70] rounded-lg focus:outline-none">
                        </div>

                    </div>

                    <!-- PASSWORD -->
                    <div>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2">
                                <img src="{{ asset('Images/Auth/password_icon.png') }}" alt="ByteHub" class="w-5" />
                            </span>

                            <input id="password" type="password" name="password" placeholder="Password" required
                                class="w-full pl-12 pr-12 py-3 border border-[#234f70] rounded-lg focus:outline-none">

                            <button type="button" onclick="togglePassword()"
                                class="absolute right-4 top-1/2 -translate-y-1/2">
                                <img id="password-toggle-icon" src="{{ asset('Images/Auth/hide_password.png') }}"
                                    alt="Toggle Password" class="w-5 h-5">
                            </button>

                        </div>

                    </div>

                    <!-- FORGOT PASSWORD -->
                    @if (Route::has('password.request'))
                        <div class="text-right mt-3">

                            <a href="{{ route('password.request') }}" class="text-sm font-semibold">
                                Forgot Password?
                            </a>

                        </div>
                    @endif

                    <!-- LOGIN BUTTON -->
                    <div class="mt-10 flex justify-center">

                        <button type="submit"
                            class="bg-[#163f5c] text-white font-semibold w-[260px] py-3 rounded-lg hover:opacity-90">
                            Login
                        </button>

                    </div>

                    <!-- REGISTER -->
                    <div class="text-center mt-8 text-sm">

                        No Account?

                        <a href="{{ route('register.step1') }}" class="font-bold italic">
                            Register
                        </a>

                    </div>

                </form>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="hidden lg:block lg:w-1/2 relative overflow-hidden">

            <!-- BIG CIRCLES -->
            <div class="absolute right-[-150px] top-[-100px] w-[900px] h-[900px] rounded-full bg-[#dce6ee]"></div>

            <div class="absolute right-[-100px] bottom-[-200px] w-[800px] h-[800px] rounded-full bg-[#9fb8cc]"></div>

            <div class="absolute right-[-20px] bottom-[-120px] w-[650px] h-[650px] rounded-full bg-[#4b6780]"></div>

            <div class="absolute right-[50px] bottom-[50px] w-[500px] h-[500px] rounded-full bg-[#163f5c]"></div>

            <!-- CS BYTE LOGO -->
            <div class="absolute inset-0 flex items-center justify-center">

                <img src="{{ asset('images/Logos/csbyte_logo_logo.png') }}" alt="CS-BYTE"
                    class="w-[600px] drop-shadow-2xl">

            </div>

        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('password-toggle-icon');

            if (password.type === 'password') {
                password.type = 'text';

                icon.src = "{{ asset('Images/Auth/show_password.png') }}";
            } else {
                password.type = 'password';

                icon.src = "{{ asset('Images/Auth/hide_password.png') }}";
            }
        }
    </script>

</body>

</html>
