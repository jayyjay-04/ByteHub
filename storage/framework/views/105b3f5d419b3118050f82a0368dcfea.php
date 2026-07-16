<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

    <?php $__empty_1 = true; $__currentLoopData = $dueFees->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php

            $colors = [
                'membership' => [
                    'icon' => 'bg-blue-100 text-blue-600',
                    'border' => 'border-blue-500',
                ],

                'event' => [
                    'icon' => 'bg-green-100 text-green-600',
                    'border' => 'border-green-500',
                ],

                'merchandise' => [
                    'icon' => 'bg-purple-100 text-purple-600',
                    'border' => 'border-purple-500',
                ],
            ];

            $style = $colors[$fee->fee_type] ?? [
                'icon' => 'bg-gray-100 text-gray-600',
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

        <div class="bg-white rounded-2xl shadow-md border-b-4 <?php echo e($style['border']); ?> p-5 h-[320px] flex flex-col">

            <!-- Header -->

            <div class="flex justify-between items-start gap-3 min-h-[72px]">

                <div class="flex gap-3 flex-1 min-w-0">

                    <div class="w-11 h-11 rounded-full <?php echo e($style['icon']); ?> flex items-center justify-center">

                        <?php if($fee->fee_type == 'membership'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5.121 17.804A9 9 0 1118.88 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                            </svg>
                        <?php elseif($fee->fee_type == 'event'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                            </svg>
                        <?php else: ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 12V7a2 2 0 00-2-2h-3l-2-2H9L7 5H4a2 2 0 00-2 2v5" />

                            </svg>
                        <?php endif; ?>

                    </div>

                    <div>

                        <h3 class="font-semibold text-[17px] text-gray-900 line-clamp-2 break-words">

                            <?php echo e($fee->title); ?>


                        </h3>

                        <p class="mt-1 text-xs text-gray-500 line-clamp-2 h-8">

                            <?php echo e(Str::limit($fee->description, 45)); ?>


                        </p>

                    </div>

                </div>

                <span
                    class="shrink-0 whitespace-nowrap px-2.5 py-1 rounded-full text-[10px] font-medium <?php echo e($statusClass); ?>">

                    <?php echo e($status); ?>


                </span>

            </div>

            <!-- Amount -->

            <div class="mt-5 h-[72px]">

                <p class="text-3xl font-bold">

                    ₱ <?php echo e(number_format($fee->amount, 2)); ?>


                </p>

                <div class="flex items-center gap-2 mt-2 text-xs text-gray-500">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3M5 11h14M5 5h14v16H5z" />

                    </svg>

                    <?php echo e($fee->due_date->format('F d, Y')); ?>


                </div>

            </div>

            <!-- Button -->

            <div class="mt-auto pt-5">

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
                        class="w-full rounded-lg bg-[#123f5e] py-3 text-sm font-semibold text-white hover:bg-[#0f3650]">

                        Pay Now

                    </button>
                <?php elseif($fee->payment->payment_status === 'pending'): ?>
                    <div class="flex flex-col items-center">

                        <button disabled
                            class="w-full rounded-lg bg-yellow-100 py-3 text-sm font-semibold text-yellow-700 cursor-not-allowed">

                            Pending

                        </button>

                        <?php if($fee->payment->proof_of_payment): ?>
                            <button type="button"
                                onclick="openReceiptModal('<?php echo e(asset('storage/' . $fee->payment->proof_of_payment)); ?>')"
                                class="mt-2 text-xs font-medium text-[#123f5e] hover:underline">

                                View Submission

                            </button>
                        <?php endif; ?>

                    </div>
                <?php elseif($fee->payment->payment_status == 'approved'): ?>
                    <button disabled class="w-full rounded-lg bg-gray-200 py-3 text-sm font-semibold text-gray-700">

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
                        class="w-full rounded-lg bg-[#123f5e] py-3 text-sm font-semibold text-white hover:bg-[#0f3650]">

                        Pay Now

                    </button>
                <?php endif; ?>

            </div>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <div class="col-span-3 rounded-2xl border border-dashed bg-white py-14 text-center">

            <h3 class="text-lg font-semibold text-gray-700">

                No Due Payments

            </h3>

            <p class="mt-2 text-sm text-gray-500">

                There are currently no active fees.

            </p>

        </div>
    <?php endif; ?>



</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/partials/due-payments.blade.php ENDPATH**/ ?>