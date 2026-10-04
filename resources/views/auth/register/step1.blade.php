@extends('layouts.registration')


@section('progress')

    <x-progress-bar :step="1" />

@endsection


@section('content')


@section('page-title', 'Register new account')


@section('page-subtitle')

    Join ByteHub and start connecting, creating, and collaborating in one place.

@endsection


<h2 class="mb-6 text-xl font-bold text-gray-800">
    Personal Information
</h2>


<form method="POST" action="{{ url('/register/step-1') }}">

    @csrf


    <div class="mx-auto max-w-[750px]">


        {{-- STUDENT NUMBER + FIRST NAME --}}
        <div class="grid grid-cols-2 gap-4">


            {{-- STUDENT NUMBER --}}
            <div>

                <label for="student_number" class="mb-1 block text-xs">
                    Student Number
                    <span class="text-red-500">*</span>
                </label>


                <input type="text" id="student_number" name="student_number" maxlength="10" inputmode="numeric"
                    pattern="[0-9]{10}"
                    value="{{ old('student_number', session('registration.personal.student_number')) }}"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm" placeholder="eg., 2023400***"
                    autocomplete="off" required>


                {{-- LOOKUP STATUS --}}
                <p id="studentLookupStatus" class="mt-1 hidden text-xs"></p>

            </div>


            {{-- FIRST NAME --}}
            <div>

                <label for="first_name" class="mb-1 block text-xs">
                    First Name
                    <span class="text-red-500">*</span>
                </label>


                <input type="text" id="first_name" name="first_name" maxlength="50"
                    value="{{ old('first_name', session('registration.personal.first_name')) }}"
                    placeholder="Enter your first name"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm" required>

            </div>

        </div>


        {{-- MIDDLE NAME + LAST NAME --}}
        <div class="mt-4 grid grid-cols-2 gap-4">


            {{-- MIDDLE NAME --}}
            <div>

                <label for="middle_name" class="mb-1 block text-xs">
                    Middle Name
                </label>


                <input type="text" id="middle_name" name="middle_name" maxlength="50"
                    value="{{ old('middle_name', session('registration.personal.middle_name')) }}"
                    placeholder="Enter your middle name"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">

            </div>


            {{-- LAST NAME --}}
            <div>

                <label for="last_name" class="mb-1 block text-xs">
                    Last Name
                    <span class="text-red-500">*</span>
                </label>


                <input type="text" id="last_name" name="last_name" maxlength="50"
                    value="{{ old('last_name', session('registration.personal.last_name')) }}"
                    placeholder="Enter your last name"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm" required>

            </div>

        </div>


        {{-- FACEBOOK + MOBILE --}}
        <div class="mt-4 grid grid-cols-2 gap-4">


            {{-- FACEBOOK LINK --}}
            <div>

                <label for="facebook_link" class="mb-1 block text-xs">
                    Facebook Link
                    <span class="text-gray-400">
                        (Optional)
                    </span>
                </label>


                <input type="url" id="facebook_link" name="facebook_link"
                    value="{{ old('facebook_link', session('registration.personal.facebook_link')) }}"
                    placeholder="e.g., https://facebook.com/yourname"
                    pattern="https?://(www\.)?(facebook\.com|fb\.com)/.+"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">

            </div>


            {{-- MOBILE NUMBER --}}
            <div>

                <label for="mobile_number" class="mb-1 block text-xs">
                    Mobile Number
                    <span class="text-red-500">*</span>
                </label>


                <input type="text" id="mobile_number" name="mobile_number" maxlength="11" inputmode="numeric"
                    value="{{ old('mobile_number', session('registration.personal.mobile_number')) }}"
                    placeholder="e.g., 09*********" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm"
                    required>

            </div>

        </div>


        {{-- COURSE + YEAR + SECTION --}}
        <div class="mt-4 grid grid-cols-3 gap-4">


            {{-- COURSE --}}
            <div>

                <label class="mb-1 block text-xs">
                    Course
                    <span class="text-red-500">*</span>
                </label>


                <input type="text" value="BSIT" maxlength="100"
                    class="w-full rounded-md border border-gray-300 bg-gray-100 px-3 py-2 text-sm" readonly>


                <input type="hidden" name="course" value="BSIT">

            </div>


            {{-- YEAR LEVEL --}}
            <div>

                <label for="year_level" class="mb-1 block text-xs">
                    Year Level
                    <span class="text-red-500">*</span>
                </label>


                <select id="year_level" name="year_level"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm" required>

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


            {{-- SECTION --}}
            <div>

                <label for="section" class="mb-1 block text-xs">
                    Section
                    <span class="text-red-500">*</span>
                </label>


                <input type="text" id="section" name="section" maxlength="1"
                    value="{{ old('section', session('registration.personal.section')) }}" placeholder="e.g., A"
                    pattern="[A-Za-z]" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm" required>

            </div>

        </div>


        {{-- NEXT --}}
        <div class="mt-8 flex justify-center">

            <button type="submit" class="rounded-md bg-[#163f5c] px-16 py-2 text-sm text-white">
                Next
            </button>

        </div>


        {{-- SIGN IN --}}
        <div class="mt-4 text-center">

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
    document.addEventListener('DOMContentLoaded', function() {

        /*
        |--------------------------------------------------------------------------
        | ELEMENTS
        |--------------------------------------------------------------------------
        */

        const studentNumber =
            document.getElementById('student_number');

        const firstName =
            document.getElementById('first_name');

        const middleName =
            document.getElementById('middle_name');

        const lastName =
            document.getElementById('last_name');

        const mobileNumber =
            document.getElementById('mobile_number');

        const yearLevel =
            document.getElementById('year_level');

        const section =
            document.getElementById('section');

        const lookupStatus =
            document.getElementById('studentLookupStatus');


        const nameFields = [
            firstName,
            middleName,
            lastName
        ];


        let lookupTimer = null;

        let lookupController = null;


        /*
        |--------------------------------------------------------------------------
        | CAPITALIZE NAMES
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
        | STATUS MESSAGE
        |--------------------------------------------------------------------------
        */

        function setLookupStatus(
            message,
            type
        ) {

            lookupStatus.textContent =
                message;

            lookupStatus.classList.remove(
                'hidden',
                'text-gray-500',
                'text-green-600',
                'text-red-600'
            );


            if (type === 'success') {

                lookupStatus.classList.add(
                    'text-green-600'
                );

            } else if (type === 'error') {

                lookupStatus.classList.add(
                    'text-red-600'
                );

            } else {

                lookupStatus.classList.add(
                    'text-gray-500'
                );

            }

        }


        function hideLookupStatus() {

            lookupStatus.textContent = '';

            lookupStatus.classList.add(
                'hidden'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | AUTOFILL
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | These fields stay editable.
        |
        | We only assign their .value.
        | We do NOT use readonly or disabled.
        |
        */

        function fillStudentFields(student) {

            firstName.value =
                capitalizeWords(
                    student.first_name ?? ''
                );


            middleName.value =
                capitalizeWords(
                    student.middle_name ?? ''
                );


            lastName.value =
                capitalizeWords(
                    student.last_name ?? ''
                );


            yearLevel.value =
                student.year_level ?? '';


            section.value =
                (
                    student.section ?? ''
                )
                .toUpperCase();

        }


        /*
        |--------------------------------------------------------------------------
        | LOOKUP STUDENT
        |--------------------------------------------------------------------------
        */

        async function lookupStudent() {

            const number =
                studentNumber.value.trim();


            if (number.length !== 10) {

                hideLookupStatus();

                return;

            }


            /*
             * Cancel an older request if the
             * student number was changed quickly.
             */

            if (lookupController) {

                lookupController.abort();

            }


            lookupController =
                new AbortController();


            setLookupStatus(
                'Checking student number...',
                'loading'
            );


            try {

                const response =
                    await fetch(
                        "{{ route('register.student-lookup') }}", {
                            method: 'POST',

                            headers: {

                                'Content-Type': 'application/json',

                                'Accept': 'application/json',

                                'X-CSRF-TOKEN': '{{ csrf_token() }}'

                            },

                            body: JSON.stringify({
                                student_number: number
                            }),

                            signal: lookupController.signal
                        }
                    );


                /*
                 * Read the Laravel JSON response.
                 */

                const data =
                    await response.json();


                /*
                |--------------------------------------------------------------------------
                | FOUND
                |--------------------------------------------------------------------------
                */

                if (
                    response.ok &&
                    data.found === true
                ) {

                    fillStudentFields(
                        data.student
                    );


                    setLookupStatus(
                        'Student found. Information was filled automatically. You can still edit it.',
                        'success'
                    );


                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | NOT FOUND
                |--------------------------------------------------------------------------
                */

                setLookupStatus(
                    data.message ??
                    'Student number was not found.',
                    'error'
                );


            } catch (error) {

                /*
                 * Ignore cancelled requests.
                 */

                if (
                    error.name ===
                    'AbortError'
                ) {

                    return;

                }


                console.error(
                    'Student lookup error:',
                    error
                );


                setLookupStatus(
                    'Unable to check the student number.',
                    'error'
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | STUDENT NUMBER
        |--------------------------------------------------------------------------
        */

        studentNumber.addEventListener(
            'input',
            function() {

                /*
                 * Digits only.
                 */

                this.value =
                    this.value.replace(
                        /\D/g,
                        ''
                    );


                /*
                 * Maximum 10 digits.
                 */

                if (
                    this.value.length > 10
                ) {

                    this.value =
                        this.value.slice(
                            0,
                            10
                        );

                }


                /*
                 * Stop previous delayed lookup.
                 */

                clearTimeout(
                    lookupTimer
                );


                /*
                 * Hide message until exactly
                 * 10 digits are entered.
                 */

                if (
                    this.value.length !== 10
                ) {

                    hideLookupStatus();

                    return;

                }


                /*
                 * Lookup after a short delay.
                 */

                lookupTimer =
                    setTimeout(
                        function() {

                            lookupStudent();

                        },
                        300
                    );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | MOBILE NUMBER
        |--------------------------------------------------------------------------
        */

        mobileNumber.addEventListener(
            'input',
            function() {

                this.value =
                    this.value.replace(
                        /\D/g,
                        ''
                    );


                if (
                    this.value.length > 11
                ) {

                    this.value =
                        this.value.slice(
                            0,
                            11
                        );

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | SECTION
        |--------------------------------------------------------------------------
        */

        section.addEventListener(
            'input',
            function() {

                this.value =
                    this.value
                    .replace(
                        /[^a-zA-Z]/g,
                        ''
                    )
                    .toUpperCase()
                    .slice(
                        0,
                        1
                    );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | NAME FIELDS
        |--------------------------------------------------------------------------
        */

        nameFields.forEach(
            function(field) {

                field.addEventListener(
                    'input',
                    function() {

                        /*
                         * Allow letters, spaces,
                         * periods, apostrophes,
                         * and hyphens.
                         */

                        this.value =
                            this.value.replace(
                                /[^a-zA-Z\s.'-]/g,
                                ''
                            );


                        this.value =
                            capitalizeWords(
                                this.value
                            );

                    }
                );


                /*
                 * Format existing old/session value.
                 */

                field.value =
                    capitalizeWords(
                        field.value
                    );

            }
        );

    });
</script>


@endsection
