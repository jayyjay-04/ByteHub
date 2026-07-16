

<?php $__env->startSection('title', 'Payment Center'); ?>

<?php $__env->startSection('content'); ?>

    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-2">


        <!-- BANNER -->

        <div class="flex-shrink-0 relative overflow-hidden rounded-xl bg-[#123f5e] text-white shadow-lg">

            <div class="px-8 py-6">

                <h1 class="text-2xl font-bold">

                    Payment Center

                </h1>

                <p class="mt-2 text-sm text-white/80">

                    Manage your fee payments and track transaction status.

                </p>

            </div>

        </div>




        <!-- DUE PAYMENTS -->


        <div class="flex-shrink-0">


            <div class="mb-4 flex items-center justify-between">


                <h2 class="text-xl font-bold text-gray-900">

                    Due Payments

                </h2>



                <a href="<?php echo e(route('member.fees.due')); ?>"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-[#2563eb] hover:underline transition">

                    View All Due Payments

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />

                    </svg>

                </a>


            </div>



            <?php echo $__env->make('member.fees.partials.due-payments', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


        </div>





        <!-- PAYMENT HISTORY -->


        <div class="flex-shrink-0">


            <?php echo $__env->make('member.fees.partials.payment-history', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


        </div>



    </div>



    <?php echo $__env->make('member.fees.partials.payment-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php $__env->stopSection(); ?>



<?php $__env->startPush('scripts'); ?>
    <?php echo $__env->make('member.fees.scripts.payment-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/index.blade.php ENDPATH**/ ?>