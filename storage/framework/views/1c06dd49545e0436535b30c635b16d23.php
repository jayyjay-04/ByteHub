<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 flex-shrink-0">

    <!-- TOTAL EVENTS -->

    <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">

            <img src="<?php echo e(asset('Images/event-mngt-imgs/calendar_.png')); ?>" alt="Calendar" class="w-5 h-5 object-contain">

        </div>

        <div>

            <p class="text-[11px] text-gray-500">

                Total Events

            </p>

            <h2 class="font-bold text-base">

                <?php echo e($totalEvents); ?>


            </h2>

            <p class="text-[10px] text-gray-400">

                All Events

            </p>

        </div>

    </div>

    <!-- UPCOMING EVENTS -->

    <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">

            <img src="<?php echo e(asset('Images/event-mngt-imgs/calendar_.png')); ?>" alt="Calendar"
                class="w-5 h-5 object-contain">

        </div>

        <div>

            <p class="text-[11px] text-gray-500">

                Upcoming Events

            </p>

            <h2 class="font-bold text-base">

                <?php echo e($upcomingEvents); ?>


            </h2>

            <p class="text-[10px] text-gray-400">

                Scheduled

            </p>

        </div>

    </div>

    <!-- PRESENT EVENTS -->

    <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

        <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center flex-shrink-0">

            <img src="<?php echo e(asset('Images/event-mngt-imgs/calendar_.png')); ?>" alt="Calendar"
                class="w-5 h-5 object-contain">

        </div>

        <div>

            <p class="text-[11px] text-gray-500">

                Present Events

            </p>

            <h2 class="font-bold text-base">

                <?php echo e($presentEvents); ?>


            </h2>

            <p class="text-[10px] text-gray-400">

                Ongoing

            </p>

        </div>

    </div>

    <!-- FINISHED EVENTS -->

    <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0">

            <img src="<?php echo e(asset('Images/event-mngt-imgs/calendar_.png')); ?>" alt="Calendar"
                class="w-5 h-5 object-contain">

        </div>

        <div>

            <p class="text-[11px] text-gray-500">

                Finished Events

            </p>

            <h2 class="font-bold text-base">

                <?php echo e($finishedEvents); ?>


            </h2>

            <p class="text-[10px] text-gray-400">

                Completed

            </p>

        </div>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/stats-cards.blade.php ENDPATH**/ ?>