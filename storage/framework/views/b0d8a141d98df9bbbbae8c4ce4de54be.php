<?php
    use Illuminate\Support\Facades\Storage;
?>

<div class="bg-white rounded-xl shadow border h-full flex flex-col overflow-hidden">

    <div class="flex-1 p-4 overflow-hidden">

        <div class="h-[400px] border border-[#133A50] rounded-xl overflow-hidden">

            <div class="h-full overflow-y-auto">

                <table class="w-full text-[12px]">

                    <thead class="sticky top-0 bg-white z-20">

                        <tr class="border-b border-[#133A50]">

                            <th class="px-4 py-3 text-left font-medium">
                                Event
                            </th>

                            <th class="px-4 py-3 text-left font-medium">
                                Date & Time
                            </th>

                            <th class="px-4 py-3 text-left font-medium">
                                Venue
                            </th>

                            <th class="px-4 py-3 text-center font-medium">
                                Pre-Registration
                            </th>

                            <th class="px-4 py-3 text-center font-medium">
                                Registered
                            </th>

                            <th class="px-4 py-3 text-center font-medium">
                                Status
                            </th>

                            <th class="px-4 py-3 text-center font-medium">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-[#d6dde5] hover:bg-gray-50 h-[54px]">

                                <!-- EVENT -->

                                <td class="px-4 py-3 w-[28%] align-top">

                                    <p class="font-medium text-[11px] uppercase text-gray-800">

                                        <?php echo e($event->title); ?>


                                    </p>

                                    <p class="text-[10px] text-gray-500 mt-1 line-clamp-2">

                                        <?php echo e(Str::limit($event->description, 55)); ?>


                                    </p>

                                </td>

                                <!-- DATE -->

                                <td class="px-4 py-3 align-top">

                                    <div class="flex items-center gap-2 text-[11px] text-gray-700">

                                        <img src="<?php echo e(asset('Images/event-mngt-imgs/calendar_.png')); ?>" alt="Date"
                                            class="w-3.5 h-3.5 object-contain">


                                        <?php echo e(\Carbon\Carbon::parse($event->event_date)->format('F d, Y')); ?>


                                    </div>

                                    <div class="flex items-center gap-2 text-[10px] text-gray-500 mt-1">

                                        <img src="<?php echo e(asset('Images/event-mngt-imgs/clock.png')); ?>" alt="Time"
                                            class="w-3.5 h-3.5 object-contain">


                                        <?php echo e(\Carbon\Carbon::parse($event->event_time)->format('h:i A')); ?>


                                    </div>

                                </td>

                                <!-- VENUE -->

                                <td class="px-4 py-3 text-gray-600 align-top">

                                    <?php echo e($event->venue); ?>


                                </td>

                                <!-- PRE REG -->

                                <td class="px-4 py-3 text-center align-top">

                                    <?php if($event->registration_required): ?>
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-green-100 text-green-700">

                                            <?php echo e(ucfirst($event->registration_status)); ?>


                                        </span>

                                        <div class="text-[10px] text-gray-500 mt-1">

                                            Close on

                                            <?php echo e(\Carbon\Carbon::parse($event->registration_deadline)->format('M d, Y')); ?>


                                        </div>
                                    <?php else: ?>
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-blue-100 text-blue-700">

                                            Open Attendance

                                        </span>
                                    <?php endif; ?>

                                </td>

                                <!-- REGISTERED -->

                                <td class="px-4 py-3 text-center align-top text-gray-600">

                                    <?php echo e($event->participantSlots()); ?>


                                </td>

                                <!-- STATUS -->

                                <td class="px-4 py-3 text-center align-top">

                                    <?php if($event->event_status == 'upcoming'): ?>
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-blue-100 text-blue-700">

                                            Upcoming

                                        </span>
                                    <?php elseif($event->event_status == 'present'): ?>
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-yellow-100 text-yellow-700">

                                            On-Going

                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-purple-100 text-purple-700">

                                            Finished

                                        </span>
                                    <?php endif; ?>

                                </td>

                                <!-- ACTIONS -->

                                <td class="px-4 py-3">

                                    <div class="flex items-center justify-center gap-4">

                                        <!-- VIEW PARTICIPANTS -->

                                        <!-- VIEW PARTICIPANTS -->

                                        <button type="button" onclick="openParticipantsModal(<?php echo e($event->id); ?>)"
                                            class="w-8 h-8 rounded-lg hover:bg-blue-50 transition flex items-center justify-center"
                                            title="View Participants" aria-label="View Participants">

                                            <img src="<?php echo e(asset('Images/event-mngt-imgs/group.png')); ?>"
                                                alt="View Participants" class="w-5 h-5 object-contain">

                                        </button>

                                        <!-- VIEW EVALUATION RESULTS -->

                                        <?php if($event->event_status === 'finished'): ?>
                                            <a href="<?php echo e(route('admin.events.evaluations', $event)); ?>"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg transition hover:bg-purple-50"
                                                title="View Evaluation Results" aria-label="View Evaluation Results">

                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 17v-6m4 6V7m4 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />

                                                </svg>

                                            </a>
                                        <?php else: ?>
                                            <button type="button" disabled
                                                class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-lg bg-gray-50 opacity-50"
                                                title="Evaluation results are available after the event has finished"
                                                aria-label="Evaluation results unavailable">

                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 17v-6m4 6V7m4 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />

                                                </svg>

                                            </button>
                                        <?php endif; ?>


                                        <!-- EDIT EVENT -->

                                        <?php if($event->event_status !== 'finished'): ?>
                                            <button type="button"
                                                onclick="openEditModal( '<?php echo e($event->id); ?>' ,
                                                <?php echo \Illuminate\Support\Js::from($event->title)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($event->description)->toHtml() ?>,
                                                <?php echo \Illuminate\Support\Js::from($event->venue)->toHtml() ?>, '<?php echo e($event->event_date); ?>'
                                                , '<?php echo e($event->event_time); ?>' , '<?php echo e($event->registration_required); ?>'
                                                , '<?php echo e($event->event_fee); ?>' , '<?php echo e($event->max_participants); ?>'
                                                , '<?php echo e($event->registration_deadline); ?>'
                                                , '<?php echo e($event->poster ? Storage::disk(config('filesystems.default'))->url($event->poster) : ''); ?>'
                                                , '<?php echo e($event->registration_fee_deadline); ?>' )"
                                                class="w-8 h-8 rounded-lg hover:bg-green-50 transition flex items-center justify-center"
                                                title="Edit Event" aria-label="Edit Event">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/pencil.png')); ?>"
                                                    alt="Edit Event" class="w-5 h-5 object-contain">

                                            </button>
                                        <?php else: ?>
                                            <button type="button" disabled
                                                class="w-8 h-8 rounded-lg bg-gray-50 cursor-not-allowed flex items-center justify-center opacity-50"
                                                title="Finished events cannot be edited"
                                                aria-label="Finished events cannot be edited">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/pencil.png')); ?>"
                                                    alt="Edit Event" class="w-5 h-5 object-contain opacity-40">

                                            </button>
                                        <?php endif; ?>


                                        <!-- SCAN ATTENDANCE -->

                                        <?php if($event->event_status === 'present'): ?>
                                            <button type="button"
                                                onclick="openQrScannerModal(
                    '<?php echo e($event->id); ?>',
                    '<?php echo e($event->title); ?>'
                )"
                                                class="w-8 h-8 rounded-lg hover:bg-yellow-50 transition flex items-center justify-center"
                                                title="Scan Attendance" aria-label="Scan Attendance">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/scanner.png')); ?>"
                                                    alt="Scan Attendance" class="w-5 h-5 object-contain">

                                            </button>
                                        <?php else: ?>
                                            <button type="button" disabled
                                                class="w-8 h-8 rounded-lg bg-gray-50 cursor-not-allowed flex items-center justify-center opacity-50"
                                                title="Attendance only available when event is on-going"
                                                aria-label="Attendance only available when event is on-going">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/scanner.png')); ?>"
                                                    alt="Scan Attendance" class="w-5 h-5 object-contain opacity-40">

                                            </button>
                                        <?php endif; ?>


                                        <!-- MORE ACTIONS -->

                                        <div class="relative">

                                            <button type="button" onclick="toggleDropdown('<?php echo e($event->id); ?>')"
                                                class="w-8 h-8 rounded-lg hover:bg-gray-100 transition flex items-center justify-center"
                                                title="More Actions" aria-label="More Actions">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/dots.png')); ?>"
                                                    alt="More Actions" class="w-5 h-5 object-contain">

                                            </button>


                                            <div id="dropdown-<?php echo e($event->id); ?>"
                                                class="hidden absolute right-0 mt-2 w-36 bg-white border rounded-lg shadow-lg z-50">

                                                <?php if($event->registration_required && $event->registration_status === 'closed'): ?>
                                                    <form
                                                        action="<?php echo e(route('admin.events.open-registration', $event->id)); ?>"
                                                        method="POST">

                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>

                                                        <button type="submit"
                                                            class="block w-full text-left px-4 py-2 text-xs text-green-600 hover:bg-gray-100">

                                                            Open Registration

                                                        </button>

                                                    </form>
                                                <?php endif; ?>


                                                <?php if($event->registration_required && $event->registration_status === 'open'): ?>
                                                    <form
                                                        action="<?php echo e(route('admin.events.close-registration', $event->id)); ?>"
                                                        method="POST">

                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>

                                                        <button type="submit"
                                                            class="block w-full text-left px-4 py-2 text-xs text-orange-600 hover:bg-gray-100">

                                                            Close Registration

                                                        </button>

                                                    </form>
                                                <?php endif; ?>


                                                <button type="button"
                                                    onclick="openEventDetailsModal(
                        <?php echo \Illuminate\Support\Js::from($event->title)->toHtml() ?>,
                        <?php echo \Illuminate\Support\Js::from($event->description)->toHtml() ?>,
                        <?php echo \Illuminate\Support\Js::from($event->poster ? Storage::disk(config('filesystems.default'))->url($event->poster) : '')->toHtml() ?>,
                        <?php echo \Illuminate\Support\Js::from(\Carbon\Carbon::parse($event->event_date)->format('F d, Y'))->toHtml() ?>,
                        <?php echo \Illuminate\Support\Js::from(\Carbon\Carbon::parse($event->event_time)->format('h:i A'))->toHtml() ?>,
                        <?php echo \Illuminate\Support\Js::from($event->venue)->toHtml() ?>,
                        <?php echo \Illuminate\Support\Js::from($event->participantSlots())->toHtml() ?>,
                        <?php echo \Illuminate\Support\Js::from($event->registration_required ? ucfirst($event->registration_status) : 'Open Attendance')->toHtml() ?>,
                        <?php echo \Illuminate\Support\Js::from(ucfirst($event->event_status))->toHtml() ?>
                    )"
                                                    class="block w-full text-left px-4 py-2 text-xs hover:bg-blue-50">

                                                    View Details

                                                </button>


                                                <form action="<?php echo e(route('admin.events.destroy', $event->id)); ?>"
                                                    method="POST"
                                                    onsubmit="return confirm('Archive this event? It can still be restored or permanently deleted later.')">

                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>

                                                    <button type="submit"
                                                        class="block w-full text-left px-4 py-2 text-xs text-red-600 hover:bg-red-50">

                                                        Archive

                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>

                                <td colspan="7" class="py-10 text-center text-gray-500">

                                    No events found.

                                </td>

                            </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>
    function toggleDropdown(eventId) {

        document
            .querySelectorAll('[id^="dropdown-"]')
            .forEach(dropdown => {

                if (dropdown.id !== 'dropdown-' + eventId) {

                    dropdown.classList.add('hidden');

                }

            });

        document
            .getElementById('dropdown-' + eventId)
            .classList.toggle('hidden');

    }

    document.addEventListener('click', function(event) {

        if (!event.target.closest('.relative')) {

            document
                .querySelectorAll('[id^="dropdown-"]')
                .forEach(dropdown => {

                    dropdown.classList.add('hidden');

                });

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/events-table.blade.php ENDPATH**/ ?>