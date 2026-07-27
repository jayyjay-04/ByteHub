<div id="tab-personal" class="tab-content bg-white rounded-xl border border-gray-200 p-6">

    <h2 class="text-2xl font-semibold text-gray-900 mb-6">

        Personal Information

    </h2>

    <form id="personalForm" method="POST" action="<?php echo e(route('member.account-settings.personal')); ?>">

        <?php echo csrf_field(); ?>

        <?php echo method_field('PATCH'); ?>

        <div class="grid grid-cols-2 gap-x-12 gap-y-10">

            <!-- Full Name -->

            <div>

                <label class="block text-xs text-gray-500 mb-3">

                    Full Name

                </label>

                <input type="text" name="full_name" value="<?php echo e($profile->fullName()); ?>"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- School Email -->

            <div>

                <label class="block text-xs text-gray-500 mb-3">

                    School Email

                </label>

                <div class="relative">

                    <input type="text" value="<?php echo e($user->email); ?>" disabled
                        class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 pr-10 text-sm text-gray-500">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400" fill="currentColor"
                        viewBox="0 0 24 24">

                        <path d="M17 9V7a5 5 0 10-10 0v2H5v11h14V9h-2zm-8 0V7a3 3 0 016 0v2H9z" />

                    </svg>

                </div>

            </div>

            <!-- Username -->

            <div>

                <label class="block text-xs text-gray-500 mb-3">

                    Username

                </label>

                <input type="text" name="username" value="<?php echo e($user->username); ?>"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- Course & Year -->

            <div>

                <label class="block text-xs text-gray-500 mb-3">

                    Course & Year

                </label>

                <div class="relative">

                    <input type="text" disabled value="<?php echo e($profile->course); ?> - <?php echo e($profile->year_level); ?>"
                        class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 pr-10 text-sm text-gray-500">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400" fill="currentColor"
                        viewBox="0 0 24 24">

                        <path d="M17 9V7a5 5 0 10-10 0v2H5v11h14V9h-2zm-8 0V7a3 3 0 016 0v2H9z" />

                    </svg>

                </div>

            </div>

            <!-- Contact Number -->

            <div>

                <label class="block text-xs text-gray-500 mb-3">

                    Contact Number

                </label>

                <input type="text" name="mobile_number" value="<?php echo e($profile->mobile_number); ?>"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- Date of Birth -->

            <div>

                <label class="block text-xs text-gray-500 mb-3">

                    Date of Birth

                </label>

                <input type="date" name="date_of_birth" value="<?php echo e($profile->date_of_birth); ?>"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- Address -->

            <div>

                <label class="block text-xs text-gray-500 mb-3">

                    Address

                </label>

                <input type="text" name="address" value="<?php echo e($profile->address); ?>"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- Gender -->

            <div>

                <label class="block text-xs text-gray-500 mb-3">

                    Gender

                </label>

                <select name="gender"
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

                    <option value="" disabled <?php echo e(empty($profile->gender) ? 'selected' : ''); ?>>

                        Select Gender

                    </option>

                    <option value="Male" <?php echo e($profile->gender == 'Male' ? 'selected' : ''); ?>>

                        Male

                    </option>

                    <option value="Female" <?php echo e($profile->gender == 'Female' ? 'selected' : ''); ?>>

                        Female

                    </option>

                </select>

            </div>

        </div>

        <div class="flex justify-end gap-3 mt-10">

            <button type="button"
                class="cancelBtn border border-gray-300 rounded-lg px-6 py-2 text-sm hover:bg-gray-50">

                Cancel

            </button>

            <button type="button" onclick="openSaveModal('personalForm')"
                class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm hover:bg-[#0f3550]">

                Change

            </button>

        </div>

    </form>

    <?php echo $__env->make('member.profile-settings.partials.components.security-notice', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile-settings/partials/tabs/personal-information.blade.php ENDPATH**/ ?>