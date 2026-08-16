

<?php $__env->startSection('title', 'Account Settings'); ?>

<?php $__env->startSection('content'); ?>

    <div class="mx-auto flex h-auto min-h-[calc(100vh-120px)] max-w-7xl flex-col">

        <!-- PAGE TITLE -->
        <div class="mb-4 shrink-0 sm:mb-6">

            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl lg:text-4xl">
                Account Settings
            </h1>

            <div class="mt-2 flex items-center gap-2 text-xs text-gray-500 sm:text-sm">

                <span>Home</span>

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

                <?php echo $__env->make('member.profile-settings.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            </aside>


            <!-- RIGHT CONTENT -->
            <main class="min-w-0 flex-1 lg:overflow-y-auto lg:pr-2">

                <?php echo $__env->make('member.profile-settings.partials.tabs.personal-information', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php echo $__env->make('member.profile-settings.partials.tabs.emergency-contact', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php echo $__env->make('member.profile-settings.partials.tabs.password-security', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php echo $__env->make('member.profile-settings.partials.tabs.about-bytehub', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            </main>

        </div>

    </div>


    <?php echo $__env->make('member.profile-settings.partials.components.save-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('member.profile-settings.partials.scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile-settings/account-settings.blade.php ENDPATH**/ ?>