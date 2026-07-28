<div class="bg-white rounded-2xl border border-gray-200 shadow-sm">

    <div class="px-6 py-5 border-b border-gray-200">

        <h2 class="text-xl font-bold text-gray-900">

            Membership Overview

        </h2>

        <p class="text-sm text-gray-500 mt-1">

            Your current membership information.

        </p>

    </div>

    <div class="p-6 space-y-5">

        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

            <p class="text-xs text-gray-500">

                Membership ID

            </p>

            <p class="mt-1 text-lg font-bold text-[#123f5e]">

                <?php echo e($profile->membership_id ?? 'Pending Approval'); ?>


            </p>

        </div>

        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

            <p class="text-xs text-gray-500">

                Membership Status

            </p>

            <div class="mt-2">

                <?php if($user->status == 'active'): ?>
                    <span
                        class="inline-flex items-center rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-semibold">

                        Active Member

                    </span>
                <?php elseif($user->status == 'pending'): ?>
                    <span
                        class="inline-flex items-center rounded-full bg-yellow-100 text-yellow-700 px-3 py-1 text-xs font-semibold">

                        Pending Approval

                    </span>
                <?php elseif($user->status == 'suspended'): ?>
                    <span
                        class="inline-flex items-center rounded-full bg-red-100 text-red-700 px-3 py-1 text-xs font-semibold">

                        Suspended

                    </span>
                <?php elseif($user->status == 'expired'): ?>
                    <span
                        class="inline-flex items-center rounded-full bg-gray-100 text-gray-700 px-3 py-1 text-xs font-semibold">

                        Expired

                    </span>
                <?php else: ?>
                    <span
                        class="inline-flex items-center rounded-full bg-gray-100 text-gray-700 px-3 py-1 text-xs font-semibold">

                        <?php echo e(ucfirst($user->status)); ?>


                    </span>
                <?php endif; ?>

            </div>

        </div>

        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

            <p class="text-xs text-gray-500">

                Role

            </p>

            <p class="mt-1 text-lg font-bold text-[#123f5e]">

                <?php echo e(ucfirst($user->role)); ?>


            </p>

        </div>

        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

            <p class="text-xs text-gray-500">

                Member Since

            </p>

            <p class="mt-1 font-semibold text-gray-900">

                <?php echo e($user->created_at->format('F d, Y')); ?>


            </p>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile/partials/membership-overview.blade.php ENDPATH**/ ?>