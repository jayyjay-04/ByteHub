<div class="relative">

    <!-- Previous Button -->

    <button id="prevEvents"
        class="hidden absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white shadow-md hover:bg-gray-100 transition flex items-center justify-center">

        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#123f5e]" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">

            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />

        </svg>

    </button>

    <!-- Next Button -->

    <button id="nextEvents"
        class="hidden absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white shadow-md hover:bg-gray-100 transition flex items-center justify-center">

        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#123f5e]" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">

            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />

        </svg>

    </button>

    <!-- Slider -->

    <div class="overflow-hidden">

        <div id="eventsSlider" class="flex transition-transform duration-500 ease-in-out">

            <?php $__currentLoopData = $posts->chunk(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="min-w-full">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        <?php $__currentLoopData = $page; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('member.events.partials.event-card', [
                                'event' => $event,
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>

    <!-- Dots -->

    <div id="eventDots" class="flex justify-center items-center gap-3 mt-10">

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/events/partials/event-carousel.blade.php ENDPATH**/ ?>