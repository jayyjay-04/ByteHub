<header class="h-16 bg-white border-b flex items-center justify-between px-6">

    <a href="<?php echo e(route('forums.index')); ?>" class="flex items-center">

        <img src="<?php echo e(asset('Images/Logos/ByteHub Logo_Colored.png')); ?>" alt="ByteHub Logo"
            class="h-8 transition hover:opacity-80">

    </a>

    <div class="flex items-center gap-6">

        <!-- Announcement -->

        <div class="relative">

            <button id="announcementButton" type="button" class="transition">

                <img src="<?php echo e(asset('Images/header-imgs/announcement_unselected.png')); ?>" class="w-6 h-6 object-contain">

            </button>

            <div id="announcementDropdown"
                class="hidden absolute right-0 mt-3 w-[420px] rounded-xl bg-white border shadow-xl z-50">

                <!-- Header -->
                <div class="border-b px-4 py-3 flex items-center justify-between">

                    <h2 class="font-semibold text-base">

                        Announcements

                    </h2>

                    <?php if(in_array(auth()->user()->role, ['admin', 'officer'])): ?>
                        <button id="openCreateAnnouncement" type="button"
                            class="w-7 h-7 rounded-full bg-[#123f5e] text-white text-lg flex items-center justify-center hover:bg-[#0f3650]">

                            +

                        </button>
                    <?php endif; ?>

                </div>

                <!-- List -->
                <div id="announcementList" class="max-h-[380px] overflow-y-auto">

                    <?php $__empty_1 = true; $__currentLoopData = \App\Models\Announcement::orderByDesc('id')->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border-b px-4 py-3 hover:bg-gray-50">

                            <div class="flex items-center justify-between gap-2">

                                <h3 class="font-semibold text-sm text-gray-900 truncate">

                                    <?php echo e($announcement->title); ?>


                                </h3>

                                <?php
                                    $badge = match ($announcement->category) {
                                        'important' => 'bg-red-100 text-red-700',
                                        'event' => 'bg-green-100 text-green-700',
                                        'meeting' => 'bg-blue-100 text-blue-700',
                                        'fees' => 'bg-yellow-100 text-yellow-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                ?>

                                <span
                                    class="rounded-full px-2 py-0.5 text-[10px] font-medium whitespace-nowrap <?php echo e($badge); ?>">

                                    <?php echo e(ucfirst($announcement->category)); ?>


                                </span>

                            </div>

                            <p class="mt-2 text-xs text-gray-500 leading-5">

                                <?php echo e(Str::limit(strip_tags($announcement->body), 80)); ?>


                            </p>

                            <div class="mt-3 flex items-center justify-between">

                                <span class="text-[11px] text-gray-400">

                                    <?php echo e($announcement->created_at->diffForHumans()); ?>


                                </span>

                                <button type="button"
                                    class="readAnnouncementBtn text-[#123f5e] text-xs font-medium hover:underline"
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
                                <div class="mt-2">

                                    <button type="button"
                                        class="editAnnouncementBtn text-[#123f5e] text-xs font-medium hover:underline"
                                        data-id="<?php echo e($announcement->id); ?>" data-title="<?php echo e($announcement->title); ?>"
                                        data-body="<?php echo e($announcement->body); ?>"
                                        data-category="<?php echo e($announcement->category); ?>">

                                        Edit

                                    </button>
                                </div>
                            <?php endif; ?>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <div class="p-5 text-center text-sm text-gray-500">

                            No announcements found.

                        </div>
                    <?php endif; ?>

                </div>

            </div>

        </div>

        <!-- Calendar -->

        <div class="relative">

            <button id="calendarBtn" type="button" class="transition">

                <img id="calendarIcon" src="<?php echo e(asset('Images/header-imgs/calendar_unselected.png')); ?>"
                    class="w-6 h-6 object-contain">

            </button>

            <?php echo $__env->make('layouts.partials.calendar-dropdown', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </div>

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

                    <form action="<?php echo e(route('notifications.readAll')); ?>" method="POST">

                        <?php echo csrf_field(); ?>

                        <?php echo method_field('PATCH'); ?>

                        <button type="submit" class="text-xs text-[#123f5e] hover:underline">

                            Mark all as read

                        </button>

                    </form>

                </div>

                <div class="max-h-[420px] overflow-y-auto">

                    <?php $__currentLoopData = auth()->user()->notifications()->with('notification')->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php

                            $item = $notification->notification;

                        ?>

                        <a href="<?php echo e(route('notifications.read', $notification)); ?>"
                            class="block border-b px-5 py-4 hover:bg-gray-50">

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
            <button id="profileButton" type="button"
                class="w-9 h-9 rounded-full bg-[#123f5e] text-white text-sm font-semibold flex items-center justify-center">
                <?php echo e(strtoupper(substr(auth()->user()->memberProfile->first_name ?? 'J', 0, 1))); ?><?php echo e(strtoupper(substr(auth()->user()->memberProfile->last_name ?? 'L', 0, 1))); ?>

            </button>

            <!-- Dropdown - STRICT TO MOCKUP -->
            <div id="profileMenu"
                class="hidden absolute right-0 mt-3 w-60 bg-white rounded-xl shadow-lg border z-50 py-2">
                <a href="<?php echo e(route('member.profile.index')); ?>"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-[#123f5e] hover:bg-gray-50">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z" />
                    </svg>
                    My Profile
                </a>
                <a href="<?php echo e(route('member.account-settings.index')); ?>"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-[#123f5e] hover:bg-gray-50">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M15 11V9c0-1.66-1.34-3-3-3s-3 1.34-3 3v2c-1.11 0-2.9-2 2v5c0 1.1.89 2 2 2h6c1.1 0 2-.9 2-2v-5c0-1.1-.9-2-2-2zm-3-5c.55 0 1.45 1 1v2h-2V7c0-.55.45-1 1-1zM7.5 6c1.66 0 3 1.34 3 3v2.5l-1.5-1.5-1.5 1.5V9c0-1.38 1.12-2.5 2.5-2.5H8c-.28 0-.5-.22-.5-.5S7.72 6 8 6h-.5zM4 10.5c1.38 0 2.5 1.12 2.5 2.5v2.5L5 14l-1.5 1.5V13c0-1.38 1.12-2.5 2.5-2.5z" />
                    </svg>
                    Account Settings
                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-[#123f5e] hover:bg-gray-50">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2.9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>

    </div>

    <?php echo $__env->make('layouts.partials.announcement-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.partials.create-announcement-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.partials.edit-announcement-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        /*
                                                                                                            |--------------------------------------------------------------------------
                                                                                                            | Header Dropdown Helper
                                                                                                            |--------------------------------------------------------------------------
                                                                                                            */

        function closeAllHeaderDropdowns() {

            document.getElementById('announcementDropdown')?.classList.add('hidden');
            document.getElementById('calendarDropdown')?.classList.add('hidden');
            document.getElementById('notificationDropdown')?.classList.add('hidden');
            document.getElementById('profileMenu')?.classList.add('hidden');

        }

        /*
        |--------------------------------------------------------------------------
        | Header Icons
        |--------------------------------------------------------------------------
        */

        function resetHeaderIcons() {

            document.getElementById('announcementIcon').src =
                "<?php echo e(asset('Images/header-imgs/announcement_unselected.png')); ?>";

            document.getElementById('calendarIcon').src =
                "<?php echo e(asset('Images/header-imgs/calendar_unselected.png')); ?>";

        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Notification Dropdown From Closing
        |--------------------------------------------------------------------------
        */

        document.getElementById('notificationDropdown')?.addEventListener('click', function(e) {

            e.stopPropagation();

        });
    </script>

    <?php echo $__env->make('layouts.partials.scripts.calendar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.partials.scripts.announcement', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.partials.scripts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.partials.scripts.profile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</header>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/header.blade.php ENDPATH**/ ?>