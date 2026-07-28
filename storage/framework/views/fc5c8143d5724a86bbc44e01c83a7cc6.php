

<?php $__env->startSection('title', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>

    <div class="max-w-7xl mx-auto h-[calc(100vh-120px)] flex flex-col">

        <!-- PAGE HEADER -->

        <div class="mb-6 shrink-0">

            <h1 class="text-3xl font-bold text-gray-900">

                My Profile

            </h1>

            <div class="flex items-center gap-2 mt-1 text-sm text-gray-500">

                <span>Home</span>

                <span>&gt;</span>

                <span class="text-[#123f5e] font-medium">

                    My Profile

                </span>

            </div>

        </div>

        <!-- SCROLLABLE CONTENT -->

        <div class="flex-1 overflow-y-auto pr-2">

            <div class="flex gap-4 items-start">

                <!-- LEFT -->

                <div class="flex-1 flex flex-col gap-4">

                    <?php echo $__env->make('member.profile.partials.personal-information', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php echo $__env->make('member.profile.partials.emergency-contact', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                </div>

                <!-- RIGHT -->

                <div class="w-[340px] shrink-0 flex flex-col gap-4">

                    <?php echo $__env->make('member.profile.partials.membership-overview', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php echo $__env->make('member.profile.partials.qr-code', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                </div>

            </div>

        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile/index.blade.php ENDPATH**/ ?>