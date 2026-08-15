<?php if($posts->count()): ?>

    <div class="space-y-4">

        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('member.forums.partials.post-card', [
                'post' => $post,
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>


    <!-- PAGINATION -->

    <div class="mt-6 overflow-x-auto">

        <?php echo e($posts->links()); ?>


    </div>
<?php else: ?>
    <?php echo $__env->make('member.forums.partials.empty-state', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php endif; ?>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/forum-feed.blade.php ENDPATH**/ ?>