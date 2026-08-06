

<?php $__env->startSection('title', 'Account Settings'); ?>

<?php $__env->startSection('content'); ?>

    <div class="max-w-7xl mx-auto h-[calc(100vh-120px)] flex flex-col">

        <!-- PAGE TITLE -->

        <div class="mb-6 shrink-0">

            <h1 class="text-4xl font-bold text-gray-900">

                Account Settings

            </h1>

            <div class="flex items-center gap-2 mt-2 text-sm text-gray-500">

                <span>Home</span>

                <span>&gt;</span>

                <span class="text-[#123f5e]">

                    Account Settings

                </span>

            </div>

        </div>

        <!-- CONTENT -->

        <div class="flex-1 flex gap-6 overflow-hidden">

            <!-- LEFT NAVIGATION -->

            <aside class="w-72 shrink-0">

                <?php echo $__env->make('member.profile-settings.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            </aside>

            <!-- RIGHT CONTENT -->

            <main class="flex-1 min-w-0 overflow-y-auto pr-2">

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