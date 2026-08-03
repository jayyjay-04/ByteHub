

<?php $__env->startSection('title', 'Forums'); ?>

<?php $__env->startSection('content'); ?>

    <div class="max-w-6xl mx-auto h-[calc(100vh-120px)] overflow-y-auto overflow-x-hidden px-2 py-2">

        <!-- SEARCH BAR + CREATE POST -->

        <div class="flex items-center gap-3 mb-5">

            <!-- Search -->

            <form method="GET" action="<?php echo e(route('forums.index')); ?>" class="flex-1">

                <div class="flex items-center bg-white border border-[#cfd9e5] rounded-xl shadow-md overflow-hidden h-10">

                    <div class="px-4 text-[#123f5e]">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0a7 7 0 0114 0z" />

                        </svg>

                    </div>

                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Find a topic"
                        class="flex-1 h-full text-sm border-0 focus:ring-0 focus:outline-none placeholder:text-gray-400">

                </div>

            </form>

            <!-- Create Post -->

            <button id="createPostBtn"
                class="shrink-0 h-10 px-6 bg-[#123f5e] hover:bg-[#0f3650] text-white rounded-xl shadow-md flex items-center gap-2 text-sm font-medium transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />

                </svg>

                <span>Create a post</span>

            </button>

        </div>

        <!-- FORUM FEED -->

        <div class="space-y-4">

            <?php echo $__env->make('member.forums.partials.forum-feed', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </div>

    </div>

    <?php echo $__env->make('member.forums.partials.create-post', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('member.forums.partials.report-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php $__env->startPush('scripts'); ?>
        <?php echo $__env->make('member.forums.scripts.forum-js', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/index.blade.php ENDPATH**/ ?>