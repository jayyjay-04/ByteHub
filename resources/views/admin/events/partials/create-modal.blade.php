<div id="createModal" class="hidden fixed inset-0 bg-black/30 flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-[900px] max-h-[92vh] overflow-y-auto rounded-xl shadow-xl p-5">

        <!-- HEADER -->

        <div class="mb-4 border-b border-gray-400 pb-3">

            <h2 class="text-2xl font-bold text-gray-800">
                Create Event
            </h2>

            <p class="text-sm text-gray-500">
                Manage event details.
            </p>

        </div>

        <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- ==========================================================
                     LEFT PANEL - EVENT DETAILS
                     ========================================================== -->

                <div class="border border-gray-300 rounded-lg overflow-hidden">

                    <!-- PANEL HEADER -->

                    <div class="bg-[#557891] px-5 py-3">

                        <h3 class="text-white font-bold text-base">
                            Event Details
                        </h3>

                    </div>

                    <!-- PANEL CONTENT -->

                    <div class="p-5">

                        <!-- EVENT TITLE -->

                        <div class="mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Event Title
                                <span class="text-red-500">*</span>

                            </label>

                            <input type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                            @error('title')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- DESCRIPTION -->

                        <div class="mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Description
                                <span class="text-red-500">*</span>

                            </label>

                            <textarea name="description" rows="5" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm resize-y focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">{{ old('description') }}</textarea>

                            @error('description')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- VENUE -->

                        <div class="mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Venue
                                <span class="text-red-500">*</span>

                            </label>

                            <input type="text" name="venue" value="{{ old('venue') }}" required maxlength="255"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                            @error('venue')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- DATE + TIME -->

                        <div class="grid grid-cols-2 gap-3 mb-3">

                            <!-- DATE -->

                            <div>

                                <label class="block text-sm font-medium text-gray-800 mb-1">

                                    Date
                                    <span class="text-red-500">*</span>

                                </label>

                                <input id="eventDate" type="date" name="event_date" value="{{ old('event_date') }}"
                                    min="{{ now()->toDateString() }}" max="2100-12-31" required
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                                @error('event_date')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            <!-- TIME -->

                            <div>

                                <label class="block text-sm font-medium text-gray-800 mb-1">

                                    Time
                                    <span class="text-red-500">*</span>

                                </label>

                                <input type="time" name="event_time" value="{{ old('event_time') }}" required
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                                @error('event_time')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                        <!-- REGISTRATION METHOD + MAXIMUM PARTICIPANTS -->

                        <div class="grid grid-cols-2 gap-3 mb-3">

                            <!-- REGISTRATION METHOD -->

                            <div>

                                <label class="block text-sm font-medium text-gray-800 mb-1">

                                    Registration Method
                                    <span class="text-red-500">*</span>

                                </label>

                                <select id="registrationRequired" name="registration_required" required
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                                    <option value="1"
                                        {{ old('registration_required', '1') == '1' ? 'selected' : '' }}>
                                        Req. pre-registration
                                    </option>

                                    <option value="0"
                                        {{ old('registration_required') === '0' ? 'selected' : '' }}>
                                        No pre-registration
                                    </option>

                                </select>

                                @error('registration_required')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            <!-- MAXIMUM PARTICIPANTS -->

                            <div>

                                <label class="block text-sm font-medium text-gray-800 mb-1">

                                    Maximum Participant

                                </label>

                                <input id="maxParticipants" type="number" name="max_participants"
                                    value="{{ old('max_participants') }}" min="1" max="9999" step="1"
                                    inputmode="numeric" placeholder="Optional"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                                @error('max_participants')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                        <!-- REGISTRATION FEE -->

                        <div id="registrationFeeField" class="mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Registration Fee

                            </label>

                            <input id="eventFee" type="number" name="event_fee" value="{{ old('event_fee') }}"
                                min="0" max="99999.99" step="0.01" inputmode="decimal" placeholder="Optional"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                            <p class="mt-1 text-xs text-gray-500">
                                Maximum 99,999.99
                            </p>

                            @error('event_fee')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- REGISTRATION FEE DEADLINE -->

                        <div id="registrationFeeDeadlineField" class="hidden mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Registration Fee Deadline

                            </label>

                            <input id="registrationFeeDeadline" type="date" name="registration_fee_deadline"
                                value="{{ old('registration_fee_deadline') }}" max="2100-12-31"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                            @error('registration_fee_deadline')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- REGISTRATION DEADLINE -->

                        <div id="registrationDeadlineField" class="mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Registration Deadline
                                <span id="registrationDeadlineRequired" class="text-red-500">*</span>

                            </label>

                            <input id="registrationDeadline" type="date" name="registration_deadline"
                                value="{{ old('registration_deadline') }}" max="2100-12-31"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                            @error('registration_deadline')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                </div>


                <!-- ==========================================================
                     RIGHT PANEL - UPLOAD PHOTO
                     ========================================================== -->

                <div class="border border-gray-300 rounded-lg overflow-hidden">

                    <!-- PANEL HEADER -->

                    <div class="bg-[#557891] px-5 py-3">

                        <h3 class="text-white font-bold text-base">
                            Upload Photo
                        </h3>

                    </div>

                    <!-- PANEL CONTENT -->

                    <div class="p-5">

                        <div class="border border-gray-300 rounded-md bg-[#f7faf8] p-5">

                            <!-- UPLOAD AREA -->

                            <label for="posterInput"
                                class="border-2 border-dashed border-gray-400 min-h-[285px] flex flex-col items-center justify-center cursor-pointer hover:bg-gray-50 transition rounded-md">

                                <div id="uploadPlaceholder"
                                    class="flex flex-col items-center justify-center text-center">

                                    <!-- UPLOAD ICON -->

                                    <svg class="w-12 h-12 text-[#163f56] mb-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M7 16a4 4 0 01-.88-7.903A5.002 5.002 0 0116.9 6.1 4.5 4.5 0 0117.5 15H15m-3-3v9m0-9l-3 3m3-3l3 3" />

                                    </svg>

                                    <p class="text-sm text-gray-500">
                                        Drag and drop or click to upload
                                    </p>

                                </div>

                                <!-- PREVIEW -->

                                <img id="posterPreview" src="{{ asset('Images/placeholder-image.png') }}"
                                    class="hidden max-w-full max-h-[250px] object-contain rounded"
                                    alt="Event poster preview">

                            </label>

                            <p class="text-xs text-gray-500 mt-2">

                                PNG, JPEG, or JPG (max. 50mb)

                            </p>

                            <!-- HIDDEN INPUT -->

                            <input id="posterInput" type="file" name="poster"
                                accept=".png,.jpg,.jpeg,image/png,image/jpeg" class="hidden">

                            <!-- UPLOAD BUTTON -->

                            <label for="posterInput"
                                class="mt-4 w-full bg-[#123f5e] text-white px-4 py-3 rounded-md flex items-center justify-center gap-2 cursor-pointer hover:bg-[#0f354f] transition">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M7 16a4 4 0 01-.88-7.903A5.002 5.002 0 0116.9 6.1 4.5 4.5 0 0117.5 15H15m-3-3v9m0-9l-3 3m3-3l3 3" />

                                </svg>

                                <span class="text-sm font-semibold">
                                    Upload Photo
                                </span>

                            </label>

                            @error('poster')
                                <p class="mt-2 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>


            <!-- BUTTONS -->

            <div class="flex justify-end gap-4 mt-5">

                <button type="button" onclick="closeCreateModal()"
                    class="px-6 py-2.5 border border-gray-400 rounded-md text-sm font-medium text-gray-800 bg-white hover:bg-gray-50">

                    Cancel

                </button>

                <button type="submit"
                    class="px-7 py-2.5 bg-[#123f5e] text-white rounded-md text-sm font-semibold hover:bg-[#0f354f]">

                    Post Event

                </button>

            </div>

        </form>

    </div>

