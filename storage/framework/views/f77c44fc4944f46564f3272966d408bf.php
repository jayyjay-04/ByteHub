<?php
    use Illuminate\Support\Facades\Storage;
?>

<div class="bg-white rounded-2xl shadow-md overflow-hidden flex flex-col h-full">

    <?php
        $registration = $event->registrations->first();
    ?>

    <!-- Poster -->

    <!-- Poster -->

    <div class="h-44 bg-gray-100 overflow-hidden flex items-center justify-center">

        <?php if($event->poster): ?>
            <img src="<?php echo e(Storage::disk(config('filesystems.default'))->url($event->poster)); ?>"
                class="w-full h-full object-cover transition duration-300 hover:scale-105">
        <?php else: ?>
            <span class="text-gray-400 text-sm font-medium">

                No Poster

            </span>
        <?php endif; ?>

    </div>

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
                data-id="<?php echo e($event->id); ?>" data-title="<?php echo e($event->title); ?>"
                data-description="<?php echo e(e($event->description)); ?>" data-date="<?php echo e($event->event_date); ?>"
                data-time="<?php echo e($event->event_time); ?>" data-venue="<?php echo e($event->venue); ?>"
                data-poster="<?php echo e($event->poster ? Storage::disk(config('filesystems.default'))->url($event->poster) : ''); ?>"
                data-status="<?php echo e($event->event_status); ?>" data-registration="<?php echo e($event->registration_status); ?>"
                data-required="<?php echo e($event->registration_required); ?>" data-fee="<?php echo e($event->event_fee); ?>"
                data-slots="<?php echo e($event->participantSlots()); ?>"
                data-registered="<?php echo e($registration && $registration->status == 'registered' ? 1 : 0); ?>">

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