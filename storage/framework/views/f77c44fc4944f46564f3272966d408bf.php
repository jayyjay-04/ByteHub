<?php
    use Illuminate\Support\Facades\Storage;
?>

<div class="bg-white rounded-2xl shadow-md overflow-hidden flex flex-col h-full">

    <?php
        $registration = $event->registrations->first();

        $eventData = [
            'data-id' => $event->id,
            'data-title' => $event->title,
            'data-description' => e($event->description),
            'data-date' => $event->event_date,
            'data-time' => $event->event_time,
            'data-venue' => $event->venue,
            'data-poster' => $event->poster ? Storage::disk(config('filesystems.default'))->url($event->poster) : '',
            'data-status' => $event->event_status,
            'data-registration' => $event->registration_status,
            'data-required' => $event->registration_required,
            'data-fee' => $event->event_fee,
            'data-registration-fee-deadline' => $event->registration_fee_deadline,
            'data-slots' => $event->participantSlots(),
            'data-registered' => $registration && $registration->status == 'registered' ? 1 : 0,
        ];
    ?>


    <!-- Poster -->

    <button type="button"
        class="readMoreBtn block w-full h-44 bg-gray-100 overflow-hidden flex items-center justify-center cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#123f5e] focus:ring-inset"
        <?php $__currentLoopData = $eventData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attribute => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo e($attribute); ?>="<?php echo e($value); ?>" <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>>

        <?php if($event->poster): ?>
            <img src="<?php echo e(Storage::disk(config('filesystems.default'))->url($event->poster)); ?>" alt="<?php echo e($event->title); ?>"
                class="w-full h-full object-cover transition duration-300 hover:scale-105">
        <?php else: ?>
            <span class="text-gray-400 text-sm font-medium">
                No Poster
            </span>
        <?php endif; ?>

    </button>


    <!-- Content -->

    <div class="px-3 py-4 flex flex-col flex-1">

        <h2 class="text-[15px] font-semibold text-gray-900 leading-tight line-clamp-2">

            <?php echo e($event->title); ?>


        </h2>


        <p class="mt-2 text-[12px] text-gray-600 leading-5 line-clamp-2 flex-1">

            <?php echo e($event->description); ?>


        </p>


        <div class="mt-4 flex justify-end">

            <button type="button"
                class="readMoreBtn inline-flex items-center gap-1 bg-[#123f5e] hover:bg-[#0f3650] text-white text-[10px] px-2.5 py-1 rounded-md transition"
                <?php $__currentLoopData = $eventData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attribute => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($attribute); ?>="<?php echo e($value); ?>" <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>>

                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14 3h7v7m0-7L10 14m-4-7H3v14h14v-3" />

                </svg>

                Read More

            </button>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/events/partials/event-card.blade.php ENDPATH**/ ?>