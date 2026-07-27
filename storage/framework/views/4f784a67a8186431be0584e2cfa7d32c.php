<div class="bg-white rounded-2xl border border-gray-200 shadow-sm">

    <div class="px-6 py-5 border-b border-gray-200">

        <h2 class="text-xl font-bold text-gray-900">

            Emergency Contact

        </h2>

        <p class="text-sm text-gray-500 mt-1">

            Contact information in case of an emergency.

        </p>

    </div>

    <div class="p-6">

        <div class="grid grid-cols-2 gap-6">

            <div>

                <p class="text-xs text-gray-500">

                    Contact Name

                </p>

                <p class="mt-1 font-semibold">

                    <?php echo e($emergency?->guardian_name ?: 'Edit in Profile Settings'); ?>


                </p>

            </div>

            <div>

                <p class="text-xs text-gray-500">

                    Relationship

                </p>

                <p class="mt-1 font-semibold">

                    <?php echo e($emergency?->relationship ?: 'Edit in Profile Settings'); ?>


                </p>

            </div>

            <div>

                <p class="text-xs text-gray-500">

                    Contact Number

                </p>

                <p class="mt-1 font-semibold">

                    <?php echo e($emergency?->contact_number ?: 'Edit in Profile Settings'); ?>


                </p>

            </div>

            <div>

                <p class="text-xs text-gray-500">

                    Address

                </p>

                <p class="mt-1 font-semibold">

                    <?php if($emergency): ?>
                        <?php echo e($emergency->street_address); ?>,
                        <?php echo e($emergency->barangay); ?>,
                        <?php echo e($emergency->city); ?>,
                        <?php echo e($emergency->province); ?>

                    <?php else: ?>
                        Edit in Profile Settings
                    <?php endif; ?>

                </p>

            </div>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile/partials/emergency-contact.blade.php ENDPATH**/ ?>