<div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

    <div class="flex items-start justify-between">

        <!-- LEFT -->

        <div class="flex gap-4">

            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#EAF4FB] text-[#123f5e]">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                </svg>

            </div>

            <div>

                <h2 class="text-lg font-semibold text-gray-900">

                    <?php echo e($meeting->title); ?>


                </h2>

                <div class="mt-2 flex items-center gap-5 text-sm text-gray-500">

                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M5 11h14" />

                        </svg>

                        <?php echo e(\Carbon\Carbon::parse($meeting->meeting_date)->format('F d, Y')); ?>


                    </div>

                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3" />

                            <circle cx="12" cy="12" r="9" stroke-width="2" />

                        </svg>

                        <?php echo e(\Carbon\Carbon::parse($meeting->meeting_time)->format('h:i A')); ?>


                    </div>

                </div>

                <div class="mt-4">

                    <a href="<?php echo e($meeting->meeting_link); ?>" target="_blank"
                        class="text-sm text-blue-600 hover:underline">

                        <?php echo e($meeting->meeting_link); ?>


                    </a>

                </div>

            </div>

        </div>

        <!-- STATUS -->

        <div>

            <?php if($meeting->meeting_status == 'upcoming'): ?>
                <span class="rounded-full bg-blue-100 px-4 py-1 text-xs font-semibold text-blue-700">

                    Upcoming

                </span>
            <?php elseif($meeting->meeting_status == 'ongoing'): ?>
                <span class="rounded-full bg-green-100 px-4 py-1 text-xs font-semibold text-green-700">

                    On-going

                </span>
            <?php else: ?>
                <span class="rounded-full bg-gray-200 px-4 py-1 text-xs font-semibold text-gray-700">

                    Finished

                </span>
            <?php endif; ?>

        </div>

    </div>

    <!-- DESCRIPTION -->

    <div class="mt-5">

        <p class="line-clamp-2 text-sm leading-6 text-gray-600">

            <?php echo e($meeting->description); ?>


        </p>

    </div>

    <!-- BUTTONS -->

    <div class="mt-6 flex items-center justify-end gap-3">

        <a href="<?php echo e($meeting->meeting_link); ?>" target="_blank"
            class="rounded-lg bg-[#123f5e] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#0f3650]">

            Go to Link

        </a>

        <button type="button"
            onclick='openEditMeetingModal(
        <?php echo e($meeting->id); ?>,
        <?php echo json_encode($meeting->title, 15, 512) ?>,
        <?php echo json_encode($meeting->meeting_link, 15, 512) ?>,
        <?php echo json_encode($meeting->description, 15, 512) ?>
    )'
            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100">

            Edit

        </button>

        <form action="<?php echo e(route('admin.meetings.destroy', $meeting)); ?>" method="POST"
            onsubmit="return confirm('Delete this meeting?')">

            <?php echo csrf_field(); ?>

            <?php echo method_field('DELETE'); ?>

            <button type="submit"
                class="rounded-lg border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-medium text-red-600 hover:bg-red-100">

                Delete

            </button>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/partials/meeting-card.blade.php ENDPATH**/ ?>