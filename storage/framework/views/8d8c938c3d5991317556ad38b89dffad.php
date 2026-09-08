

<?php $__env->startSection('title', 'Account Settings'); ?>

<?php $__env->startSection('content'); ?>

    <div class="mx-auto flex h-auto min-h-[calc(100vh-120px)] max-w-7xl flex-col">

        <!-- PAGE TITLE -->
        <div class="mb-4 shrink-0 sm:mb-6">

            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl lg:text-4xl">
                Account Settings
            </h1>

            <div class="mt-2 flex items-center gap-2 text-xs text-gray-500 sm:text-sm">

                <a href="<?php echo e(route('admin.members.index')); ?>" class="transition hover:text-[#123f5e] hover:underline">

                    Home

                </a>

                <span>&gt;</span>

                <span class="text-[#123f5e]">
                    Account Settings
                </span>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="flex min-h-0 flex-1 flex-col gap-4 sm:gap-6 lg:flex-row">

            <!-- LEFT NAVIGATION -->
            <aside class="w-full shrink-0 lg:w-72">

                <div class="rounded-xl border border-gray-200 bg-white p-3">

                    <!-- PERSONAL INFORMATION TAB -->
                    <button type="button" data-admin-tab="personal"
                        class="admin-settings-tab flex w-full items-center gap-3 rounded-lg bg-[#123f5e] px-4 py-3 text-left text-sm font-medium text-white transition">

                        <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">

                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />

                        </svg>

                        Personal Information

                    </button>


                    <!-- PASSWORD & SECURITY TAB -->
                    <button type="button" data-admin-tab="password"
                        class="admin-settings-tab mt-1 flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left ">

                        <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">

                            <path
                                d="M12 1a5 5 0 00-5 5v3H6a2 2 0 00-2 2v10h16V11a2 2 0 00-2-2h-1V6a5 5 0 00-5-5zm-3 8V6a3 3 0 016 0v3H9zm3 4a2 2 0 110 4 2 2 0 010-4z" />

                        </svg>

                        Password & Security

                    </button>

                </div>

            </aside>

            <!-- RIGHT CONTENT -->
            <main class="min-w-0 flex-1 lg:overflow-y-auto lg:pr-2">

                <!-- PERSONAL INFORMATION -->
                <div id="admin-tab-personal" class="admin-settings-content rounded-xl border border-gray-200 bg-white p-6">

                    <h2 class="mb-6 text-2xl font-semibold text-gray-900">
                        Personal Information
                    </h2>

                    <form method="POST" action="<?php echo e(route('admin.account-settings.personal')); ?>">

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>

                        <div class="grid grid-cols-1 gap-x-12 gap-y-8 md:grid-cols-2">

                            <!-- FULL NAME -->
                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    Full Name
                                </label>

                                <input type="text" name="full_name" value="<?php echo e($profile->fullName()); ?>" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                            </div>

                            <!-- SCHOOL EMAIL -->
                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    Email
                                </label>

                                <div class="relative">

                                    <input type="text" value="<?php echo e($user->email); ?>" disabled
                                        class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 pr-10 text-sm text-gray-500">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                                        fill="currentColor" viewBox="0 0 24 24">

                                        <path d="M17 9V7a5 5 0 10-10 0v2H5v11h14V9h-2zm-8 0V7a3 3 0 016 0v2H9z" />

                                    </svg>

                                </div>

                                <p class="mt-2 text-xs text-gray-400">
                                    Email address cannot be changed.
                                </p>

                            </div>

                            <!-- USERNAME -->
                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    Username
                                </label>

                                <input type="text" name="username" value="<?php echo e($user->username); ?>" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                            </div>

                            <!-- MOBILE NUMBER -->
                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    Contact Number
                                </label>

                                <input type="text" name="mobile_number" value="<?php echo e($profile->mobile_number); ?>"
                                    placeholder="09XXXXXXXXX"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                            </div>

                            <!-- FACEBOOK -->
                            <div class="md:col-span-2">

                                <label class="mb-3 block text-xs text-gray-500">
                                    Facebook Link
                                </label>

                                <input type="url" name="facebook_link" value="<?php echo e($profile->facebook_link); ?>"
                                    placeholder="https://www.facebook.com/..."
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                            </div>

                        </div>

                        <div class="mt-10 flex justify-end">

                            <button type="submit"
                                class="rounded-lg bg-[#123f5e] px-6 py-2 text-sm text-white hover:bg-[#0f3550]">

                                Save Changes

                            </button>

                        </div>

                    </form>

                </div>

                <!-- PASSWORD -->
                <div id="admin-tab-password"
                    class="admin-settings-content hidden rounded-xl border border-gray-200 bg-white p-6">

                    <h2 class="mb-2 text-2xl font-semibold text-gray-900">
                        Password & Security
                    </h2>

                    <p class="mb-6 text-sm text-gray-500">
                        Update your administrator account password.
                    </p>

                    <form method="POST" action="<?php echo e(route('admin.account-settings.password')); ?>">

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            <!-- CURRENT PASSWORD -->
                            <div class="md:col-span-2">

                                <label class="mb-3 block text-xs text-gray-500">
                                    Current Password
                                </label>

                                <input type="password" name="current_password" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                                <?php $__errorArgs = ['current_password'];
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

                            <!-- NEW PASSWORD -->
                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    New Password
                                </label>

                                <input type="password" name="new_password" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                            </div>

                            <!-- CONFIRM PASSWORD -->
                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    Confirm New Password
                                </label>

                                <input type="password" name="new_password_confirmation" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                            </div>

                        </div>

                        <div class="mt-8 flex justify-end">

                            <button type="submit"
                                class="rounded-lg bg-[#123f5e] px-6 py-2 text-sm text-white hover:bg-[#0f3550]">

                                Update Password

                            </button>

                        </div>

                    </form>

                </div>

            </main>

        </div>

    </div>

