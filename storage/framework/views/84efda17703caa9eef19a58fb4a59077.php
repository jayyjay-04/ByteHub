<div id="createModal" class="hidden fixed inset-0 bg-black/30 flex items-center justify-center z-50">

    <div class="bg-white w-[820px] max-h-[85vh] overflow-y-auto rounded-xl shadow-xl p-5">

        <!-- HEADER -->

        <div class="mb-4">

            <h2 class="text-2xl font-bold text-gray-800">

                Create Event Details

            </h2>

            <p class="text-sm text-gray-500">

                Create and configure a new organizational event.

            </p>

        </div>

        <form method="POST" action="<?php echo e(route('admin.events.store')); ?>" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <div class="grid grid-cols-2 gap-4">

                <!-- LEFT SIDE -->

                <div>

                    <!-- EVENT TITLE -->

                    <div class="mb-3">

                        <label class="block text-sm font-medium mb-1">

                            Event Title <span class="text-red-500">*</span>

                        </label>

                        <input type="text" name="title" required
                            class="w-full border border-gray-400 rounded px-3 py-2">

                    </div>

                    <!-- DESCRIPTION -->

                    <div class="mb-3">

                        <label class="block text-sm font-medium mb-1">

                            Description <span class="text-red-500">*</span>

                        </label>

                        <textarea name="description" rows="3" required class="w-full border border-gray-400 rounded px-3 py-2"></textarea>

                    </div>

                    <!-- VENUE -->

                    <div class="mb-3">

                        <label class="block text-sm font-medium mb-1">

                            Venue <span class="text-red-500">*</span>

                        </label>

                        <input type="text" name="venue" required
                            class="w-full border border-gray-400 rounded px-3 py-2">

                    </div>

                    <!-- DATE + TIME -->

                    <div class="grid grid-cols-2 gap-3 mb-3">

                        <div>

                            <label class="block text-sm font-medium mb-1">

                                Date <span class="text-red-500">*</span>

                            </label>

                            <input type="date" name="event_date" value="<?php echo e(old('event_date')); ?>" required
                                class="w-full border border-gray-400 rounded px-3 py-2">

                            <?php $__errorArgs = ['event_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600">

                                    <?php echo e($message); ?>


                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-1">

                                Time <span class="text-red-500">*</span>

                            </label>

                            <input type="time" name="event_time" required
                                class="w-full border border-gray-400 rounded px-3 py-2">

                        </div>

                    </div>

                    <!-- PRE REGISTERED + FEE -->

                    <div class="grid grid-cols-2 gap-3 mb-3">

                        <div>

                            <label class="block text-sm font-medium mb-1">

                                Pre-Registered <span class="text-red-500">*</span>

                            </label>

                            <select id="registrationRequired" name="registration_required"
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

                            <input type="number" name="event_fee" min="0" step="0.01" placeholder="Optional"
                                class="w-full border border-gray-400 rounded px-3 py-2">

                        </div>

                    </div>

                    <!-- CONDITIONAL REGISTRATION FIELDS -->

                    <div id="registrationFields">

                        <div class="mb-3">

                            <label class="block text-sm font-medium mb-1">

                                Maximum Participants <span class="text-red-500">*</span>

                            </label>

                            <input id="maxParticipants" type="number" name="max_participants" min="1"
                                class="w-full border border-gray-400 rounded px-3 py-2">

                        </div>

                        <div class="mb-3">

                            <label class="block text-sm font-medium mb-1">

                                Registration Deadline <span class="text-red-500">*</span>

                            </label>

                            <input id="registrationDeadline" type="date" name="registration_deadline"
                                class="w-full border border-gray-400 rounded px-3 py-2">

                        </div>

                    </div>

                </div>

                <!-- RIGHT SIDE -->

                <div>

                    <div class="border border-gray-400 rounded-lg p-3">

                        <!-- IMAGE PREVIEW -->

                        <div class="mb-3">

                            <img id="posterPreview" src="<?php echo e(asset('Images/placeholder-image.png')); ?>"
                                class="w-full h-[230px] object-cover rounded border">

                        </div>

                        <p class="text-xs text-gray-500 mb-3">

                            PNG, JPEG, JPG only (max 2mb)

                        </p>

                        <!-- FILE INPUT -->

                        <label
                            class="w-full border border-gray-400 rounded-lg px-4 py-2 flex justify-center cursor-pointer hover:bg-gray-50">

                            <input id="posterInput" type="file" name="poster" accept=".png,.jpg,.jpeg"
                                class="hidden">

                            Change Photo

                        </label>

                    </div>

                </div>

            </div>

            <!-- BUTTONS -->

            <div class="flex justify-end gap-3 mt-4">

                <button type="button" onclick="closeCreateModal()" class="px-5 py-2 border rounded-lg">

                    Cancel

                </button>

                <button type="submit" class="bg-[#123f5e] text-white px-6 py-2 rounded-lg">

                    Save Event

                </button>

            </div>

        </form>

    </div>

</div>

<script>
    function openCreateModal() {

        document
            .getElementById('createModal')
            .classList.remove('hidden');

    }

    function closeCreateModal() {

        document
            .getElementById('createModal')
            .classList.add('hidden');

    }

    /*
    |--------------------------------------------------------------------------
    | Poster Preview
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('posterInput')
        .addEventListener('change', function(event) {

            const file = event.target.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function(e) {

                    document
                        .getElementById('posterPreview')
                        .src = e.target.result;

                };

                reader.readAsDataURL(file);

            }

        });

    /*
    |--------------------------------------------------------------------------
    | Toggle Registration Fields
    |--------------------------------------------------------------------------
    */

    const registrationRequired = document.getElementById('registrationRequired');

    const registrationFields = document.getElementById('registrationFields');

    const maxParticipants = document.getElementById('maxParticipants');

    const registrationDeadline = document.getElementById('registrationDeadline');

    function toggleRegistrationFields() {

        if (registrationRequired.value === '0') {

            registrationFields.classList.add('hidden');

            maxParticipants.value = '';

            registrationDeadline.value = '';

            maxParticipants.removeAttribute('required');

            registrationDeadline.removeAttribute('required');

            maxParticipants.disabled = true;

            registrationDeadline.disabled = true;

        } else {

            registrationFields.classList.remove('hidden');

            maxParticipants.disabled = false;

            registrationDeadline.disabled = false;

            maxParticipants.setAttribute('required', 'required');

            registrationDeadline.setAttribute('required', 'required');

        }

    }

    registrationRequired.addEventListener('change', toggleRegistrationFields);

    toggleRegistrationFields();
</script>

<?php if($errors->any()): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            openCreateModal();

        });
    </script>
<?php endif; ?>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/create-modal.blade.php ENDPATH**/ ?>