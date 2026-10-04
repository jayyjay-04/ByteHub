@extends('layouts.registration')


@section('progress')

    <x-progress-bar :step="2" />

@endsection


@section('content')


@section('page-title', 'Register new account')


@section('page-subtitle')

    Join ByteHub and start connecting, creating, and collaborating in one place.

@endsection


<h2 class="mb-12 text-2xl font-bold text-gray-800">

    In Case of Emergency

</h2>


<form method="POST" action="{{ url('/register/step-2') }}">

    @csrf


    <div class="mx-auto max-w-[700px]">


        {{-- ROW 1 --}}
        <div class="grid grid-cols-2 gap-8">


            {{-- PARENT / GUARDIAN NAME --}}
            <div>

                <label for="guardian_name" class="mb-2 block text-sm text-gray-700">

                    Parent/Guardian Name

                    <span class="text-red-500">*</span>

                </label>


                <input type="text" id="guardian_name" name="guardian_name" maxlength="50"
                    value="{{ old('guardian_name', session('registration.emergency.guardian_name', $studentRecord?->guardian_name)) }}"
                    placeholder="Enter parent or guardian name"
                    class="w-full rounded border border-gray-400 px-3 py-2 text-sm" required>

            </div>


            {{-- RELATIONSHIP --}}
            <div>

                <label for="relationship" class="mb-2 block text-sm text-gray-700">

                    Relationship

                    <span class="text-red-500">*</span>

                </label>


                <input type="text" id="relationship" name="relationship" maxlength="50"
                    value="{{ old('relationship', session('registration.emergency.relationship', $studentRecord?->relationship)) }}"
                    placeholder="e.g., Mother, Father, Guardian"
                    class="w-full rounded border border-gray-400 px-3 py-2 text-sm" required>

            </div>

        </div>


        {{-- ROW 2 --}}
        <div class="mt-8 grid grid-cols-2 gap-8">


            {{-- GUARDIAN CONTACT NUMBER --}}
            <div>

                <label for="contact_number" class="mb-2 block text-sm text-gray-700">

                    Parent/Guardian Contact Number

                    <span class="text-red-500">*</span>

                </label>


                <input type="text" id="contact_number" name="contact_number" maxlength="11" minlength="11"
                    inputmode="numeric" pattern="09[0-9]{9}"
                    title="Enter a valid 11-digit Philippine mobile number starting with 09"
                    value="{{ old(
                        'contact_number',
                        session('registration.emergency.contact_number', $studentRecord?->guardian_contact_number),
                    ) }}"
                    placeholder="e.g., 09123456789" class="w-full rounded border border-gray-400 px-3 py-2 text-sm"
                    required>

            </div>


            {{-- PROVINCE --}}
            <div>

                <label for="province" class="mb-2 block text-sm text-gray-700">

                    Province

                    <span class="text-red-500">*</span>

                </label>


                <input type="text" id="province" name="province" maxlength="255"
                    value="{{ old('province', session('registration.emergency.province', $studentRecord?->province)) }}"
                    placeholder="e.g., Bulacan" class="w-full rounded border border-gray-400 px-3 py-2 text-sm"
                    required>

            </div>

        </div>


        {{-- ROW 3 --}}
        <div class="mt-8 grid grid-cols-2 gap-8">


            {{-- CITY / MUNICIPALITY --}}
            <div>

                <label for="city" class="mb-2 block text-sm text-gray-700">

                    City / Municipality

                    <span class="text-red-500">*</span>

                </label>


                <input type="text" id="city" name="city" maxlength="255"
                    value="{{ old('city', session('registration.emergency.city', $studentRecord?->city)) }}"
                    placeholder="e.g., Meycauayan" class="w-full rounded border border-gray-400 px-3 py-2 text-sm"
                    required>

            </div>


            {{-- BARANGAY --}}
            <div>

                <label for="barangay" class="mb-2 block text-sm text-gray-700">

                    Barangay

                    <span class="text-red-500">*</span>

                </label>


                <input type="text" id="barangay" name="barangay" maxlength="255"
                    value="{{ old('barangay', session('registration.emergency.barangay', $studentRecord?->barangay)) }}"
                    placeholder="e.g., Calvario" class="w-full rounded border border-gray-400 px-3 py-2 text-sm"
                    required>

            </div>

        </div>


        {{-- ROW 4 --}}
        <div class="mt-8">


            {{-- STREET ADDRESS --}}
            <label for="street_address" class="mb-2 block text-sm text-gray-700">

                House No. / Street / Purok

                <span class="text-red-500">*</span>

            </label>


            <input type="text" id="street_address" name="street_address" maxlength="255"
                value="{{ old('street_address', session('registration.emergency.street_address', $studentRecord?->street_address)) }}"
                placeholder="e.g., 123 Mabini Street" class="w-full rounded border border-gray-400 px-3 py-2 text-sm"
                required>

        </div>


        {{-- BUTTONS --}}
        <div class="mt-16 flex items-center justify-center gap-6">

            <a href="{{ route('register.step1') }}"
                class="rounded-md border border-[#163f5c] px-10 py-2 font-medium text-[#163f5c]">
                Back
            </a>


            <button type="submit" class="rounded-md bg-[#163f5c] px-16 py-2 font-medium text-white">
                Next
            </button>

        </div>


        {{-- LOGIN --}}
        <div class="mt-5 text-center">

            <span class="text-sm text-gray-600">

                Already have an account?

            </span>


            <a href="{{ route('login') }}" class="text-sm font-semibold italic">

                Sign In

            </a>

        </div>

    </div>

