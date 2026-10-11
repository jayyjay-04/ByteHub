<div id="editModal" class="hidden fixed inset-0 bg-black/30 flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-[900px] max-h-[92vh] overflow-y-auto rounded-xl shadow-xl p-5">

        <!-- HEADER -->

        <div class="mb-4 border-b border-gray-400 pb-3">

            <h2 class="text-2xl font-bold text-gray-800">
                Edit Event
            </h2>

            <p class="text-sm text-gray-500">
                Update and modify existing event details.
            </p>

        </div>


        <form id="editEventForm" method="POST" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <?php echo method_field('PUT'); ?>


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

                            <input id="editTitle" type="text" name="title" required maxlength="255"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                        </div>


                        <!-- DESCRIPTION -->

                        <div class="mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Description
                                <span class="text-red-500">*</span>

                            </label>

                            <textarea id="editDescription" name="description" rows="5" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm resize-y focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]"></textarea>

                        </div>


                        <!-- VENUE -->

                        <div class="mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Venue
                                <span class="text-red-500">*</span>

                            </label>

                            <input id="editVenue" type="text" name="venue" required maxlength="255"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                        </div>


                        <!-- DATE + TIME -->

                        <div class="grid grid-cols-2 gap-3 mb-3">


                            <!-- DATE -->

                            <div>

                                <label class="block text-sm font-medium text-gray-800 mb-1">

                                    Date
                                    <span class="text-red-500">*</span>

                                </label>

                                <input id="editDate" type="date" name="event_date" min="<?php echo e(now()->toDateString()); ?>"
                                    max="2100-12-31" required
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                            </div>


                            <!-- TIME -->

                            <div>

                                <label class="block text-sm font-medium text-gray-800 mb-1">

                                    Time
                                    <span class="text-red-500">*</span>

                                </label>

                                <input id="editTime" type="time" name="event_time" required
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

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

                                <select id="editRegistrationRequired" name="registration_required" required
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                                    <option value="1">
                                        pre-registration
                                    </option>

                                    <option value="0">
                                        No pre-registration
                                    </option>

                                </select>

                            </div>


                            <!-- MAXIMUM PARTICIPANTS -->

                            <div id="editMaxParticipantsField">

                                <label class="block text-sm font-medium text-gray-800 mb-1">

                                    Maximum Participant

                                </label>

                                <input id="editMaxParticipants" type="number" name="max_participants" min="1"
                                    max="9999" step="1" inputmode="numeric" placeholder="Optional"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                            </div>

                        </div>


                        <!-- REGISTRATION FEE -->

                        <div id="editRegistrationFeeField" class="mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Registration Fee

                            </label>

                            <input id="editFee" type="number" name="event_fee" min="0" max="99999.99"
                                step="0.01" inputmode="decimal" placeholder="Optional"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                            <p class="mt-1 text-xs text-gray-500">
                                Maximum 99,999.99
                            </p>

                        </div>


                        <!-- REGISTRATION FEE DEADLINE -->

                        <div id="editRegistrationFeeDeadlineField" class="hidden mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Registration Fee Deadline

                            </label>

                            <input id="editRegistrationFeeDeadline" type="date" name="registration_fee_deadline"
                                max="2100-12-31"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

                        </div>


                        <!-- REGISTRATION DEADLINE -->

                        <div id="editRegistrationDeadlineField" class="mb-3">

                            <label class="block text-sm font-medium text-gray-800 mb-1">

                                Registration Deadline
                                <span id="editRegistrationDeadlineRequired" class="text-red-500">*</span>

                            </label>

                            <input id="editRegistrationDeadline" type="date" name="registration_deadline"
                                max="2100-12-31"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e] focus:border-[#123f5e]">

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


                            <!-- PREVIEW AREA -->

                            <div
                                class="border-2 border-dashed border-gray-400 min-h-[285px] flex items-center justify-center rounded-md">

                                <img id="editPosterPreview" src="<?php echo e(asset('Images/placeholder-image.png')); ?>"
                                    class="max-w-full max-h-[250px] object-contain rounded"
                                    alt="Event poster preview">

                            </div>


                            <p class="text-xs text-gray-500 mt-2">

                                PNG, JPEG, or JPG (max. 50mb)

                            </p>


                            <!-- HIDDEN INPUT -->

                            <input id="editPosterInput" type="file" name="poster"
                                accept=".png,.jpg,.jpeg,image/png,image/jpeg" class="hidden">


                            <!-- UPLOAD BUTTON -->

                            <label for="editPosterInput"
                                class="mt-4 w-full bg-[#123f5e] text-white px-4 py-3 rounded-md flex items-center justify-center gap-2 cursor-pointer hover:bg-[#0f354f] transition">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M7 16a4 4 0 01-.88-7.903A5.002 5.002 0 0116.9 6.1 4.5 4.5 0 0117.5 15H15m-3-3v9m0-9l-3 3" />

                                </svg>

                                <span class="text-sm font-semibold">
                                    Change Photo
                                </span>

                            </label>


                            <?php $__errorArgs = ['poster'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-xs text-red-600">
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>


                        </div>

                    </div>

                </div>

            </div>


            <!-- BUTTONS -->

            <div class="flex justify-end gap-4 mt-5">

                <button type="button" onclick="closeEditModal()"
                    class="px-6 py-2.5 border border-gray-400 rounded-md text-sm font-medium text-gray-800 bg-white hover:bg-gray-50">

                    Cancel

                </button>


                <button type="submit"
                    class="px-7 py-2.5 bg-[#123f5e] text-white rounded-md text-sm font-semibold hover:bg-[#0f354f]">

                    Update Event

                </button>

            </div>

        </form>

    </div>

</div>


<script>
    /*
    |--------------------------------------------------------------------------
    | Open Edit Modal
    |--------------------------------------------------------------------------
    */

    function openEditModal(
        id,
        title,
        description,
        venue,
        date,
        time,
        registrationRequired,
        fee,
        maxParticipants,
        registrationDeadline,
        poster,
        registrationFeeDeadline
    ) {

        document
            .getElementById('editEventForm')
            .action = '/admin/events/' + id;


        /*
        |--------------------------------------------------------------------------
        | Basic Event Information
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('editTitle')
            .value = title ?? '';


        document
            .getElementById('editDescription')
            .value = description ?? '';


        document
            .getElementById('editVenue')
            .value = venue ?? '';


        document
            .getElementById('editDate')
            .value = date ?? '';


        document
            .getElementById('editTime')
            .value = time ? time.substring(0, 5) : '';


        /*
        |--------------------------------------------------------------------------
        | Registration Information
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('editRegistrationRequired')
            .value = registrationRequired ?? '1';


        document
            .getElementById('editFee')
            .value = fee ?? '';


        document
            .getElementById('editMaxParticipants')
            .value = maxParticipants ?? '';


        document
            .getElementById('editRegistrationDeadline')
            .value = registrationDeadline ?? '';


        document
            .getElementById('editRegistrationFeeDeadline')
            .value = registrationFeeDeadline ?? '';


        /*
        |--------------------------------------------------------------------------
        | Poster
        |--------------------------------------------------------------------------
        */

        if (poster) {

            document
                .getElementById('editPosterPreview')
                .src = poster;

        } else {

            document
                .getElementById('editPosterPreview')
                .src = "<?php echo e(asset('Images/placeholder-image.png')); ?>";

        }


        /*
        |--------------------------------------------------------------------------
        | Update Registration Fields
        |--------------------------------------------------------------------------
        */

        toggleEditRegistrationFields();


        /*
        |--------------------------------------------------------------------------
        | Open Modal
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('editModal')
            .classList
            .remove('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Close Edit Modal
    |--------------------------------------------------------------------------
    */

    function closeEditModal() {

        document
            .getElementById('editModal')
            .classList
            .add('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Registration Fields
    |--------------------------------------------------------------------------
    */

    function toggleEditRegistrationFields() {

        const registrationMethod =
            document
            .getElementById('editRegistrationRequired')
            .value;

        const isPreRegistration =
            registrationMethod === '1';


        const maxParticipantsField =
            document.getElementById(
                'editMaxParticipantsField'
            );


        const registrationFeeField =
            document.getElementById(
                'editRegistrationFeeField'
            );


        const registrationFeeDeadlineField =
            document.getElementById(
                'editRegistrationFeeDeadlineField'
            );


        const registrationDeadlineField =
            document.getElementById(
                'editRegistrationDeadlineField'
            );


        const maxParticipants =
            document.getElementById(
                'editMaxParticipants'
            );


        const registrationFee =
            document.getElementById(
                'editFee'
            );


        const registrationFeeDeadline =
            document.getElementById(
                'editRegistrationFeeDeadline'
            );


        const registrationDeadline =
            document.getElementById(
                'editRegistrationDeadline'
            );


        const registrationDeadlineRequired =
            document.getElementById(
                'editRegistrationDeadlineRequired'
            );


        /*
        |--------------------------------------------------------------------------
        | NO PRE-REGISTRATION
        |--------------------------------------------------------------------------
        */

        if (!isPreRegistration) {

            /*
            | Maximum Participants
            */

            maxParticipantsField
                .classList
                .add('hidden');

            maxParticipants.disabled = true;
            maxParticipants.value = '';


            /*
            | Registration Fee
            */

            registrationFeeField
                .classList
                .add('hidden');

            registrationFee.disabled = true;
            registrationFee.value = '';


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
        | Maximum Participants
        */

        maxParticipantsField
            .classList
            .remove('hidden');

        maxParticipants.disabled = false;


        /*
        | Registration Fee
        */

        registrationFeeField
            .classList
            .remove('hidden');

        registrationFee.disabled = false;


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
        |--------------------------------------------------------------------------
        | Registration Fee Deadline
        |--------------------------------------------------------------------------
        */

        updateEditRegistrationFeeDeadline();

    }


    /*
    |--------------------------------------------------------------------------
    | Registration Fee Deadline
    |--------------------------------------------------------------------------
    */

    function updateEditRegistrationFeeDeadline() {

        const registrationMethod =
            document
            .getElementById(
                'editRegistrationRequired'
            )
            .value;


        const registrationFee =
            document
            .getElementById(
                'editFee'
            );


        const deadlineField =
            document
            .getElementById(
                'editRegistrationFeeDeadlineField'
            );


        const deadline =
            document
            .getElementById(
                'editRegistrationFeeDeadline'
            );


        /*
        |--------------------------------------------------------------------------
        | No Pre-Registration
        |--------------------------------------------------------------------------
        */

        if (registrationMethod !== '1') {

            deadlineField
                .classList
                .add('hidden');

            deadline.disabled = true;

            deadline
                .removeAttribute('required');

            deadline.value = '';

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Paid Pre-Registration
        |--------------------------------------------------------------------------
        */

        const fee =
            parseFloat(
                registrationFee.value || 0
            );


        if (fee > 0) {

            deadlineField
                .classList
                .remove('hidden');

            deadline.disabled = false;

            deadline
                .setAttribute(
                    'required',
                    'required'
                );

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Free Pre-Registration
        |--------------------------------------------------------------------------
        */

        deadlineField
            .classList
            .add('hidden');

        deadline.disabled = true;

        deadline
            .removeAttribute('required');

        deadline.value = '';

    }


    /*
    |--------------------------------------------------------------------------
    | Registration Method Change
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('editRegistrationRequired')
        .addEventListener(
            'change',
            function() {

                toggleEditRegistrationFields();

                updateEditDeadlineLimits();

            }
        );


    /*
    |--------------------------------------------------------------------------
    | Registration Fee Change
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('editFee')
        .addEventListener(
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


                updateEditRegistrationFeeDeadline();

            }
        );


    /*
    |--------------------------------------------------------------------------
    | Maximum Participants
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('editMaxParticipants')
        .addEventListener(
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
    | Date Limits
    |--------------------------------------------------------------------------
    */

    const editDate =
        document.getElementById(
            'editDate'
        );


    const editRegistrationDeadline =
        document.getElementById(
            'editRegistrationDeadline'
        );


    const editRegistrationFeeDeadline =
        document.getElementById(
            'editRegistrationFeeDeadline'
        );


    editDate.setAttribute(
        'max',
        '2100-12-31'
    );


    editRegistrationDeadline.setAttribute(
        'max',
        '2100-12-31'
    );


    editRegistrationFeeDeadline.setAttribute(
        'max',
        '2100-12-31'
    );


    /*
    |--------------------------------------------------------------------------
    | Deadline Relationship
    |--------------------------------------------------------------------------
    */

    function updateEditDeadlineLimits() {

        const selectedEventDate =
            editDate.value;


        /*
        | Registration deadline cannot exceed
        | the event date.
        */

        if (selectedEventDate) {

            editRegistrationDeadline.setAttribute(
                'max',
                selectedEventDate
            );

            editRegistrationFeeDeadline.setAttribute(
                'max',
                selectedEventDate
            );

        }


        /*
        | Fee deadline cannot exceed
        | registration deadline.
        */

        const selectedRegistrationDeadline =
            editRegistrationDeadline.value;


        if (selectedRegistrationDeadline) {

            editRegistrationFeeDeadline.setAttribute(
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

    editDate.addEventListener(
        'change',
        updateEditDeadlineLimits
    );


    editRegistrationDeadline.addEventListener(
        'change',
        updateEditDeadlineLimits
    );


    /*
    |--------------------------------------------------------------------------
    | Poster Preview
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('editPosterInput')
        .addEventListener(
            'change',
            function(event) {

                const file =
                    event.target.files[0];


                if (!file) {

                    return;

                }


                const reader =
                    new FileReader();


                reader.onload =
                    function(e) {

                        document
                            .getElementById(
                                'editPosterPreview'
                            )
                            .src =
                            e.target.result;

                    };


                reader.readAsDataURL(file);

            }
        );
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/edit-modal.blade.php ENDPATH**/ ?>