<?php $__env->stopSection(); ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const tabs = document.querySelectorAll('.admin-settings-tab');

        const contents = document.querySelectorAll('.admin-settings-content');


        function showAdminTab(tabName) {

            /*
            |--------------------------------------------------------------------------
            | Hide All Content
            |--------------------------------------------------------------------------
            */

            contents.forEach(function(content) {

                content.classList.add('hidden');

            });


            /*
            |--------------------------------------------------------------------------
            | Show Selected Content
            |--------------------------------------------------------------------------
            */

            const selectedContent =
                document.getElementById(
                    'admin-tab-' + tabName
                );

            if (selectedContent) {

                selectedContent.classList.remove('hidden');

            }


            /*
            |--------------------------------------------------------------------------
            | Reset All Tab Buttons
            |--------------------------------------------------------------------------
            */

            tabs.forEach(function(tab) {

                tab.classList.remove(
                    'bg-[#123f5e]',
                    'text-white',
                    'font-medium'
                );

                tab.classList.add(
                    'text-gray-600'
                );

            });


            /*
            |--------------------------------------------------------------------------
            | Activate Selected Tab
            |--------------------------------------------------------------------------
            */

            const selectedTab =
                document.querySelector(
                    '[data-admin-tab="' + tabName + '"]'
                );

            if (selectedTab) {

                selectedTab.classList.remove(
                    'text-gray-600'
                );

                selectedTab.classList.add(
                    'bg-[#123f5e]',
                    'text-white',
                    'font-medium'
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Tab Click Events
        |--------------------------------------------------------------------------
        */

        tabs.forEach(function(tab) {

            tab.addEventListener('click', function() {

                const tabName =
                    this.dataset.adminTab;

                showAdminTab(tabName);

            });

        });


        /*
        |--------------------------------------------------------------------------
        | Default Tab
        |--------------------------------------------------------------------------
        */

        showAdminTab('personal');

    });
</script>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/profile-settings/account-settings.blade.php ENDPATH**/ ?>