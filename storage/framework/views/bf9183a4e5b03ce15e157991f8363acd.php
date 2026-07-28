<div class="flex-shrink-0 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">


    <div class="flex items-center gap-8 text-sm">


        <!-- ALL -->

        <a href="<?php echo e(route('admin.forums.moderation', ['tab' => 'all'])); ?>"
            class="<?php echo e($tab === 'all'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700'); ?>">

            All Reports

        </a>




        <!-- HIDDEN -->

        <a href="<?php echo e(route('admin.forums.moderation', ['tab' => 'hidden'])); ?>"
            class="<?php echo e($tab === 'hidden'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700'); ?>">

            Hidden

        </a>




        <!-- DELETED -->

        <a href="<?php echo e(route('admin.forums.moderation', ['tab' => 'deleted'])); ?>"
            class="<?php echo e($tab === 'deleted'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700'); ?>">

            Deleted

        </a>




        <!-- SUSPENDED USERS -->

        <a href="<?php echo e(route('admin.forums.moderation', ['tab' => 'suspended'])); ?>"
            class="<?php echo e($tab === 'suspended'
                ? 'text-[#123f5e] font-semibold border-b-2 border-[#123f5e] pb-2'
                : 'text-gray-500 hover:text-gray-700'); ?>">

            Suspended Users

        </a>


    </div>


</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/forums/partials/moderation-tabs.blade.php ENDPATH**/ ?>