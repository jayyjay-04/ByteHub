

<?php $__env->startSection('progress'); ?>
    <?php if (isset($component)) { $__componentOriginalc1838dab69175fa625a76ca35492c358 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1838dab69175fa625a76ca35492c358 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.progress-bar','data' => ['step' => 2]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('progress-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['step' => 2]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc1838dab69175fa625a76ca35492c358)): ?>
<?php $attributes = $__attributesOriginalc1838dab69175fa625a76ca35492c358; ?>
<?php unset($__attributesOriginalc1838dab69175fa625a76ca35492c358); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc1838dab69175fa625a76ca35492c358)): ?>
<?php $component = $__componentOriginalc1838dab69175fa625a76ca35492c358; ?>
<?php unset($__componentOriginalc1838dab69175fa625a76ca35492c358); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php $__env->startSection('page-title', 'Register new account'); ?>

<?php $__env->startSection('page-subtitle'); ?>
    Join ByteHub and start connecting, creating, and collaborating in one place.
<?php $__env->stopSection(); ?>

<h2 class="text-2xl font-bold text-gray-800 mb-12">
    In Case of Emergency
</h2>

<form method="POST" action="<?php echo e(url('/register/step-2')); ?>">
    <?php echo csrf_field(); ?>

    <div class="max-w-[700px] mx-auto">

        <!-- ROW 1 -->

        <div class="grid grid-cols-2 gap-8">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Parent/Guardian Name <span class="text-red-500">*</span>
                </label>

                <input type="text" name="guardian_name" maxlength="50"
                    value="<?php echo e(old('guardian_name', session('registration.emergency.guardian_name'))); ?>"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Relationship <span class="text-red-500">*</span>
                </label>

                <input type="text" name="relationship" maxlength="50"
                    value="<?php echo e(old('relationship', session('registration.emergency.relationship'))); ?>"
                    placeholder="e.g., Guardian" class="w-full border border-gray-400 rounded px-3 py-2 text-sm"
                    required>

            </div>

        </div>

        <!-- ROW 2 -->

        <div class="grid grid-cols-2 gap-8 mt-8">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Parent/Guardian Contact Number <span class="text-red-500">*</span>
                </label>

                <input type="text" name="contact_number" maxlength="11" minlength="11" inputmode="numeric"
                    pattern="09[0-9]{9}" title="Enter a valid 11-digit Philippine mobile number starting with 09"
                    value="<?php echo e(old('contact_number', session('registration.emergency.contact_number'))); ?>"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Province <span class="text-red-500">*</span>
                </label>

                <input type="text" name="province" maxlength="255"
                    value="<?php echo e(old('province', session('registration.emergency.province'))); ?>"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" placeholder="e.g., Bulacan"
                    required>

            </div>

        </div>

        <!-- ROW 3 -->

        <div class="grid grid-cols-2 gap-8 mt-8">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    City / Municipality <span class="text-red-500">*</span>
                </label>

                <input type="text" name="city" maxlength="255"
                    value="<?php echo e(old('city', session('registration.emergency.city'))); ?>"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" placeholder="e.g., Bulakan"
                    required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Barangay <span class="text-red-500">*</span>
                </label>

                <input type="text" name="barangay" maxlength="255"
                    value="<?php echo e(old('barangay', session('registration.emergency.barangay'))); ?>"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" placeholder="e.g., Matungao"
                    required>

            </div>

        </div>

        <!-- ROW 4 -->

        <div class="mt-8">

            <label class="block text-sm text-gray-700 mb-2">
                House No. / Street / Purok <span class="text-red-500">*</span>
            </label>

            <input type="text" name="street_address" maxlength="255"
                value="<?php echo e(old('street_address', session('registration.emergency.street_address'))); ?>"
                class="w-full border border-gray-400 rounded px-3 py-2 text-sm" placeholder="e.g., Triple junction"
                required>

        </div>

        <!-- BUTTONS -->

        <div class="flex justify-center items-center gap-6 mt-16">

            <a href="<?php echo e(route('register.step1')); ?>"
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

            <a href="<?php echo e(route('login')); ?>" class="font-semibold italic text-sm">
                Sign In
            </a>

        </div>

    </div>

