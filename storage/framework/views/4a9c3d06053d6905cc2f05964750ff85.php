

<?php $__env->startSection('page-title', 'Meetings & Announcements'); ?>

<?php $__env->startSection('content'); ?>

    <?php if (isset($component)) { $__componentOriginal9d684e94d8294933a712f81f8101e557 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d684e94d8294933a712f81f8101e557 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-success','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-success'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d684e94d8294933a712f81f8101e557)): ?>
<?php $attributes = $__attributesOriginal9d684e94d8294933a712f81f8101e557; ?>
<?php unset($__attributesOriginal9d684e94d8294933a712f81f8101e557); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d684e94d8294933a712f81f8101e557)): ?>
<?php $component = $__componentOriginal9d684e94d8294933a712f81f8101e557; ?>
<?php unset($__componentOriginal9d684e94d8294933a712f81f8101e557); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-error','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3)): ?>
<?php $attributes = $__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3; ?>
<?php unset($__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3)): ?>
<?php $component = $__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3; ?>
<?php unset($__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3); ?>
<?php endif; ?>

    <div class="h-[calc(100vh-120px)] flex flex-col gap-5 overflow-y-auto overflow-x-hidden pr-2">

        <!-- HEADER -->

        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-3xl font-bold text-gray-800">

                    Meetings & Announcements

                </h1>

                <p class="mt-2 text-gray-500">

                    Manage virtual meetings and organization announcements.

                </p>

            </div>

        </div>


        <!-- MODULE TABS -->

        <div class="flex justify-center">

            <div class="flex w-[420px] rounded-xl bg-white p-1 shadow-sm border border-gray-200">

                <button type="button" id="meetingsTabButton" onclick="switchManagementTab('meetings')"
                    class="flex-1 rounded-lg bg-[#123f5e] px-5 py-2.5 text-sm font-semibold text-white transition">

                    Meetings

                </button>

                <button type="button" id="announcementsTabButton" onclick="switchManagementTab('announcements')"
                    class="flex-1 rounded-lg px-5 py-2.5 text-sm font-semibold text-gray-500 transition hover:text-[#123f5e]">

                    Announcements

                </button>

            </div>

        </div>


        <!-- ================================================================ -->
        <!-- MEETINGS TAB -->
        <!-- ================================================================ -->

        <div id="meetingsManagementTab" class="space-y-5">

            <!-- HEADER -->

            <div class="flex items-center justify-between">

                <div>

                    <h2 class="text-xl font-semibold text-gray-800">

                        Meetings

                    </h2>

                    <p class="mt-1 text-sm text-gray-500">

                        Post and manage virtual meeting links for scheduled discussions.

                    </p>

                </div>

                <button type="button" onclick="openCreateMeetingModal()"
                    class="rounded-xl bg-[#123f5e] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f3650]">

                    + Create Meeting Link

                </button>

            </div>


            <!-- MEETING FILTERS -->

            <form method="GET" class="rounded-2xl border border-gray-200 bg-white px-6 py-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-12">

                        <button type="submit" name="status" value="all"
                            class="pb-3 text-sm transition
                            <?php echo e(request('status', 'all') == 'all'
                                ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                                : 'text-gray-500'); ?>">

                            All Links

                        </button>

                        <button type="submit" name="status" value="upcoming"
                            class="pb-3 text-sm transition
                            <?php echo e(request('status') == 'upcoming'
                                ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                                : 'text-gray-500'); ?>">

                            Upcoming

                        </button>

                        <button type="submit" name="status" value="ongoing"
                            class="pb-3 text-sm transition
                            <?php echo e(request('status') == 'ongoing'
                                ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                                : 'text-gray-500'); ?>">

                            On-going

                        </button>

                        <button type="submit" name="status" value="finished"
                            class="pb-3 text-sm transition
                            <?php echo e(request('status') == 'finished'
                                ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                                : 'text-gray-500'); ?>">

                            Finished

                        </button>

                    </div>


                    <!-- SEARCH -->

                    <div class="relative">

                        <img src="<?php echo e(asset('Images/event-mngt-imgs/search (1).png')); ?>" alt="Search"
                            class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                            placeholder="Search meeting title..." onchange="this.form.submit()"
                            class="h-11 w-72 rounded-lg border border-gray-300 pl-11 pr-4 text-sm focus:border-[#123f5e] focus:outline-none">

                    </div>

                </div>

            </form>


            <!-- MEETINGS -->

            <div class="space-y-4">

                <?php $__empty_1 = true; $__currentLoopData = $meetings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $meeting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php echo $__env->make('admin.meetings.partials.meeting-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <div class="rounded-2xl border border-dashed border-gray-300 bg-white py-20 text-center">

                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-gray-300" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                        </svg>

                        <h2 class="mt-5 text-xl font-semibold text-gray-700">

                            No Meeting Links

                        </h2>

                        <p class="mt-2 text-gray-500">

                            Create your first meeting link.

                        </p>

                    </div>
                <?php endif; ?>

            </div>

        </div>


        <!-- ================================================================ -->
        <!-- ANNOUNCEMENTS TAB -->
        <!-- ================================================================ -->

        <div id="announcementsManagementTab" class="hidden space-y-5">

            <!-- HEADER -->

            <div class="flex items-center justify-between">

                <div>

                    <h2 class="text-xl font-semibold text-gray-800">

                        Announcements

                    </h2>

                    <p class="mt-1 text-sm text-gray-500">

                        Create and manage announcements for organization members.

                    </p>

                </div>


                <button type="button" onclick="openCreateAnnouncementModal()"
                    class="rounded-xl bg-[#123f5e] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f3650]">

                    + Create Announcement

                </button>

            </div>


            <!-- ANNOUNCEMENTS -->

            <div class="space-y-4">

                <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-start justify-between gap-5">

                            <!-- CONTENT -->

                            <div class="min-w-0 flex-1">

                                <div class="flex items-center gap-2">

                                    <h3 class="text-lg font-semibold text-gray-800">

                                        <?php echo e($announcement->title); ?>


                                    </h3>


                                    <?php if($announcement->pinned): ?>
                                        <span
                                            class="rounded-full bg-yellow-100 px-2.5 py-1 text-[10px] font-semibold text-yellow-700">

                                            Pinned

                                        </span>
                                    <?php endif; ?>

                                </div>


                                <div class="mt-2 flex items-center gap-2">

                                    <span
                                        class="rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-600">

                                        <?php echo e(ucfirst($announcement->category)); ?>


                                    </span>

                                    <?php if($announcement->meeting_id): ?>
                                        <span
                                            class="rounded-full bg-blue-100 px-2.5 py-1 text-[10px] font-semibold text-blue-700">

                                            Meeting Announcement

                                        </span>
                                    <?php endif; ?>

                                </div>


                                <p class="mt-3 line-clamp-2 text-sm text-gray-600">

                                    <?php echo e($announcement->body); ?>


                                </p>


                                <div class="mt-3 text-xs text-gray-400">

                                    Posted
                                    <?php echo e($announcement->created_at->format('M d, Y h:i A')); ?>


                                    <?php if($announcement->creator): ?>
                                        by

                                        <?php echo e(optional($announcement->creator->memberProfile)->fullName() ?? $announcement->creator->username); ?>

                                    <?php endif; ?>

                                </div>

                            </div>


                            <!-- ACTIONS -->

                            <div class="flex shrink-0 items-center gap-2">

                                <!-- EDIT -->

                                <?php if(!$announcement->meeting_id): ?>
                                    <button type="button"
                                        class="editAnnouncementBtn rounded-lg border border-gray-200 px-3 py-2 text-xs text-gray-600 transition hover:bg-gray-50"
                                        data-id="<?php echo e($announcement->id); ?>" data-title="<?php echo e($announcement->title); ?>"
                                        data-category="<?php echo e($announcement->category); ?>"
                                        data-body="<?php echo e($announcement->body); ?>"
                                        data-pinned="<?php echo e($announcement->pinned ? 1 : 0); ?>">

                                        Edit

                                    </button>
                                <?php endif; ?>


                                <!-- PIN -->

                                <form action="<?php echo e(route('announcements.toggle-pin', $announcement)); ?>" method="POST">

                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>

                                    <button type="submit"
                                        class="rounded-lg border border-gray-200 px-3 py-2 text-xs text-gray-600 transition hover:bg-gray-50">

                                        <?php echo e($announcement->pinned ? 'Unpin' : 'Pin'); ?>


                                    </button>

                                </form>


                                <!-- DELETE -->

                                <form action="<?php echo e(route('announcements.destroy', $announcement)); ?>" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this announcement?');">

                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit"
                                        class="rounded-lg border border-red-200 px-3 py-2 text-xs text-red-600 transition hover:bg-red-50">

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <div class="rounded-2xl border border-dashed border-gray-300 bg-white py-20 text-center">

                        <h2 class="text-xl font-semibold text-gray-700">

                            No Announcements

                        </h2>

                        <p class="mt-2 text-gray-500">

                            Create your first announcement.

                        </p>

                    </div>
                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- MEETING MODALS -->

    <?php echo $__env->make('admin.meetings.partials.create-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('admin.meetings.partials.edit-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <!-- ANNOUNCEMENT MODALS -->

    <?php echo $__env->make('admin.meetings.partials.create-announcement-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('admin.meetings.partials.edit-announcement-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <!-- SCRIPTS -->

    <?php echo $__env->make('admin.meetings.partials.scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/index.blade.php ENDPATH**/ ?>