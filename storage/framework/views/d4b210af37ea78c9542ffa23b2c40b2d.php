

<?php $__env->startSection('title', $forumPost->title); ?>

<?php $__env->startSection('content'); ?>

    <div class="max-w-5xl mx-auto h-[calc(100vh-120px)] flex flex-col">

        <!-- Back Button -->

        <div class="mb-5 shrink-0">

            <a href="<?php echo e(route('forums.index')); ?>"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-gray-200 shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />

                </svg>

                Back

            </a>

        </div>

        <!-- Scrollable Page -->

        <div class="flex-1 overflow-y-auto pr-2">

            <?php echo $__env->make('member.forums.partials.discussion-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="mt-8">

                <?php echo $__env->make('member.forums.partials.comments-section', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php echo $__env->make('member.forums.partials.edit-comment', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            </div>

        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/show.blade.php ENDPATH**/ ?>