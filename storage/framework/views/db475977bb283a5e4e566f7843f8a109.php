<div class="overflow-x-auto">

    <table class="w-full text-sm border border-gray-200">

        <thead class="bg-gray-100">

            <tr>

                <th class="px-4 py-3 text-left">Name</th>

                <th class="px-4 py-3 text-left">Student Number</th>

                <th class="px-4 py-3 text-left">Role</th>

                <th class="px-4 py-3 text-left">Archived At</th>

                <th class="px-4 py-3 text-center">Actions</th>

            </tr>

        </thead>

        <tbody>

            <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t">

                    <td class="px-4 py-3">

                        <?php echo e($member->first_name); ?>

                        <?php echo e($member->last_name); ?>


                    </td>

                    <td class="px-4 py-3">

                        <?php echo e($member->student_number); ?>


                    </td>

                    <td class="px-4 py-3">

                        <?php echo e(ucfirst($member->user->role)); ?>


                    </td>

                    <td class="px-4 py-3">

                        <?php echo e($member->deleted_at->format('F d, Y h:i A')); ?>


                    </td>

                    <td class="px-4 py-3">

                        <div class="flex justify-center gap-2">

                            <form action="<?php echo e(route('admin.members.restore', $member->id)); ?>" method="POST">

                                <?php echo csrf_field(); ?>

                                <?php echo method_field('PATCH'); ?>

                                <button class="px-3 py-1 bg-blue-600 text-white rounded text-xs">

                                    Restore

                                </button>

                            </form>

                            <form action="<?php echo e(route('admin.members.forceDelete', $member->id)); ?>" method="POST"
                                onsubmit="return confirm('This will permanently delete this member. Continue?')">

                                <?php echo csrf_field(); ?>

                                <?php echo method_field('DELETE'); ?>

                                <button class="px-3 py-1 bg-red-600 text-white rounded text-xs">

                                    Permanently Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <tr>

                    <td colspan="5" class="text-center py-8 text-gray-500">

                        No archived members found.

                    </td>

                </tr>
            <?php endif; ?>

        </tbody>

    </table>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/partials/archived-members-table.blade.php ENDPATH**/ ?>