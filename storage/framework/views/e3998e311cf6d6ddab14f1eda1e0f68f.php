<div id="editModal" class="hidden fixed inset-0 bg-black/30 flex items-center justify-center z-50">

    <div class="bg-white w-[820px] max-h-[85vh] overflow-y-auto rounded-xl shadow-xl p-5">

        <!-- HEADER -->

        <div class="mb-4">

            <h2 class="text-2xl font-bold text-gray-800">

                Edit Event Details

            </h2>

            <p class="text-sm text-gray-500">

                Update and modify existing event details.

            </p>

        </div>

        <form id="editEventForm" method="POST" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <?php echo method_field('PUT'); ?>

            <div class="grid grid-cols-2 gap-4">

                <!-- LEFT SIDE -->

                <div>

                    <!-- EVENT TITLE -->

                    <div class="mb-3">

                        <label class="block text-sm font-medium mb-1">

                            Event Title <span class="text-red-500">*</span>

                        </label>

                        <input id="editTitle" type="text" name="title" required
                            class="w-full border border-gray-400 rounded px-3 py-2">

                    </div>

                    <!-- DESCRIPTION -->

                    <div class="mb-3">

                        <label class="block text-sm font-medium mb-1">

                            Description <span class="text-red-500">*</span>

                        </label>

                        <textarea id="editDescription" name="description" rows="3" required
                            class="w-full border border-gray-400 rounded px-3 py-2"></textarea>

                    </div>

                    <!-- VENUE -->

                    <div class="mb-3">

                        <label class="block text-sm font-medium mb-1">

                            Venue <span class="text-red-500">*</span>

                        </label>

                        <input id="editVenue" type="text" name="venue" required
                            class="w-full border border-gray-400 rounded px-3 py-2">

                    </div>

                    <!-- DATE + TIME -->

                    <div class="grid grid-cols-2 gap-3 mb-3">

                        <div>

                            <label class="block text-sm font-medium mb-1">

                                Date <span class="text-red-500">*</span>

                            </label>

                            <input id="editDate" type="date" name="event_date" required
                                class="w-full border border-gray-400 rounded px-3 py-2">

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-1">

                                Time <span class="text-red-500">*</span>

                            </label>

                            <input id="editTime" type="time" name="event_time" required
                                class="w-full border border-gray-400 rounded px-3 py-2">

                        </div>

                    </div>

                    <!-- PRE REGISTERED + FEE -->

                    <div class="grid grid-cols-2 gap-3 mb-3">

                        <div>

                            <label class="block text-sm font-medium mb-1">

                                Pre-Registered <span class="text-red-500">*</span>

                            </label>

                            <select id="editRegistrationRequired" name="registration_required"
                                class="w-full border border-gray-400 rounded px-3 py-2">

                                <option value="1">

                                    Yes

                                </option>

                                <option value="0">

                                    No

                                </option>

                            </select>

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-1">

                                Registration Fee

                            </label>

                            <input id="editFee" type="number" name="event_fee" min="0" step="0.01"
                                class="w-full border border-gray-400 rounded px-3 py-2">

                        </div>

                    </div>

                    <!-- CONDITIONAL REGISTRATION FIELDS -->

                    <div id="editRegistrationFields">

                        <div class="mb-3">

                            <label class="block text-sm font-medium mb-1">

                                Maximum Participants <span class="text-red-500">*</span>

                            </label>

                            <input id="editMaxParticipants" type="number" name="max_participants" min="1"
                                class="w-full border border-gray-400 rounded px-3 py-2">

                        </div>

                        <div class="mb-3">

                            <label class="block text-sm font-medium mb-1">

                                Registration Deadline <span class="text-red-500">*</span>

                            </label>

                            <input id="editRegistrationDeadline" type="date" name="registration_deadline"
                                class="w-full border border-gray-400 rounded px-3 py-2">

                        </div>

                    </div>

                </div>

                <!-- RIGHT SIDE -->

                <div>

                    <div class="border border-gray-400 rounded-lg p-3">

                        <div class="mb-3">

                            <img id="editPosterPreview" src="<?php echo e(asset('Images/placeholder-image.png')); ?>"
                                class="w-full h-[230px] object-cover rounded border">

                        </div>

                        <p class="text-xs text-gray-500 mb-3">

                            PNG, JPEG, JPG only (max 2mb)

                        </p>

                        <label
                            class="w-full border border-gray-400 rounded-lg px-4 py-2 flex justify-center cursor-pointer hover:bg-gray-50">

                            <input id="editPosterInput" type="file" name="poster" accept=".png,.jpg,.jpeg"
                                class="hidden">

                            Change Photo

                        </label>

                    </div>

                </div>

            </div>

            <!-- BUTTONS -->

            <div class="flex justify-end gap-3 mt-4">

                <button type="button" onclick="closeEditModal()" class="px-5 py-2 border rounded-lg">

                    Cancel

                </button>

                <button type="submit" class="bg-[#123f5e] text-white px-6 py-2 rounded-lg">

                    Update Event

                </button>

            </div>

        </form>

    </div>

</div>

<script>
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
        poster
    ) {

        document.getElementById('editEventForm')
            .action = '/admin/events/' + id;

        document.getElementById('editTitle')
            .value = title;

        document.getElementById('editDescription')
            .value = description;

        document.getElementById('editVenue')
            .value = venue;

        document.getElementById('editDate')
            .value = date;

        document.getElementById('editTime')
            .value = time;

        document.getElementById('editRegistrationRequired')
            .value = registrationRequired;

        document.getElementById('editFee')
            .value = fee;

        document.getElementById('editMaxParticipants')
            .value = maxParticipants ?? '';

        document.getElementById('editRegistrationDeadline')
            .value = registrationDeadline ?? '';

        if (poster) {

            document.getElementById('editPosterPreview')
                .src = poster;

        } else {

            document.getElementById('editPosterPreview')
                .src = "<?php echo e(asset('Images/placeholder-image.png')); ?>";

        }

        toggleEditRegistrationFields();

        document.getElementById('editModal')
            .classList.remove('hidden');

    }

    function closeEditModal() {

        document.getElementById('editModal')
            .classList.add('hidden');

    }

    function toggleEditRegistrationFields() {

        const fields = document
            .getElementById('editRegistrationFields');

        const value = document
            .getElementById('editRegistrationRequired')
            .value;

        if (value === '0') {

            fields.classList.add('hidden');

        } else {

            fields.classList.remove('hidden');

        }

    }

    document
        .getElementById('editRegistrationRequired')
        .addEventListener('change', toggleEditRegistrationFields);

    document
        .getElementById('editPosterInput')
        .addEventListener('change', function(event) {

            const file = event.target.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function(e) {

                    document
                        .getElementById('editPosterPreview')
                        .src = e.target.result;

                };

                reader.readAsDataURL(file);

            }

        });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/edit-modal.blade.php ENDPATH**/ ?>