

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
    In case of Emergency
</h2>

<form method="POST" action="<?php echo e(url('/register/step-2')); ?>">
    <?php echo csrf_field(); ?>

    <div class="max-w-[700px] mx-auto">

        <!-- FIRST ROW -->

        <div class="grid grid-cols-2 gap-8">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Parent/Guardian Name
                </label>

                <input type="text" name="guardian_name"
                    value="<?php echo e(old('guardian_name', session('registration.emergency.guardian_name'))); ?>"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Relationship Parent/Guardian
                </label>

                <input type="text" name="relationship"
                    value="<?php echo e(old('relationship', session('registration.emergency.relationship'))); ?>"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" required>

            </div>

        </div>

        <!-- SECOND ROW -->

        <div class="grid grid-cols-2 gap-8 mt-10">

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Parent/Guardian Contact Number
                </label>

                <input type="text" name="contact_number"
                    value="<?php echo e(old('contact_number', session('registration.emergency.contact_number'))); ?>" maxlength="11"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" required>

            </div>

            <div>

                <label class="block text-sm text-gray-700 mb-2">
                    Parent/Guardian Full Address
                </label>

                <input type="text" name="address"
                    value="<?php echo e(old('address', session('registration.emergency.address'))); ?>"
                    class="w-full border border-gray-400 rounded px-3 py-2 text-sm" required>

            </div>

        </div>

        <!-- BUTTONS -->

        <div class="flex justify-center items-center gap-6 mt-24">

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
    document.querySelector('[name="contact_number"]').addEventListener('input', function() {

        this.value = this.value.replace(/\D/g, '');

        if (this.value.length > 11) {
            this.value = this.value.slice(0, 11);
        }

    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.registration', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/auth/register/step2.blade.php ENDPATH**/ ?>