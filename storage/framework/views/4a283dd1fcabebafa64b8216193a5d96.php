<div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

        <!-- LEFT CONTENT -->

        <div class="flex min-w-0 gap-4">

            <!-- ICON -->

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2z" />

                </svg>

            </div>

            <!-- DETAILS -->

            <div class="min-w-0 flex-1">

                <div class="flex flex-wrap items-center gap-3">

                    <h2 class="text-xl font-bold text-gray-900">

                        <?php echo e($meeting->title); ?>


                    </h2>

                    <!-- POST FOR -->

                    <?php if($meeting->post_for === 'officer'): ?>
                        <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-700">

                            Officers

                        </span>
                    <?php elseif($meeting->post_for === 'member'): ?>
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">

                            Members

                        </span>
                    <?php else: ?>
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">

                            All Members

                        </span>
                    <?php endif; ?>

                </div>

                <!-- DATE AND TIME -->

                <div class="mt-3 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-gray-500">

                    <!-- DATE -->

                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2z" />

                        </svg>

                        <?php echo e(\Carbon\Carbon::parse($meeting->meeting_date)->format('F d, Y')); ?>


                    </div>

                    <!-- TIME -->

                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3" />

                            <circle cx="12" cy="12" r="9" stroke-width="1.8" />

                        </svg>

                        <?php echo e(\Carbon\Carbon::parse($meeting->meeting_time)->format('h:i A')); ?>


                        <?php if($meeting->end_time): ?>
                            <span>

                                -

                            </span>

                            <?php echo e(\Carbon\Carbon::parse($meeting->end_time)->format('h:i A')); ?>

                        <?php endif; ?>

                    </div>

                </div>

                <!-- DESCRIPTION -->

                <?php if($meeting->description): ?>
                    <p class="mt-4 max-w-3xl text-sm leading-6 text-gray-600">

                        <?php echo e($meeting->description); ?>


                    </p>
                <?php endif; ?>

                <!-- MEETING LINK -->

                <div class="mt-4 flex items-center gap-2">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M13.828 10.172a4 4 0 015.657 5.657l-4.243 4.243a4 4 0 01-5.657-5.657l1.414-1.414m3.414-1.414l1.414-1.414a4 4 0 00-5.657-5.657L5.929 9.757a4 4 0 005.657 5.657l.707-.707" />

                    </svg>

                    <a href="<?php echo e($meeting->meeting_link); ?>" target="_blank"
                        class="truncate text-sm text-[#123f5e] hover:underline">

                        <?php echo e($meeting->meeting_link); ?>


                    </a>

                </div>

            </div>

        </div>

        <!-- STATUS -->

        <div class="flex shrink-0 items-center gap-3">

            <?php if($meeting->meeting_status === 'upcoming'): ?>
                <span class="rounded-full bg-blue-100 px-4 py-1.5 text-xs font-semibold text-blue-700">

                    Upcoming

                </span>
            <?php elseif($meeting->meeting_status === 'ongoing'): ?>
                <span class="rounded-full bg-green-100 px-4 py-1.5 text-xs font-semibold text-green-700">

                    On-going

                </span>
            <?php else: ?>
                <span class="rounded-full bg-gray-200 px-4 py-1.5 text-xs font-semibold text-gray-700">

                    Finished

                </span>
            <?php endif; ?>

        </div>

    </div>

    <!-- ACTIONS -->

    <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-gray-100 pt-5">

        <a href="<?php echo e($meeting->meeting_link); ?>" target="_blank"
            class="rounded-xl bg-[#123f5e] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0f3650]">

            Go to Meeting

        </a>

        <button type="button"
            onclick='openEditMeetingModal(
                <?php echo e($meeting->id); ?>,
                <?php echo json_encode($meeting->title, 15, 512) ?>,
                <?php echo json_encode($meeting->meeting_link, 15, 512) ?>,
                <?php echo json_encode($meeting->description, 15, 512) ?>,
                <?php echo json_encode($meeting->post_for, 15, 512) ?>,
                <?php echo json_encode($meeting->meeting_date, 15, 512) ?>,
                <?php echo json_encode($meeting->meeting_time, 15, 512) ?>,
                <?php echo json_encode($meeting->end_time, 15, 512) ?>
            )'
            class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">

            Edit

        </button>

        <form action="<?php echo e(route('admin.meetings.destroy', $meeting)); ?>" method="POST"
            onsubmit="return confirm('Delete this meeting?')">

            <?php echo csrf_field(); ?>

            <?php echo method_field('DELETE'); ?>

            <button type="submit"
                class="rounded-xl border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100">

                Delete

            </button>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/partials/meeting-card.blade.php ENDPATH**/ ?>