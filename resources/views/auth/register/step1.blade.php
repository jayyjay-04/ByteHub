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
                    Student Number <span class="text-red-500">*</span>
                </label>

                <input type="text" name="student_number" maxlength="10" inputmode="numeric" pattern="[0-9]{10}"
                    value="{{ old('student_number', session('registration.personal.student_number')) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" placeholder="eg., 2023400***"
                    required>
            </div>

            <div>
                <label class="block text-xs mb-1">
                    First Name <span class="text-red-500">*</span>
                </label>

                <input type="text" name="first_name" maxlength="50"
                    value="{{ old('first_name', session('registration.personal.first_name')) }}"
                    placeholder="Enter your first name"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
            </div>

        </div>

        <div class="grid grid-cols-2 gap-4 mt-4">

            <div>
                <label class="block text-xs mb-1">
                    Middle Name
                </label>

                <input type="text" name="middle_name" maxlength="50"
                    value="{{ old('middle_name', session('registration.personal.middle_name')) }}"
                    placeholder="Enter your middle name"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs mb-1">
                    Last Name <span class="text-red-500">*</span>
                </label>

                <input type="text" name="last_name" maxlength="50"
                    value="{{ old('last_name', session('registration.personal.last_name')) }}"
                    placeholder="Enter your last name"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
            </div>

        </div>

        <div class="grid grid-cols-2 gap-4 mt-4">

            <div>
                <label class="block text-xs mb-1">
                    Facebook Link <span class="text-red-500">*</span>
                </label>

                <input type="url" name="facebook_link"
                    value="{{ old('facebook_link', session('registration.personal.facebook_link')) }}"
                    placeholder="e.g., https://facebook.com/yourname"
                    pattern="https?://(www\.)?(facebook\.com|fb\.com)/.+"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
            </div>

            <div>
                <label class="block text-xs mb-1">
                    Mobile Number <span class="text-red-500">*</span>
                </label>

                <input type="text" name="mobile_number" maxlength="15" inputmode="numeric"
                    value="{{ old('mobile_number', session('registration.personal.mobile_number')) }}"
                    placeholder="e.g., 09*********" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
                    required>
            </div>

        </div>

        <div class="grid grid-cols-3 gap-4 mt-4">

            <div>
                <label class="block text-xs mb-1">
                    Course <span class="text-red-500">*</span>
                </label>

                <input type="text" value="BSIT" maxlength="100"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-gray-100" readonly>

                <input type="hidden" name="course" value="BSIT">
            </div>

            <div>
                <label class="block text-xs mb-1">
                    Year Level <span class="text-red-500">*</span>
                </label>

                <select name="year_level" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>

                    <option value="" disabled hidden
                        {{ old('year_level', session('registration.personal.year_level')) == '' ? 'selected' : '' }}>
                        Select your year level
                    </option>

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
                    Section <span class="text-red-500">*</span>
                </label>

                <input type="text" name="section" maxlength="1"
                    value="{{ old('section', session('registration.personal.section')) }}" placeholder="e.g., A"
                    pattern="[A-Za-z]" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" required>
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

```blade
<script>
    /*
    |--------------------------------------------------------------------------
    | INPUT ELEMENTS
    |--------------------------------------------------------------------------
    */

    const studentNumber =
        document.querySelector('[name="student_number"]');

    const mobileNumber =
        document.querySelector('[name="mobile_number"]');

    const section =
        document.querySelector('[name="section"]');

    const nameFields = [
        document.querySelector('[name="first_name"]'),
        document.querySelector('[name="middle_name"]'),
        document.querySelector('[name="last_name"]')
    ];


    /*
    |--------------------------------------------------------------------------
    | CAPITALIZE FIRST LETTER OF EVERY WORD
    |--------------------------------------------------------------------------
    */

    function capitalizeWords(value) {

        return value.replace(
            /\b[a-zA-Z]/g,
            function(letter) {
                return letter.toUpperCase();
            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | STUDENT NUMBER
    |--------------------------------------------------------------------------
    */

    studentNumber.addEventListener('input', function() {

        this.value =
            this.value.replace(/\D/g, '');

        if (this.value.length > 10) {

            this.value =
                this.value.slice(0, 10);

        }

    });


    /*
    |--------------------------------------------------------------------------
    | MOBILE NUMBER
    |--------------------------------------------------------------------------
    */

    mobileNumber.addEventListener('input', function() {

        this.value =
            this.value.replace(/\D/g, '');

        if (this.value.length > 11) {

            this.value =
                this.value.slice(0, 11);

        }

    });


    /*
    |--------------------------------------------------------------------------
    | SECTION
    |--------------------------------------------------------------------------
    */

    section.addEventListener('input', function() {

        this.value =
            this.value
            .replace(/[^a-zA-Z]/g, '')
            .toUpperCase()
            .slice(0, 1);

    });


    /*
    |--------------------------------------------------------------------------
    | NAME FIELDS
    |--------------------------------------------------------------------------
    */

    nameFields.forEach(function(field) {

        field.addEventListener('input', function() {

            /*
            |------------------------------------------------------------------
            | Allow letters, spaces, periods, apostrophes and hyphens
            |------------------------------------------------------------------
            */

            this.value =
                this.value.replace(
                    /[^a-zA-Z\s.'-]/g,
                    ''
                );


            /*
            |------------------------------------------------------------------
            | Capitalize the first letter of every word
            |------------------------------------------------------------------
            */

            this.value =
                capitalizeWords(this.value);

        });


        /*
        |----------------------------------------------------------------------
        | Format existing values when the page loads
        |----------------------------------------------------------------------
        */

        field.value =
            capitalizeWords(field.value);

    });
</script>
```


@endsection
