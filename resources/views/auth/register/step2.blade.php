@extends('layouts.registration')

@section('progress')
    <x-progress-bar :step="2" />
@endsection

@section('content')

@section('page-title', 'Register new account')

@section('page-subtitle')
    Join ByteHub and start connecting, creating, and collaborating in one place.
@endsection

<h2 class="text-2xl font-bold text-gray-800 mb-12">
    In Case of Emergency
</h2>

<form method="POST" action="{{ url('/register/step-2') }}">
    @csrf

    <div class="max-w-[700px] mx-auto">

        <!-- ROW 1 -->

        <div class="grid grid-cols-2 gap-8">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Parent/Guardian Name
                </label>

                <input type="text" name="guardian_name"
                    value="{{ old('guardian_name', session('registration.emergency.guardian_name')) }}"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Relationship
                </label>

                <input type="text" name="relationship"
                    value="{{ old('relationship', session('registration.emergency.relationship')) }}"
                    placeholder="e.g., Gaurdian" class="w-full border border-gray-400 rounded px-3 py-2 text-sm"
                    required>

            </div>

        </div>

        <!-- ROW 2 -->

        <div class="grid grid-cols-2 gap-8 mt-8">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Parent/Guardian Contact Number
                </label>

                <input type="text" name="contact_number" maxlength="11"
                    value="{{ old('contact_number', session('registration.emergency.contact_number')) }}"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Province
                </label>

                <input type="text" name="province"
                    value="{{ old('province', session('registration.emergency.province')) }}"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" placeholder="e.g., Bulacan"
                    required>

            </div>

        </div>

        <!-- ROW 3 -->

        <div class="grid grid-cols-2 gap-8 mt-8">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    City / Municipality
                </label>

                <input type="text" name="city" value="{{ old('city', session('registration.emergency.city')) }}"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" placeholder="e.g., Bulakan"
                    required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Barangay
                </label>

                <input type="text" name="barangay"
                    value="{{ old('barangay', session('registration.emergency.barangay')) }}"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" placeholder="e.g., Matungao"
                    required>

            </div>

        </div>

        <!-- ROW 4 -->

        <div class="mt-8">

            <label class="block text-sm text-gray-700 mb-2">
                House No. / Street / Purok
            </label>

            <input type="text" name="street_address"
                value="{{ old('street_address', session('registration.emergency.street_address')) }}"
                class="w-full border border-gray-400 rounded px-3 py-2 text-sm" placeholder="e.g., Triple junction"
                required>

        </div>

        <!-- BUTTONS -->

        <div class="flex justify-center items-center gap-6 mt-16">

            <a href="{{ route('register.step1') }}"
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

<script>
    const guardianName = document.querySelector('[name="guardian_name"]');
    const relationship = document.querySelector('[name="relationship"]');
    const contactNumber = document.querySelector('[name="contact_number"]');

    guardianName.addEventListener('input', function() {

        this.value = this.value.replace(/[^a-zA-Z\s'-]/g, '');

    });

    relationship.addEventListener('input', function() {

        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');

    });

    contactNumber.addEventListener('input', function() {

        this.value = this.value.replace(/\D/g, '');

        if (this.value.length > 11) {

            this.value = this.value.slice(0, 11);

        }

    });
</script>

@endsection
