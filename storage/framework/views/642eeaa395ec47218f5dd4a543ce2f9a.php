<div id="preRegisterModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-lg w-full max-w-md">

        <!-- Header -->

        <div class="px-6 py-5 border-b">

            <h2 class="text-xl font-semibold">

                Event Pre-Registration

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                Please confirm your membership information before registering.

            </p>

        </div>

        <form id="preRegisterForm" method="POST">

            <?php echo csrf_field(); ?>

            <div class="p-6 space-y-5">

                <div>

                    <label class="block text-sm font-medium text-gray-600 mb-2">

                        Membership ID

                    </label>

                    <input type="text" value="<?php echo e($memberProfile->membership_id); ?>" readonly
                        class="w-full border rounded-lg px-4 py-3 bg-gray-100">

                    <input type="hidden" name="membership_id" value="<?php echo e($memberProfile->membership_id); ?>">

                </div>

                <div>

                    <label class="block text-sm font-medium text-gray-600 mb-2">

                        Member Name

                    </label>

                    <input type="text" value="<?php echo e($memberProfile->fullName()); ?>" readonly
                        class="w-full border rounded-lg px-4 py-3 bg-gray-100">

                </div>

                <div>

                    <label class="block text-sm font-medium text-gray-600 mb-2">

                        Event

                    </label>

                    <input id="confirmEventTitle" type="text" readonly
                        class="w-full border rounded-lg px-4 py-3 bg-gray-100">

                </div>

            </div>

            <div class="border-t px-6 py-4 flex justify-end gap-3">

                <button type="button" id="cancelPreRegister" class="border rounded-lg px-5 py-2">

                    Cancel

                </button>

                <button type="submit" class="bg-[#123f5e] text-white rounded-lg px-6 py-2">

                    Confirm Registration

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/events/partials/pre-register-modal.blade.php ENDPATH**/ ?>