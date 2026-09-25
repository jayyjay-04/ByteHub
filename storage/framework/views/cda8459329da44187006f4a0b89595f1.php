<?php
    use Illuminate\Support\Facades\Storage;
?>

<header
    class="relative z-40 flex h-16 w-full min-w-0 items-center justify-between border-b bg-white px-3 sm:px-4 lg:px-6">

    <!-- LEFT HEADER SECTION -->
    <div class="flex min-w-0 shrink-0 items-center gap-2 sm:gap-3">

        <!-- SIDEBAR TOGGLE -->
        <button id="sidebarToggle" type="button" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false"
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#123f5e] transition hover:bg-gray-100">

            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>

            </svg>

        </button>


        <!-- LOGO -->
        <a href="<?php echo e(route('forums.index')); ?>" class="flex min-w-0 shrink-0 items-center">

            <img src="<?php echo e(asset('Images/Logos/ByteHub Logo_Colored.png')); ?>" alt="ByteHub Logo"
                class="h-7 w-auto transition hover:opacity-80 sm:h-8">

        </a>

    </div>


    <!-- HEADER ACTIONS -->
    <div class="flex min-w-0 shrink-0 items-center gap-3 sm:gap-4 lg:gap-6">

        <!-- ANNOUNCEMENT -->
        <div class="relative">

            <button id="announcementButton" type="button" aria-label="Announcements" title="Announcements"
                class="flex h-9 w-9 items-center justify-center rounded-lg transition hover:bg-gray-100">

                <img id="announcementIcon" src="<?php echo e(asset('Images/header-imgs/announcement_unselected.png')); ?>"
                    alt="Announcements" class="h-5 w-5 object-contain sm:h-6 sm:w-6">

            </button>


            <!-- ANNOUNCEMENT DROPDOWN -->
            <div id="announcementDropdown"
                class="hidden absolute left-1/2 top-full z-50 mt-3 w-[calc(100vw-1.5rem)] max-w-[315px] -translate-x-1/2 overflow-hidden rounded-xl border bg-white shadow-xl sm:w-[315px]">

                <!-- HEADER -->
                <div class="flex items-center justify-between border-b px-4 py-3">

                    <h2 class="font-semibold text-base">
                        Announcements
                    </h2>

                </div>


                <!-- ANNOUNCEMENT LIST -->
                <div id="announcementList" class="h-[225px] overflow-y-auto">

                    <?php $__empty_1 = true; $__currentLoopData = \App\Models\Announcement::query()
                        ->orderByDesc('pinned')
                        ->latest()
                        ->take(5)
                        ->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border-b px-4 py-3 hover:bg-gray-50">

                            <div class="flex min-w-0 items-start justify-between gap-2">

                                <div class="flex min-w-0 flex-1 items-center gap-2">

                                    <?php if($announcement->pinned): ?>
                                        <span
                                            class="shrink-0 rounded-full bg-[#123f5e] px-2 py-0.5 text-[10px] font-semibold text-white">

                                            Pinned

                                        </span>
                                    <?php endif; ?>


                                    <h3 class="min-w-0 break-words font-semibold text-sm text-gray-900">

                                        <?php echo e($announcement->title); ?>


                                    </h3>

                                </div>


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
                                    class="shrink-0 whitespace-nowrap rounded-full px-2 py-0.5 text-[10px] font-medium <?php echo e($badge); ?>">

                                    <?php echo e(ucfirst($announcement->category)); ?>


                                </span>

                            </div>


                            <p class="mt-2 break-words text-xs leading-5 text-gray-500">

                                <?php echo e(Str::limit(strip_tags($announcement->body), 80)); ?>


                            </p>


                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">

                                <span class="text-[11px] text-gray-400">

                                    <?php echo e($announcement->created_at->diffForHumans()); ?>


                                </span>


                                <?php

                                    $announcementImageUrl = $announcement->cover_photo
                                        ? Storage::disk('public-bucket')->url($announcement->cover_photo)
                                        : '';

                                    $announcementAttachmentUrl = $announcement->attachment
                                        ? Storage::disk('public-bucket')->url($announcement->attachment)
                                        : '';

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Meeting Details
                                    |--------------------------------------------------------------------------
                                    */

                                    $meeting = $announcement->meeting_id
                                        ? \App\Models\Meeting::find($announcement->meeting_id)
                                        : null;

                                ?>


                                <button type="button"
                                    class="readAnnouncementBtn text-xs font-medium text-[#123f5e] hover:underline"
                                    data-id="<?php echo e($announcement->id); ?>" data-title="<?php echo e($announcement->title); ?>"
                                    data-body="<?php echo e($announcement->body); ?>"
                                    data-category="<?php echo e($announcement->category); ?>"
                                    data-pinned="<?php echo e($announcement->pinned ? '1' : '0'); ?>"
                                    data-author="<?php echo e($announcement->creator?->role === 'admin'
                                        ? trim(
                                            ($announcement->creator?->adminProfile?->first_name ?? '') .
                                                ' ' .
                                                ($announcement->creator?->adminProfile?->last_name ?? ''),
                                        )
                                        : trim(
                                            ($announcement->creator?->memberProfile?->first_name ?? ($announcement->creator?->username ?? 'Unknown')) .
                                                ' ' .
                                                ($announcement->creator?->memberProfile?->last_name ?? ''),
                                        )); ?>"
                                    data-date="<?php echo e($announcement->created_at->format('F d, Y')); ?>"
                                    data-views="<?php echo e($announcement->views); ?>" data-image="<?php echo e($announcementImageUrl); ?>"
                                    data-attachment="<?php echo e($announcementAttachmentUrl); ?>"
                                    data-meeting="<?php echo e($meeting ? '1' : '0'); ?>"
                                    data-meeting-date="<?php echo e($meeting?->meeting_date ? \Carbon\Carbon::parse($meeting->meeting_date)->format('F d, Y') : ''); ?>"
                                    data-start-time="<?php echo e($meeting?->meeting_time ? \Carbon\Carbon::parse($meeting->meeting_time)->format('g:i A') : ''); ?>"
                                    data-end-time="<?php echo e($meeting?->end_time ? \Carbon\Carbon::parse($meeting->end_time)->format('g:i A') : ''); ?>"
                                    data-meeting-link="<?php echo e($meeting?->meeting_link ?? ''); ?>">

                                    Read More

                                </button>

                            </div>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <div class="p-5 text-center text-sm text-gray-500">

                            No announcements found.

                        </div>
                    <?php endif; ?>

                </div>


                <!-- VIEW ALL -->
                <div class="border-t p-3 text-center">

                    <a href="<?php echo e(route('announcements.index')); ?>" class="text-xs font-semibold text-[#123f5e]">

                        View all announcements

                    </a>

                </div>

            </div>

        </div>


        <!-- CALENDAR -->
        <div class="relative">

            <button id="calendarBtn" type="button" aria-label="Calendar" title="Calendar"
                class="flex h-9 w-9 items-center justify-center rounded-lg transition hover:bg-gray-100">

                <img id="calendarIcon" src="<?php echo e(asset('Images/header-imgs/calendar_unselected.png')); ?>" alt="Calendar"
                    class="h-5 w-5 object-contain sm:h-6 sm:w-6">

            </button>

            <?php echo $__env->make('layouts.partials.calendar-dropdown', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </div>


        <!-- NOTIFICATION -->
        <div class="relative">

            <button id="notificationButton" type="button" aria-label="Notifications" title="Notifications"
                class="relative flex h-9 w-9 items-center justify-center rounded-lg transition hover:bg-gray-100">

                <img src="<?php echo e(asset('Images/header-imgs/notification_unselected.png')); ?>" alt="Notifications"
                    class="h-5 w-5 object-contain sm:h-6 sm:w-6">


                <?php

                    $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();

                ?>


                <?php if($unreadCount): ?>
                    <span
                        class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">

                        <?php echo e($unreadCount); ?>


                    </span>
                <?php endif; ?>

            </button>


            <!-- NOTIFICATION DROPDOWN -->
            <div id="notificationDropdown"
                class="hidden fixed z-50 w-[315px] max-w-[calc(100vw-1.5rem)] overflow-hidden rounded-xl border bg-white shadow-xl">

                <!-- HEADER -->
                <div class="flex items-center justify-between gap-2 border-b px-3 py-3">

                    <h2 class="text-sm font-semibold">
                        Notifications
                    </h2>


                    <form action="<?php echo e(route('notifications.readAll')); ?>" method="POST">

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>

                        <button type="submit" class="whitespace-nowrap text-[10px] text-[#123f5e] hover:underline">

                            Mark all as read

                        </button>

                    </form>

                </div>


                <!-- NOTIFICATION LIST -->
                <div class="h-[210px] overflow-y-auto">

                    <?php $__currentLoopData = auth()->user()->notifications()->with('notification')->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $item = $notification->notification;
                        ?>


                        <a href="<?php echo e(route('notifications.read', $notification)); ?>"
                            class="block border-b px-3 py-3 hover:bg-gray-50">

                            <div class="flex min-w-0 gap-2">

                                <?php if(!$notification->is_read): ?>
                                    <div class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-500"></div>
                                <?php endif; ?>


                                <div class="min-w-0 flex-1">

                                    <h3 class="break-words text-xs font-medium">

                                        <?php echo e($item->title); ?>


                                    </h3>


                                    <p class="mt-1 break-words text-[10px] leading-4 text-gray-500">

                                        <?php echo e(Str::limit($item->message, 70)); ?>


                                    </p>


                                    <p class="mt-1 text-[9px] text-gray-400">

                                        <?php echo e($item->created_at->diffForHumans()); ?>


                                    </p>

                                </div>

                            </div>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>


                <!-- VIEW ALL -->
                <div class="border-t p-3 text-center">

                    <a href="<?php echo e(route('notifications.index')); ?>" class="text-xs font-semibold text-[#123f5e]">

                        View all notifications

                    </a>

                </div>

            </div>

        </div>


        <!-- DIVIDER -->
        <div class="h-6 w-px bg-gray-300"></div>


        <!-- PROFILE -->
        <div class="relative">

            <button id="profileButton" type="button" aria-label="Profile menu" title="Profile"
                class="flex h-9 w-9 items-center justify-center rounded-full bg-[#123f5e] text-sm font-semibold text-white">

                <?php

                    $headerUser = auth()->user();

                    $headerProfile =
                        $headerUser->role === 'admin' ? $headerUser->adminProfile : $headerUser->memberProfile;

                ?>


                <?php echo e(strtoupper(substr($headerProfile?->first_name ?? ($headerUser->username ?? 'U'), 0, 1))); ?><?php echo e(strtoupper(substr($headerProfile?->last_name ?? '', 0, 1))); ?>


            </button>


            <!-- PROFILE DROPDOWN -->
            <div id="profileMenu"
                class="hidden absolute right-0 mt-3 w-[calc(100vw-1.5rem)] max-w-[240px] overflow-hidden rounded-xl border bg-white py-2 shadow-lg z-50 sm:w-60">

                <?php if($headerUser->role !== 'admin'): ?>
                    <!-- MY PROFILE -->
                    <a href="<?php echo e(route('member.profile.index')); ?>"
                        class="flex items-center gap-3 px-4 py-2.5 text-sm text-[#123f5e] hover:bg-gray-50">

                        <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">

                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z" />

                        </svg>

                        My Profile

                    </a>
                <?php endif; ?>


                <!-- ACCOUNT SETTINGS -->
                <a href="<?php echo e($headerUser->role === 'admin'
                    ? route('admin.account-settings.index')
                    : route('member.account-settings.index')); ?>"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-[#123f5e] hover:bg-gray-50">

                    <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">

                        <path
                            d="M12 6a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm0 10c-2.5 0-4.71 1.28-6 3.22.03-1.99 4-3.08-6 3.08-1.99 0-5.97 1.09-6 3.08-1.29 1.94-3.5 3.22-6 3.22z" />

                    </svg>

                    Account Settings

                </a>


                <!-- LOGOUT -->
                <form method="POST" action="<?php echo e(route('logout')); ?>">

                    <?php echo csrf_field(); ?>

                    <button type="submit"
                        class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm text-[#123f5e] hover:bg-gray-50">

                        <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">

                            <path
                                d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2-.9-2-2v14c0 1.1.9 2-2 2z" />

                        </svg>

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>


    <!-- ANNOUNCEMENT MODALS -->
    <?php echo $__env->make('layouts.partials.announcement-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <!-- HEADER DROPDOWN HELPERS -->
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

            const announcementIcon =
                document.getElementById('announcementIcon');

            const calendarIcon =
                document.getElementById('calendarIcon');


            if (announcementIcon) {

                announcementIcon.src =
                    "<?php echo e(asset('Images/header-imgs/announcement_unselected.png')); ?>";

            }


            if (calendarIcon) {

                calendarIcon.src =
                    "<?php echo e(asset('Images/header-imgs/calendar_unselected.png')); ?>";

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Prevent Notification Dropdown From Closing
        |--------------------------------------------------------------------------
        */

        document.getElementById('notificationDropdown')
            ?.addEventListener('click', function(e) {

                e.stopPropagation();

            });


        /*
        |--------------------------------------------------------------------------
        | Notification Dropdown Position
        |--------------------------------------------------------------------------
        */

        function positionNotificationDropdown() {

            const notificationButton =
                document.getElementById('notificationButton');

            const notificationDropdown =
                document.getElementById('notificationDropdown');


            if (
                !notificationButton ||
                !notificationDropdown ||
                notificationDropdown.classList.contains('hidden')
            ) {
                return;
            }


            const buttonRect =
                notificationButton.getBoundingClientRect();


            const screenPadding = 12;


            const dropdownWidth = Math.min(
                315,
                window.innerWidth - (screenPadding * 2)
            );


            /*
            |--------------------------------------------------------------------------
            | Center dropdown under notification icon
            |--------------------------------------------------------------------------
            */

            const buttonCenter =
                buttonRect.left +
                (buttonRect.width / 2);


            let left =
                buttonCenter -
                (dropdownWidth / 2);


            /*
            |--------------------------------------------------------------------------
            | Prevent left overflow
            |--------------------------------------------------------------------------
            */

            if (left < screenPadding) {

                left = screenPadding;

            }


            /*
            |--------------------------------------------------------------------------
            | Prevent right overflow
            |--------------------------------------------------------------------------
            */

            const maxLeft =
                window.innerWidth -
                dropdownWidth -
                screenPadding;


            if (left > maxLeft) {

                left = maxLeft;

            }


            /*
            |--------------------------------------------------------------------------
            | Apply Position
            |--------------------------------------------------------------------------
            */

            notificationDropdown.style.width =
                `${dropdownWidth}px`;

            notificationDropdown.style.left =
                `${left}px`;

            notificationDropdown.style.top =
                `${buttonRect.bottom + 12}px`;

        }


        /*
        |--------------------------------------------------------------------------
        | Reposition Notification Dropdown When Opened
        |--------------------------------------------------------------------------
        */

        document.getElementById('notificationButton')?.addEventListener(
            'click',
            function() {

                setTimeout(() => {

                    positionNotificationDropdown();

                }, 0);

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Reposition On Screen Resize
        |--------------------------------------------------------------------------
        */

        window.addEventListener('resize', function() {

            positionNotificationDropdown();

        });


        /*
        |--------------------------------------------------------------------------
        | Reposition On Page Scroll
        |--------------------------------------------------------------------------
        */

        window.addEventListener('scroll', function() {

            positionNotificationDropdown();

        });
    </script>


    <!-- HEADER SCRIPTS -->
    <?php echo $__env->make('layouts.partials.scripts.announcement', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.partials.scripts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.partials.scripts.profile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</header>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/header.blade.php ENDPATH**/ ?>