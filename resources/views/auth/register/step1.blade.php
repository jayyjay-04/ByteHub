@extends('layouts.registration')

@section('progress')
    <x-progress-bar :step="1" />
@endsection

@section('content')

@section('page-title', 'Register new account')

@section('page-subtitle')
    Join ByteHub and start connecting, creating, and collaborating in one place.
@endsection

<h2 class="text-xl font-bold text-gray-800 mb-6">
    Personal Information
</h2>


<form method="POST" action="{{ url('/register/step-1') }}">
    <div class="max-w-[750px] mx-auto">

        @csrf

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block text-xs mb-1">
                    Student Number
                </label>

                <input type="text" name="student_number"
                    value="{{ old('student_number', session('registration.personal.student_number')) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
            </div>

            <div>
                <label class="block text-xs mb-1">
                    First Name
                </label>

                <input type="text" name="first_name"
                    value="{{ old('first_name', session('registration.personal.first_name')) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
            </div>

        </div>

        <div class="grid grid-cols-2 gap-4 mt-4">

            <div>
                <label class="block text-xs mb-1">
                    Middle Name
                </label>

                <input type="text" name="middle_name"
                    value="{{ old('middle_name', session('registration.personal.middle_name')) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs mb-1">
                    Last Name
                </label>

                <input type="text" name="last_name"
                    value="{{ old('last_name', session('registration.personal.last_name')) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
            </div>

        </div>

        <div class="grid grid-cols-2 gap-4 mt-4">

            <div>
                <label class="block text-xs mb-1">
                    Facebook Link
                </label>

                <input type="url" name="facebook_link"
                    value="{{ old('facebook_link', session('registration.personal.facebook_link')) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
            </div>

            <div>
                <label class="block text-xs mb-1">
                    Mobile Number
                </label>

                <input type="text" name="mobile_number"
                    value="{{ old('mobile_number', session('registration.personal.mobile_number')) }}" maxlength="11"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
            </div>

        </div>

        <div class="grid grid-cols-3 gap-4 mt-4">

            <div>
                <label class="block text-xs mb-1">
                    Course
                </label>

                <select name="course" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
                    <option value="">Select</option>

                    <option value="BSIT"
                        {{ old('course', session('registration.personal.course')) == 'BSIT' ? 'selected' : '' }}>
                        BSIT
                    </option>

                    <option value="BSCS"
                        {{ old('course', session('registration.personal.course')) == 'BSCS' ? 'selected' : '' }}>
                        BSCS
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-xs mb-1">
                    Year Level
                </label>

                <select name="year_level" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
                    <option value="">Select</option>

                    <option value="1st Year"
                        {{ old('year_level', session('registration.personal.year_level')) == '1st Year' ? 'selected' : '' }}>
                        1st Year
                    </option>

                    <option value="2nd Year"
                        {{ old('year_level', session('registration.personal.year_level')) == '2nd Year' ? 'selected' : '' }}>
                        2nd Year
                    </option>

                    <option value="3rd Year"
                        {{ old('year_level', session('registration.personal.year_level')) == '3rd Year' ? 'selected' : '' }}>
                        3rd Year
                    </option>

                    <option value="4th Year"
                        {{ old('year_level', session('registration.personal.year_level')) == '4th Year' ? 'selected' : '' }}>
                        4th Year
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-xs mb-1">
                    Section
                </label>

                <input type="text" name="section"
                    value="{{ old('section', session('registration.personal.section')) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
            </div>

        </div>

        <div class="flex justify-center mt-8">

            <button type="submit" class="bg-[#163f5c] text-white px-16 py-2 rounded-md text-sm">
                Next
            </button>

        </div>

        <div class="text-center mt-4">

            <span class="text-sm text-gray-600">
                Already have an account?
            </span>

            <a href="{{ route('login') }}" class="font-semibold">
                Sign In
            </a>

        </div>
    </div>
</form>

<script>
    document.querySelector('[name="mobile_number"]').addEventListener('input', function() {

        this.value = this.value.replace(/\D/g, '');

        if (this.value.length > 11) {
            this.value = this.value.slice(0, 11);
        }

    });
</script>

@endsection