</form>

<script>
    const guardianName = document.querySelector('[name="guardian_name"]');
    const relationship = document.querySelector('[name="relationship"]');
    const contactNumber = document.querySelector('[name="contact_number"]');

    const province = document.querySelector('[name="province"]');
    const city = document.querySelector('[name="city"]');
    const barangay = document.querySelector('[name="barangay"]');
    const streetAddress = document.querySelector('[name="street_address"]');


    /*
    |--------------------------------------------------------------------------
    | Capitalize First Letter Of Every Word
    |--------------------------------------------------------------------------
    */

    function capitalizeWords(value) {

        return value.replace(/\b[a-zA-Z]/g, function(letter) {
            return letter.toUpperCase();
        });

    }


    /*
    |--------------------------------------------------------------------------
    | Guardian Name
    |--------------------------------------------------------------------------
    */

    guardianName.addEventListener('input', function() {

        this.value = this.value
            .replace(/[^a-zA-Z\s.'-]/g, '');

        this.value = capitalizeWords(this.value);

    });


    /*
    |--------------------------------------------------------------------------
    | Relationship
    |--------------------------------------------------------------------------
    */

    relationship.addEventListener('input', function() {

        this.value = this.value
            .replace(/[^a-zA-Z\s.'-]/g, '');

        this.value = capitalizeWords(this.value);

    });


    /*
    |--------------------------------------------------------------------------
    | Contact Number
    |--------------------------------------------------------------------------
    */

    contactNumber.addEventListener('input', function() {

        this.value = this.value.replace(/\D/g, '');

        if (this.value.length > 11) {

            this.value = this.value.slice(0, 11);

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Province
    |--------------------------------------------------------------------------
    */

    province.addEventListener('input', function() {

        this.value = this.value
            .replace(/[^a-zA-Z\s.'-]/g, '');

        this.value = capitalizeWords(this.value);

    });


    /*
    |--------------------------------------------------------------------------
    | City / Municipality
    |--------------------------------------------------------------------------
    */

    city.addEventListener('input', function() {

        this.value = this.value
            .replace(/[^a-zA-Z\s.'-]/g, '');

        this.value = capitalizeWords(this.value);

    });


    /*
    |--------------------------------------------------------------------------
    | Barangay
    |--------------------------------------------------------------------------
    */

    barangay.addEventListener('input', function() {

        this.value = this.value
            .replace(/[^a-zA-Z\s.'-]/g, '');

        this.value = capitalizeWords(this.value);

    });


    /*
    |--------------------------------------------------------------------------
    | House No. / Street / Purok
    |--------------------------------------------------------------------------
    */

    streetAddress.addEventListener('input', function() {

        this.value = this.value
            .replace(/[^a-zA-Z0-9\s.,'\/#-]/g, '');

        this.value = capitalizeWords(this.value);

    });


    /*
    |--------------------------------------------------------------------------
    | Capitalize Existing Values
    |--------------------------------------------------------------------------
    */

    guardianName.value =
        capitalizeWords(guardianName.value);

    relationship.value =
        capitalizeWords(relationship.value);

    province.value =
        capitalizeWords(province.value);

    city.value =
        capitalizeWords(city.value);

    barangay.value =
        capitalizeWords(barangay.value);

    streetAddress.value =
        capitalizeWords(streetAddress.value);
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const password =
            document.getElementById('password');

        const passwordConfirmation =
            document.getElementById('password_confirmation');


        const reqLength =
            document.getElementById('reqLength');

        const reqUppercase =
            document.getElementById('reqUppercase');

        const reqLowercase =
            document.getElementById('reqLowercase');

        const reqNumber =
            document.getElementById('reqNumber');

        const reqSpecial =
            document.getElementById('reqSpecial');


        const passwordMatch =
            document.getElementById('passwordMatch');


        /*
        |--------------------------------------------------------------------------
        | PASSWORD REQUIREMENTS
        |--------------------------------------------------------------------------
        */

        function updateRequirement(element, valid) {

            if (valid) {

                element.classList.remove(
                    'text-gray-500',
                    'text-red-500'
                );

                element.classList.add(
                    'text-green-600'
                );

            } else {

                element.classList.remove(
                    'text-green-600'
                );

                element.classList.add(
                    'text-gray-500'
                );

            }

        }


        function checkPasswordRequirements() {

            const value =
                password.value;


            updateRequirement(
                reqLength,
                value.length >= 8
            );


            updateRequirement(
                reqUppercase,
                /[A-Z]/.test(value)
            );


            updateRequirement(
                reqLowercase,
                /[a-z]/.test(value)
            );


            updateRequirement(
                reqNumber,
                /[0-9]/.test(value)
            );


            updateRequirement(
                reqSpecial,
                /[^A-Za-z0-9]/.test(value)
            );

        }


        password.addEventListener(
            'input',
            function() {

                checkPasswordRequirements();

                checkPasswordMatch();

            }
        );


        /*
        |--------------------------------------------------------------------------
        | PASSWORD MATCH
        |--------------------------------------------------------------------------
        */

        function checkPasswordMatch() {

            const passwordValue =
                password.value;

            const confirmationValue =
                passwordConfirmation.value;


            if (!confirmationValue) {

                passwordMatch.textContent = '';

                passwordMatch.classList.remove(
                    'text-green-600',
                    'text-red-500'
                );

                return;

            }


            if (
                passwordValue === confirmationValue
            ) {

                passwordMatch.textContent =
                    'Passwords match.';

                passwordMatch.classList.remove(
                    'text-red-500'
                );

                passwordMatch.classList.add(
                    'text-green-600'
                );

            } else {

                passwordMatch.textContent =
                    'Passwords do not match.';

                passwordMatch.classList.remove(
                    'text-green-600'
                );

                passwordMatch.classList.add(
                    'text-red-500'
                );

            }

        }


        passwordConfirmation.addEventListener(
            'input',
            checkPasswordMatch
        );


        /*
        |--------------------------------------------------------------------------
        | SHOW / HIDE PASSWORD
        |--------------------------------------------------------------------------
        */

        const togglePassword =
            document.getElementById('togglePassword');

        const passwordIcon =
            document.getElementById('passwordIcon');


        togglePassword.addEventListener(
            'click',
            function() {

                if (
                    password.type === 'password'
                ) {

                    password.type = 'text';

                    passwordIcon.src =
                        "<?php echo e(asset('Images/Auth/hide_password.png')); ?>";

                    passwordIcon.alt =
                        'Hide Password';

                } else {

                    password.type = 'password';

                    passwordIcon.src =
                        "<?php echo e(asset('Images/Auth/show_password.png')); ?>";

                    passwordIcon.alt =
                        'Show Password';

                }

            }
        );


        const toggleConfirmPassword =
            document.getElementById(
                'toggleConfirmPassword'
            );

        const confirmPasswordIcon =
            document.getElementById(
                'confirmPasswordIcon'
            );


        toggleConfirmPassword.addEventListener(
            'click',
            function() {

                if (
                    passwordConfirmation.type === 'password'
                ) {

                    passwordConfirmation.type =
                        'text';

                    confirmPasswordIcon.src =
                        "<?php echo e(asset('Images/Auth/hide_password.png')); ?>";

                    confirmPasswordIcon.alt =
                        'Hide Password';

                } else {

                    passwordConfirmation.type =
                        'password';

                    confirmPasswordIcon.src =
                        "<?php echo e(asset('Images/Auth/show_password.png')); ?>";

                    confirmPasswordIcon.alt =
                        'Show Password';

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | INITIAL STATE
        |--------------------------------------------------------------------------
        */

        checkPasswordRequirements();

    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.registration', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/auth/register/step2.blade.php ENDPATH**/ ?>