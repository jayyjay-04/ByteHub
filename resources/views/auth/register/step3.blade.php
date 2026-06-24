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

                <input type="text" name="username"
                    value="{{ old('username', session('registration.account.username')) }}"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm" required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    School Email
                </label>

                <input type="email" name="email" value="{{ old('email', session('registration.account.email')) }}"
                    class="w-full h-[42px] border border-gray-400 rounded-md px-3 text-sm"
                    placeholder="2023xxxxxx@ms.bulsu.edu.ph" required>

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

                <input type="text" name="otp" value="{{ old('otp') }}"
                    class="w-[320px] h-[42px] border border-gray-400 rounded-md px-3 text-sm">

                <button type="button" class="bg-[#5E7A94] text-white px-6 rounded shadow">
                    Send OTP
                </button>

            </div>

        </div>

        <!-- BUTTONS -->

        <div class="flex justify-center items-center gap-6 mt-8">

            <a href="{{ route('register.step2') }}"
                class="border border-[#163f5c] text-[#163f5c] px-10 py-2 rounded-md font-medium">
                Back
            </a>

            <button type="submit" class="bg-[#163f5c] text-white px-16 py-2 rounded-md font-medium">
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

@endsection
