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

                                    <div class="flex items-center justify-center gap-2">

                                        <!-- View Participants -->

                                        <button
                                            onclick="openParticipantsModal(

            <?php echo e($event->id); ?>,

            '<?php echo e($event->title); ?>',

            '<?php echo e(\Carbon\Carbon::parse($event->event_date)->format('F d, Y')); ?>',

            '<?php echo e($event->isFreeEvent() ? 'Free Event' : '₱' . $event->event_fee); ?>',

            '<?php echo e($event->participantSlots()); ?>'

        )"
                                            class="w-8 h-8 rounded-lg hover:bg-blue-50 transition flex items-center justify-center"
                                            title="View Participants">

                                            <img src="<?php echo e(asset('Images/event-mngt-imgs/group.png')); ?>"
                                                alt="Participants" class="w-5 h-5 object-contain">

                                        </button>

                                        <!-- Edit Event -->

                                        <?php if($event->event_status !== 'finished'): ?>
                                            <button
                                                onclick="openEditModal(
                                            

                '<?php echo e($event->id); ?>',

                <?php echo \Illuminate\Support\Js::from($event->title)->toHtml() ?>,

                <?php echo \Illuminate\Support\Js::from($event->description)->toHtml() ?>,

                <?php echo \Illuminate\Support\Js::from($event->venue)->toHtml() ?>,

                '<?php echo e($event->event_date); ?>',

                '<?php echo e($event->event_time); ?>',

                '<?php echo e($event->registration_required); ?>',

                '<?php echo e($event->event_fee); ?>',

                '<?php echo e($event->max_participants); ?>',

                '<?php echo e($event->registration_deadline); ?>',

                '<?php echo e($event->poster ? Storage::disk(config('filesystems.default'))->url($event->poster) : ''); ?>'

            )"
                                                class="w-8 h-8 rounded-lg hover:bg-green-50 transition flex items-center justify-center"
                                                title="Edit Event">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/pencil.png')); ?>"
                                                    alt="Edit" class="w-5 h-5 object-contain">

                                            </button>
                                        <?php else: ?>
                                            <button disabled
                                                class="w-8 h-8 rounded-lg bg-gray-50 cursor-not-allowed flex items-center justify-center opacity-50"
                                                title="Finished events cannot be edited">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/pencil.png')); ?>"
                                                    alt="Edit" class="w-5 h-5 object-contain opacity-40">

                                            </button>
                                        <?php endif; ?>

                                        <!-- QR -->

                                        <?php if($event->event_status === 'present'): ?>
                                            <button
                                                onclick="openQrScannerModal(

                '<?php echo e($event->id); ?>',

                '<?php echo e($event->title); ?>'

            )"
                                                class="w-8 h-8 rounded-lg hover:bg-yellow-50 transition flex items-center justify-center"
                                                title="Scan Attendance">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/scanner.png')); ?>"
                                                    alt="Scanner" class="w-5 h-5 object-contain">

                                            </button>
                                        <?php else: ?>
                                            <button disabled
                                                class="w-8 h-8 rounded-lg bg-gray-50 cursor-not-allowed flex items-center justify-center opacity-50"
                                                title="Attendance only available when event is on-going">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/scanner.png')); ?>"
                                                    alt="Scanner" class="w-5 h-5 object-contain opacity-40">

                                            </button>
                                        <?php endif; ?>

                                        <!-- MORE -->

                                        <div class="relative">

                                            <button onclick="toggleDropdown('<?php echo e($event->id); ?>')"
                                                class="w-7 h-7 flex items-center justify-center text-sm"
                                                title="More Actions">

                                                <img src="<?php echo e(asset('Images/event-mngt-imgs/dots.png')); ?>"
                                                    alt="More" class="w-5 h-5 object-contain">

                                            </button>

                                            <div id="dropdown-<?php echo e($event->id); ?>"
                                                class="hidden absolute right-0 mt-2 w-36 bg-white border rounded-lg shadow-lg z-50">


                                                <form action="<?php echo e(route('admin.events.destroy', $event->id)); ?>"
                                                    method="POST"
                                                    onsubmit="return confirm('Archive this event? It can still be restored or permanently deleted later.')">

                                                    <?php echo csrf_field(); ?>

                                                    <?php echo method_field('DELETE'); ?>

                                                    <?php if($event->registration_required && $event->registration_status === 'closed'): ?>
                                                        <form
                                                            action="<?php echo e(route('admin.events.open-registration', $event->id)); ?>"
                                                            method="POST">

                                                            <?php echo csrf_field(); ?>

                                                            <?php echo method_field('PATCH'); ?>

                                                            <button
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

                                                            <button
                                                                class="block w-full text-left px-4 py-2 text-xs text-orange-600 hover:bg-gray-100">

                                                                Close Registration

                                                            </button>

                                                        </form>
                                                    <?php endif; ?>

                                                    <button type="submit"
                                                        class="block w-full text-left px-4 py-2 text-xs text-red-600 hover:bg-gray-100 w-full">

                                                        Archive

                                                    </button>

                                                </form>

                                                <button
                                                    onclick="openEventDetailsModal(

                    '<?php echo e($event->title); ?>',

                    <?php echo \Illuminate\Support\Js::from($event->description)->toHtml() ?>,

                    '<?php echo e($event->poster ? Storage::disk(config('filesystems.default'))->url($event->poster) : ''); ?>',

                    '<?php echo e(\Carbon\Carbon::parse($event->event_date)->format('F d, Y')); ?>',

                    '<?php echo e(\Carbon\Carbon::parse($event->event_time)->format('h:i A')); ?>',

                    '<?php echo e($event->venue); ?>',

                    '<?php echo e($event->participantSlots()); ?>',

                    '<?php echo e($event->registration_required ? ucfirst($event->registration_status) : 'Open Attendance'); ?>',

                    '<?php echo e(ucfirst($event->event_status)); ?>'

                )"
                                                    class="block w-full text-left px-4 py-2 text-xs hover:bg-blue-50">

                                                    View Details

                                                </button>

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