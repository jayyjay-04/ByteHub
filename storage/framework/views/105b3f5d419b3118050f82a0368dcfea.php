<?php
    use Illuminate\Support\Facades\Storage;
?>

<?php $__empty_1 = true; $__currentLoopData = $dueFees->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

    <?php

        $colors = [
            'membership' => [
                'border' => 'border-blue-500',
            ],

            'event' => [
                'border' => 'border-green-500',
            ],

            'merchandise' => [
                'border' => 'border-purple-500',
            ],
        ];

        $style = $colors[$fee->fee_type] ?? [
            'border' => 'border-gray-300',
        ];

        if (!$fee->payment) {
            $status = 'Due Soon';
            $statusClass = 'bg-yellow-100 text-yellow-700';
        } elseif ($fee->payment->payment_status == 'pending') {
            $status = 'In Review';
            $statusClass = 'bg-purple-100 text-purple-700';
        } elseif ($fee->payment->payment_status == 'approved') {
            $status = 'Paid';
            $statusClass = 'bg-green-100 text-green-700';
        } else {
            $status = 'Rejected';
            $statusClass = 'bg-red-100 text-red-700';
        }

    ?>


    <!-- PAYMENT CARD -->

    <div
        class="bg-white rounded-xl sm:rounded-2xl shadow-lg border-b-4 <?php echo e($style['border']); ?>

               p-3.5 sm:p-4
               h-[236px] sm:h-[236px]
               flex flex-col">


        <!-- HEADER -->

        <div class="flex justify-between items-start gap-2 sm:gap-2.5 min-h-[54px] sm:min-h-[54px]">

            <div class="flex gap-2 sm:gap-2.5 flex-1 min-w-0">


                <!-- ICON -->

                <div class="flex h-8 w-8 sm:h-8 sm:w-8 shrink-0 items-center justify-center">

                    <?php if($fee->fee_type == 'membership'): ?>
                        <img src="<?php echo e(asset('Images/Member-Side/Fees/membership_ic.png')); ?>" alt="Membership"
                            class="h-8 w-8 object-contain">
                    <?php elseif($fee->fee_type == 'event'): ?>
                        <img src="<?php echo e(asset('Images/Member-Side/Fees/events_ic.png')); ?>" alt="Event"
                            class="h-8 w-8 object-contain">
                    <?php else: ?>
                        <img src="<?php echo e(asset('Images/Member-Side/Fees/merch_ic.png')); ?>" alt="Merchandise"
                            class="h-8 w-8 object-contain">
                    <?php endif; ?>

                </div>


                <!-- TITLE -->

                <div class="min-w-0">

                    <h3
                        class="font-semibold text-[15px] text-gray-900
                               line-clamp-2 break-words leading-tight">

                        <?php echo e($fee->title); ?>


                    </h3>


                    <p
                        class="mt-0.5 text-[9px] text-gray-500
                               line-clamp-2 h-6 leading-tight">

                        <?php echo e(Str::limit($fee->description, 45)); ?>


                    </p>

                </div>

            </div>


            <!-- STATUS -->

            <span
                class="shrink-0 whitespace-nowrap
           px-1.5 py-0.5
           rounded-full
           text-[10px]
           leading-none
           font-medium
           <?php echo e($statusClass); ?>">

                <?php echo e($status); ?>


            </span>

        </div>


        <!-- AMOUNT -->

        <div class="mt-3 h-[54px]">

            <p class="text-[23px] font-bold leading-none">

                ₱ <?php echo e(number_format($fee->amount, 2)); ?>


            </p>


            <div class="flex items-center gap-1.5 mt-1.5 text-[9px] text-gray-500">

                <img src="<?php echo e(asset('Images/Member-Side/Fees/due_Date.png')); ?>" alt="Due Date"
                    class="w-3 h-3 object-contain">

                <span>

                    <?php echo e($fee->due_date->format('F d, Y')); ?>


                </span>

            </div>

        </div>


        <!-- BUTTON -->

        <div class="mt-auto pt-3">

            <?php if(!$fee->payment): ?>
                <button type="button"
                    onclick='openPaymentModal(
                        <?php echo e($fee->id); ?>,
                        <?php echo json_encode($fee->title, 15, 512) ?>,
                        <?php echo json_encode($fee->description, 15, 512) ?>,
                        <?php echo json_encode($fee->fee_type, 15, 512) ?>,
                        <?php echo json_encode(number_format($fee->amount, 2), 512) ?>,
                        <?php echo json_encode($fee->due_date->format('F d, Y'), 512) ?>,
                        <?php echo json_encode(route('member.fees.submit', $fee->id), 512) ?>
                    )'
                    class="w-full rounded-md
                           bg-[#123f5e]
                           py-2
                           text-[10px]
                           font-semibold
                           text-white
                           hover:bg-[#0f3650]
                           transition">

                    Pay Now

                </button>
            <?php elseif($fee->payment->payment_status === 'pending'): ?>
                <div class="flex flex-col items-center">

                    <button disabled
                        class="w-full rounded-md
                               bg-yellow-100
                               py-2
                               text-[10px]
                               font-semibold
                               text-yellow-700
                               cursor-not-allowed">

                        Pending

                    </button>


                    <?php if($fee->payment->proof_of_payment): ?>
                        <?php
                            $receiptUrl = Storage::disk(config('filesystems.default'))->url(
                                $fee->payment->proof_of_payment,
                            );
                        ?>

                        <button type="button" onclick='openReceiptModal(<?php echo json_encode($receiptUrl, 15, 512) ?>)'
                            class="mt-1.5
               text-[9px]
               font-medium
               text-[#123f5e]
               hover:underline">

                            View Submission

                        </button>
                    <?php endif; ?>

                </div>
            <?php elseif($fee->payment->payment_status == 'approved'): ?>
                <button disabled
                    class="w-full rounded-md
                           bg-gray-200
                           py-2
                           text-[10px]
                           font-semibold
                           text-gray-700">

                    Paid

                </button>
            <?php else: ?>
                <button type="button"
                    onclick='openPaymentModal(
                        <?php echo e($fee->id); ?>,
                        <?php echo json_encode($fee->title, 15, 512) ?>,
                        <?php echo json_encode($fee->description, 15, 512) ?>,
                        <?php echo json_encode($fee->fee_type, 15, 512) ?>,
                        <?php echo json_encode(number_format($fee->amount, 2), 512) ?>,
                        <?php echo json_encode($fee->due_date->format('F d, Y'), 512) ?>,
                        <?php echo json_encode(route('member.fees.submit', $fee), 512) ?>
                    )'
                    class="w-full rounded-md
                           bg-[#123f5e]
                           py-2
                           text-[10px]
                           font-semibold
                           text-white
                           hover:bg-[#0f3650]
                           transition">

                    Pay Now

                </button>
            <?php endif; ?>

        </div>

    </div>


<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

    <!-- EMPTY STATE -->

    <div
        class="col-span-3
               rounded-xl
               border border-dashed
               bg-white
               py-10
               text-center">

        <h3 class="text-base font-semibold text-gray-700">

            No Due Payments

        </h3>

        <p class="mt-2 text-xs text-gray-500">

            There are currently no active fees.

        </p>

    </div>

<?php endif; ?>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/partials/due-payments.blade.php ENDPATH**/ ?>