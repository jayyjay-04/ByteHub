<header class="h-16 bg-white border-b flex items-center justify-between px-6">

    <a href="<?php echo e(route('forums.index')); ?>" class="flex items-center">

        <img src="<?php echo e(asset('Images/Logos/ByteHub logo_Colored.png')); ?>" alt="ByteHub Logo"
            class="h-8 transition hover:opacity-80">

    </a>

    <div class="flex items-center gap-6">

        <!-- Announcement -->

        <div class="relative">

            <button id="announcementButton" type="button" class="transition">

                <img src="<?php echo e(asset('Images/header-imgs/announcement_unselected.png')); ?>" class="w-6 h-6 object-contain">

            </button>

            <div id="announcementDropdown"
                class="hidden absolute right-0 mt-3 w-[420px] rounded-2xl bg-white border shadow-xl z-50">

                <div class="border-b px-5 py-4 flex items-center justify-between">

                    <h2 class="font-semibold text-lg">

                        Announcements

                    </h2>

                    <?php if(in_array(auth()->user()->role, ['admin', 'officer'])): ?>
                        <button id="openCreateAnnouncement" type="button"
                            class="w-8 h-8 rounded-full bg-[#123f5e] text-white text-xl flex items-center justify-center hover:bg-[#0f3650]">

                            +

                        </button>
                    <?php endif; ?>

                </div>

                <div id="announcementList" class="max-h-[450px] overflow-y-auto">

                    <?php $__empty_1 = true; $__currentLoopData = \App\Models\Announcement::orderByDesc('id')
        ->take(5)
        ->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border-b px-5 py-4 hover:bg-gray-50">

                            <h3 class="font-semibold text-gray-900">

                                <?php echo e($announcement->title); ?>


                            </h3>

                            <p class="mt-2 text-sm text-gray-500">

                                <?php echo e(Str::limit($announcement->body, 80)); ?>


                            </p>

                            <div class="mt-3 flex items-center justify-between">

                                <span class="text-xs text-gray-400">

                                    <?php echo e($announcement->created_at->diffForHumans()); ?>


                                </span>

                                <button type="button" class="readAnnouncementBtn text-[#123f5e] text-sm"
                                    data-title="<?php echo e($announcement->title); ?>" data-body="<?php echo e($announcement->body); ?>"
                                    data-author="<?php echo e($announcement->creator->memberProfile->first_name); ?> <?php echo e($announcement->creator->memberProfile->last_name); ?>"
                                    data-date="<?php echo e($announcement->created_at->format('F d, Y')); ?>"
                                    data-views="<?php echo e($announcement->views); ?>"
                                    data-image="<?php echo e($announcement->cover_photo ? asset('storage/' . $announcement->cover_photo) : ''); ?>"
                                    data-attachment="<?php echo e($announcement->attachment ? asset('storage/' . $announcement->attachment) : ''); ?>">

                                    Read More

                                </button>

                            </div>

                            <?php if(in_array(auth()->user()->role, ['admin', 'officer'])): ?>
                                <button type="button" class="editAnnouncementBtn text-[#123f5e] text-sm"
                                    data-id="<?php echo e($announcement->id); ?>" data-title="<?php echo e($announcement->title); ?>"
                                    data-body="<?php echo e($announcement->body); ?>"
                                    data-category="<?php echo e($announcement->category); ?>">

                                    Edit

                                </button>
                            <?php endif; ?>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <div class="p-6 text-center text-gray-500">

                            No announcements found.

                        </div>
                    <?php endif; ?>

                </div>

            </div>

        </div>

        <!-- Calendar -->

        <button id="calendarBtn" class="transition">

            <img id="calendarIcon" src="<?php echo e(asset('Images/header-imgs/calendar_unselected.png')); ?>"
                class="w-6 h-6 object-contain">

        </button>

        <!-- Notification -->

        <div class="relative">

            <button id="notificationButton" type="button" class="relative transition">

                <img src="<?php echo e(asset('Images/header-imgs/notification_unselected.png')); ?>"
                    class="w-6 h-6 object-contain">

                <?php

                    $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();

                ?>

                <?php if($unreadCount): ?>
                    <span
                        class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white">

                        <?php echo e($unreadCount); ?>


                    </span>
                <?php endif; ?>

            </button>

            <!-- Notification Dropdown -->

            <div id="notificationDropdown"
                class="hidden absolute right-0 mt-3 w-[380px] rounded-2xl border bg-white shadow-xl z-50">

                <div class="flex items-center justify-between border-b px-5 py-4">

                    <h2 class="font-semibold">

                        Notifications

                    </h2>

                    <form method="POST" action="<?php echo e(route('notifications.readAll')); ?>">

                        <?php echo csrf_field(); ?>

                        <?php echo method_field('PATCH'); ?>

                        <button class="text-xs text-[#123f5e] hover:underline">

                            Mark all as read

                        </button>

                    </form>

                </div>

                <div class="max-h-[420px] overflow-y-auto">

                    <?php $__currentLoopData = auth()->user()->notifications()->with('notification')->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php

                            $item = $notification->notification;

                        ?>

                        <a href="<?php echo e(route('notifications.index')); ?>" class="block border-b px-5 py-4 hover:bg-gray-50">

                            <div class="flex gap-3">

                                <?php if(!$notification->is_read): ?>
                                    <div class="mt-2 h-2 w-2 rounded-full bg-blue-500"></div>
                                <?php endif; ?>

                                <div>

                                    <h3 class="font-medium">

                                        <?php echo e($item->title); ?>


                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500">

                                        <?php echo e(Str::limit($item->message, 70)); ?>


                                    </p>

                                    <p class="mt-2 text-xs text-gray-400">

                                        <?php echo e($item->created_at->diffForHumans()); ?>


                                    </p>

                                </div>

                            </div>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

                <div class="border-t p-4 text-center">

                    <a href="<?php echo e(route('notifications.index')); ?>" class="text-sm font-semibold text-[#123f5e]">

                        View all notifications

                    </a>

                </div>

            </div>

        </div>

        <!-- Divider -->

        <div class="w-px h-6 bg-gray-300"></div>

        <!-- Profile -->

        <div class="relative">

            <button id="profileButton" onclick="toggleProfileMenu(event)"
                class="w-9 h-9 rounded-full bg-[#123f5e] text-white text-sm font-semibold flex items-center justify-center">

                <?php echo e(strtoupper(substr(auth()->user()->memberProfile->first_name ?? 'J', 0, 1))); ?>

                <?php echo e(strtoupper(substr(auth()->user()->memberProfile->last_name ?? 'L', 0, 1))); ?>


            </button>

            <!-- Dropdown -->

            <div id="profileMenu" class="hidden absolute right-0 mt-2 w-50 bg-white rounded-lg shadow-lg border z-50">

                <div class="px-4 py-3 border-b">

                    <p class="text-sm font-medium text-gray-800">

                        <?php echo e(auth()->user()->memberProfile->first_name ?? 'User'); ?>


                    </p>

                    <p class="text-xs text-gray-500">

                        <?php echo e(auth()->user()->email); ?>


                    </p>

                </div>

                <form method="POST" action="<?php echo e(route('logout')); ?>">

                    <?php echo csrf_field(); ?>

                    <button type="submit"
                        class="w-full text-left px-4 py-3 text-sm text-red-500 hover:bg-gray-50 rounded-b-lg">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

    <?php echo $__env->make('layouts.partials.announcement-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('layouts.partials.create-announcement-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('layouts.partials.edit-announcement-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('layouts.partials.scripts.announcement', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('layouts.partials.scripts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('layouts.partials.scripts.profile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</header>

<script>
    function resetHeaderIcons() {

        document.getElementById('announcementIcon').src =
            "<?php echo e(asset('Images/header-imgs/announcement_unselected.png')); ?>";

        document.getElementById('calendarIcon').src =
            "<?php echo e(asset('Images/header-imgs/calendar_unselected.png')); ?>";

    }

    notificationDropdown?.addEventListener('click', function(e) {

        e.stopPropagation();

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/header.blade.php ENDPATH**/ ?>