</form>


<script>
    document.addEventListener(
        'DOMContentLoaded',
        function() {

            /*
            |--------------------------------------------------------------------------
            | INPUT ELEMENTS
            |--------------------------------------------------------------------------
            */

            const guardianName =
                document.getElementById(
                    'guardian_name'
                );

            const relationship =
                document.getElementById(
                    'relationship'
                );

            const contactNumber =
                document.getElementById(
                    'contact_number'
                );

            const province =
                document.getElementById(
                    'province'
                );

            const city =
                document.getElementById(
                    'city'
                );

            const barangay =
                document.getElementById(
                    'barangay'
                );

            const streetAddress =
                document.getElementById(
                    'street_address'
                );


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
            | GUARDIAN NAME
            |--------------------------------------------------------------------------
            */

            guardianName.addEventListener(
                'input',
                function() {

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
            |--------------------------------------------------------------------------
            | RELATIONSHIP
            |--------------------------------------------------------------------------
            */

            relationship.addEventListener(
                'input',
                function() {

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
            |--------------------------------------------------------------------------
            | GUARDIAN CONTACT NUMBER
            |--------------------------------------------------------------------------
            */

            contactNumber.addEventListener(
                'input',
                function() {

                    /*
                     * Numbers only.
                     */

                    this.value =
                        this.value.replace(
                            /\D/g,
                            ''
                        );


                    /*
                     * Maximum 11 digits.
                     */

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
            | PROVINCE
            |--------------------------------------------------------------------------
            */

            province.addEventListener(
                'input',
                function() {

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
            |--------------------------------------------------------------------------
            | CITY / MUNICIPALITY
            |--------------------------------------------------------------------------
            */

            city.addEventListener(
                'input',
                function() {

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
            |--------------------------------------------------------------------------
            | BARANGAY
            |--------------------------------------------------------------------------
            */

            barangay.addEventListener(
                'input',
                function() {

                    this.value =
                        this.value.replace(
                            /[^a-zA-Z0-9\s.'-]/g,
                            ''
                        );


                    this.value =
                        capitalizeWords(
                            this.value
                        );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | HOUSE NO. / STREET / PUROK
            |--------------------------------------------------------------------------
            */

            streetAddress.addEventListener(
                'input',
                function() {

                    this.value =
                        this.value.replace(
                            /[^a-zA-Z0-9\s.,'\/#-]/g,
                            ''
                        );


                    this.value =
                        capitalizeWords(
                            this.value
                        );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | FORMAT AUTOFILLED / EXISTING VALUES
            |--------------------------------------------------------------------------
            |
            | The CSV values are only placed inside the inputs.
            |
            | None of these inputs are readonly or disabled, so the applicant
            | can still edit every autofilled field.
            |
            */

            guardianName.value =
                capitalizeWords(
                    guardianName.value
                );


            relationship.value =
                capitalizeWords(
                    relationship.value
                );


            province.value =
                capitalizeWords(
                    province.value
                );


            city.value =
                capitalizeWords(
                    city.value
                );


            barangay.value =
                capitalizeWords(
                    barangay.value
                );


            streetAddress.value =
                capitalizeWords(
                    streetAddress.value
                );

        }
    );
</script>


@endsection
