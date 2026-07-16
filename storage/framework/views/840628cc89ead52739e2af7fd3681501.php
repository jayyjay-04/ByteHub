

<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>

    <div class="max-w-5xl mx-auto h-[calc(100vh-120px)] flex flex-col gap-5 overflow-y-auto overflow-x-hidden">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

            <div class="flex items-center justify-between">

                <div>

                    <h1 class="text-2xl font-bold text-gray-900">

                        Notifications

                    </h1>

                    <p class="mt-1 text-sm text-gray-500">

                        Stay updated with your latest activities.

                    </p>

                </div>

                <form action="<?php echo e(route('notifications.readAll')); ?>" method="POST">

                    <?php echo csrf_field(); ?>

                    <?php echo method_field('PATCH'); ?>

                    <button class="rounded-lg bg-[#123f5e] px-5 py-2 text-sm font-semibold text-white hover:bg-[#0f3650]">

                        Mark all as read

                    </button>

                </form>

            </div>

        </div>

        <!-- FILTERS -->

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">

            <div class="flex gap-8 text-sm font-medium">

                <a href="?type=all"
                    class="<?php echo e(request('type', 'all') == 'all' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500'); ?>">

                    All

                </a>

                <a href="?type=event"
                    class="<?php echo e(request('type') == 'event' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500'); ?>">

                    Event

                </a>

                <a href="?type=payment"
                    class="<?php echo e(request('type') == 'payment' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500'); ?>">

                    Payment

                </a>

                <a href="?type=forum"
                    class="<?php echo e(request('type') == 'forum' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500'); ?>">

                    Forum

                </a>

            </div>

        </div>

        <!-- NOTIFICATIONS -->

        <div class="space-y-4">

            <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php

                    $item = $notification->notification;

                ?>

                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">

                    <div class="flex justify-between items-start gap-4">

                        <div class="flex gap-4">

                            <?php if(!$notification->is_read): ?>
                                <div class="mt-2 w-3 h-3 rounded-full bg-blue-500"></div>
                            <?php else: ?>
                                <div class="mt-2 w-3 h-3 rounded-full bg-transparent"></div>
                            <?php endif; ?>

                            <div>

                                <h3 class="font-semibold text-gray-900">

                                    <?php echo e($item->title); ?>


                                </h3>

                                <p class="mt-2 text-sm text-gray-600">

                                    <?php echo e($item->message); ?>


                                </p>

                                <p class="mt-3 text-xs text-gray-400">

                                    <?php echo e($item->created_at->diffForHumans()); ?>


                                </p>

                                <a href="?type=announcement"
                                    class="<?php echo e(request('type') == 'announcement' ? 'text-[#123f5e] border-b-2 border-[#123f5e] pb-2' : 'text-gray-500'); ?>">

                                    Announcement

                                </a>

                            </div>

                        </div>

                        <?php if (! ($notification->is_read)): ?>
                            <form action="<?php echo e(route('notifications.read', $notification)); ?>" method="POST">

                                <?php echo csrf_field(); ?>

                                <?php echo method_field('PATCH'); ?>

                                <button class="text-xs text-[#123f5e] hover:underline">

                                    Mark as read

                                </button>

                            </form>
                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="bg-white rounded-2xl border border-dashed p-16 text-center">

                    <h3 class="text-lg font-semibold text-gray-700">

                        No Notifications

                    </h3>

                    <p class="mt-2 text-sm text-gray-500">

                        You're all caught up.

                    </p>

                </div>
            <?php endif; ?>

        </div>

        <div>

            <?php echo e($notifications->links()); ?>


        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/notifications/index.blade.php ENDPATH**/ ?>