</div>


<script>
    /*
    |--------------------------------------------------------------------------
    | Open / Close Modal
    |--------------------------------------------------------------------------
    */

    function openCreateModal() {

        document
            .getElementById('createModal')
            .classList
            .remove('hidden');

    }


    function closeCreateModal() {

        document
            .getElementById('createModal')
            .classList
            .add('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Poster Preview
    |--------------------------------------------------------------------------
    */

    const posterInput =
        document.getElementById('posterInput');

    const posterPreview =
        document.getElementById('posterPreview');

    const uploadPlaceholder =
        document.getElementById('uploadPlaceholder');


    posterInput.addEventListener(
        'change',
        function(event) {

            const file =
                event.target.files[0];

            if (!file) {

                posterPreview.classList.add('hidden');

                uploadPlaceholder.classList.remove('hidden');

                return;

            }

            const reader =
                new FileReader();

            reader.onload =
                function(e) {

                    posterPreview.src =
                        e.target.result;

                    posterPreview.classList.remove('hidden');

                    uploadPlaceholder.classList.add('hidden');

                };

            reader.readAsDataURL(file);

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Registration Method Elements
    |--------------------------------------------------------------------------
    */

    const registrationRequired =
        document.getElementById(
            'registrationRequired'
        );

    const registrationFeeField =
        document.getElementById(
            'registrationFeeField'
        );

    const registrationFeeDeadlineField =
        document.getElementById(
            'registrationFeeDeadlineField'
        );

    const eventFee =
        document.getElementById(
            'eventFee'
        );

    const registrationFeeDeadline =
        document.getElementById(
            'registrationFeeDeadline'
        );

    const registrationDeadlineField =
        document.getElementById(
            'registrationDeadlineField'
        );

    const registrationDeadline =
        document.getElementById(
            'registrationDeadline'
        );

    const registrationDeadlineRequired =
        document.getElementById(
            'registrationDeadlineRequired'
        );


    /*
    |--------------------------------------------------------------------------
    | Registration Method
    |--------------------------------------------------------------------------
    */

    function toggleRegistrationFields() {

        const isPreRegistration =
            registrationRequired.value === '1';


        /*
        |--------------------------------------------------------------------------
        | NO PRE-REGISTRATION
        |--------------------------------------------------------------------------
        */

        if (!isPreRegistration) {

            /*
            | Registration Fee
            */

            registrationFeeField
                .classList
                .add('hidden');

            eventFee.value = '';


            /*
            | Registration Fee Deadline
            */

            registrationFeeDeadlineField
                .classList
                .add('hidden');

            registrationFeeDeadline.disabled = true;

            registrationFeeDeadline
                .removeAttribute('required');

            registrationFeeDeadline.value = '';


            /*
            | Registration Deadline
            */

            registrationDeadlineField
                .classList
                .add('hidden');

            registrationDeadline.disabled = true;

            registrationDeadline
                .removeAttribute('required');

            registrationDeadline.value = '';

            registrationDeadlineRequired
                .classList
                .add('hidden');

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | PRE-REGISTRATION
        |--------------------------------------------------------------------------
        */

        /*
        | Registration Fee
        */

        registrationFeeField
            .classList
            .remove('hidden');


        /*
        | Registration Deadline
        */

        registrationDeadlineField
            .classList
            .remove('hidden');

        registrationDeadline.disabled = false;

        registrationDeadline
            .setAttribute(
                'required',
                'required'
            );

        registrationDeadlineRequired
            .classList
            .remove('hidden');


        /*
        | Registration Fee Deadline
        |
        | Visibility depends on whether the event
        | has a registration fee greater than 0.
        */

        updateRegistrationFeeDeadline();

    }


    /*
    |--------------------------------------------------------------------------
    | Registration Fee Deadline
    |--------------------------------------------------------------------------
    */

    function updateRegistrationFeeDeadline() {

        /*
        | Never show this field when there is
        | no pre-registration.
        */

        if (registrationRequired.value !== '1') {

            registrationFeeDeadlineField
                .classList
                .add('hidden');

            registrationFeeDeadline.disabled = true;

            registrationFeeDeadline
                .removeAttribute('required');

            registrationFeeDeadline.value = '';

            return;
        }


        /*
        | Get registration fee.
        */

        const fee =
            parseFloat(
                eventFee.value || 0
            );


        /*
        |--------------------------------------------------------------------------
        | Paid Pre-Registration Event
        |--------------------------------------------------------------------------
        */

        if (fee > 0) {

            registrationFeeDeadlineField
                .classList
                .remove('hidden');

            registrationFeeDeadline.disabled = false;

            registrationFeeDeadline
                .setAttribute(
                    'required',
                    'required'
                );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Free Pre-Registration Event
        |--------------------------------------------------------------------------
        */

        registrationFeeDeadlineField
            .classList
            .add('hidden');

        registrationFeeDeadline.disabled = true;

        registrationFeeDeadline
            .removeAttribute('required');

        registrationFeeDeadline.value = '';

    }


    /*
    |--------------------------------------------------------------------------
    | Registration Method Change
    |--------------------------------------------------------------------------
    */

    registrationRequired.addEventListener(
        'change',
        function() {

            toggleRegistrationFields();

            updateDeadlineLimits();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Maximum Participant - Whole Numbers Only
    |--------------------------------------------------------------------------
    */

    const maxParticipants =
        document.getElementById(
            'maxParticipants'
        );


    maxParticipants.addEventListener(
        'input',
        function() {

            this.value =
                this.value.replace(
                    /[^0-9]/g,
                    ''
                );


            if (
                this.value !== '' &&
                Number(this.value) > 9999
            ) {

                this.value = '9999';

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Registration Fee - Maximum 99,999.99
    |--------------------------------------------------------------------------
    */

    eventFee.addEventListener(
        'input',
        function() {

            let value =
                this.value;


            /*
            | Remove invalid characters
            */

            value =
                value.replace(
                    /[^0-9.]/g,
                    ''
                );


            /*
            | Allow only one decimal point
            */

            const firstDot =
                value.indexOf('.');


            if (firstDot !== -1) {

                value =
                    value.substring(
                        0,
                        firstDot + 1
                    ) +
                    value
                    .substring(
                        firstDot + 1
                    )
                    .replace(
                        /\./g,
                        ''
                    );

            }


            /*
            | Maximum 2 decimal places
            */

            if (value.includes('.')) {

                const parts =
                    value.split('.');

                value =
                    parts[0] +
                    '.' +
                    parts[1].substring(
                        0,
                        2
                    );

            }


            /*
            | Maximum 99,999.99
            */

            if (
                value !== '' &&
                Number(value) > 99999.99
            ) {

                value = '99999.99';

            }


            this.value = value;


            /*
            | Update deadline visibility
            */

            updateRegistrationFeeDeadline();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Date Limits
    |--------------------------------------------------------------------------
    */

    const eventDate =
        document.getElementById(
            'eventDate'
        );


    const today =
        new Date();


    const formattedToday =
        today.getFullYear() +
        '-' +
        String(
            today.getMonth() + 1
        ).padStart(2, '0') +
        '-' +
        String(
            today.getDate()
        ).padStart(2, '0');


    eventDate.setAttribute(
        'min',
        formattedToday
    );

    eventDate.setAttribute(
        'max',
        '2100-12-31'
    );

    registrationDeadline.setAttribute(
        'max',
        '2100-12-31'
    );

    registrationFeeDeadline.setAttribute(
        'max',
        '2100-12-31'
    );


    /*
    |--------------------------------------------------------------------------
    | Deadline Relationship
    |--------------------------------------------------------------------------
    */

    function updateDeadlineLimits() {

        const selectedEventDate =
            eventDate.value;


        /*
        | Registration deadline cannot be
        | after the event date.
        */

        if (selectedEventDate) {

            registrationDeadline.setAttribute(
                'max',
                selectedEventDate
            );

            registrationFeeDeadline.setAttribute(
                'max',
                selectedEventDate
            );

        }


        /*
        | Fee deadline cannot be after
        | registration deadline.
        */

        const selectedRegistrationDeadline =
            registrationDeadline.value;


        if (selectedRegistrationDeadline) {

            registrationFeeDeadline.setAttribute(
                'max',
                selectedRegistrationDeadline
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Date Change Events
    |--------------------------------------------------------------------------
    */

    eventDate.addEventListener(
        'change',
        updateDeadlineLimits
    );


    registrationDeadline.addEventListener(
        'change',
        updateDeadlineLimits
    );


    /*
    |--------------------------------------------------------------------------
    | Initial State
    |--------------------------------------------------------------------------
    */

    toggleRegistrationFields();

    updateRegistrationFeeDeadline();

    updateDeadlineLimits();
</script>


@if ($errors->any())
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                openCreateModal();

            }
        );
    </script>
@endif
