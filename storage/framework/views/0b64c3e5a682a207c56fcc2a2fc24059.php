

<?php $__env->startSection('title', 'Payment History'); ?>

<?php $__env->startSection('content'); ?>

    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-2">


        <!-- HEADER -->

        <div class="flex-shrink-0 flex items-center justify-between">


            <div>


                <div class="mb-1 text-xs text-gray-500">

                    Payment Center

                    <span class="mx-2">
                        >
                    </span>

                    Payment History

                </div>


                <h1 class="text-2xl font-bold text-gray-900">

                    Payment History

                </h1>


                <p class="mt-1 text-sm text-gray-500">

                    View your validated payments and their details.

                </p>


            </div>



            <a href="<?php echo e(route('member.fees.index')); ?>"
                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">

                Back to Payment Center

            </a>


        </div>




        <form method="GET" class="rounded-2xl border border-gray-200 bg-white px-6 py-4 shadow-sm">

            <div class="flex items-center justify-between">

                <!-- Tabs -->

                <div class="flex items-center gap-14">

                    <button type="submit" name="status" value="all"
                        class="relative pb-3 text-base transition
                <?php echo e(request('status', 'all') == 'all'
                    ? 'font-semibold text-[#123f5e]'
                    : 'font-normal text-gray-500 hover:text-[#123f5e]'); ?>">

                        All

                        <?php if(request('status', 'all') == 'all'): ?>
                            <span class="absolute left-0 -bottom-4 h-[3px] w-full rounded-full bg-[#123f5e]"></span>
                        <?php endif; ?>

                    </button>

                    <button type="submit" name="status" value="approved"
                        class="relative pb-3 text-base transition
                <?php echo e(request('status') == 'approved'
                    ? 'font-semibold text-[#123f5e]'
                    : 'font-normal text-gray-500 hover:text-[#123f5e]'); ?>">

                        Validated

                        <?php if(request('status') == 'approved'): ?>
                            <span class="absolute left-0 -bottom-4 h-[3px] w-full rounded-full bg-[#123f5e]"></span>
                        <?php endif; ?>

                    </button>

                    <button type="submit" name="status" value="rejected"
                        class="relative pb-3 text-base transition
                <?php echo e(request('status') == 'rejected'
                    ? 'font-semibold text-[#123f5e]'
                    : 'font-normal text-gray-500 hover:text-[#123f5e]'); ?>">

                        Rejected

                        <?php if(request('status') == 'rejected'): ?>
                            <span class="absolute left-0 -bottom-4 h-[3px] w-full rounded-full bg-[#123f5e]"></span>
                        <?php endif; ?>

                    </button>

                </div>

                <!-- Search -->

                <div class="relative w-64">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />

                    </svg>

                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search Payment..."
                        onchange="this.form.submit()"
                        class="h-11 w-full rounded-lg border border-gray-300 pl-11 pr-4 text-sm focus:border-[#123f5e] focus:outline-none">

                </div>

            </div>

        </form>




        <p class="flex-shrink-0 text-xs text-gray-500">

            <?php echo e($paymentHistory->count()); ?> results found

        </p>




        <!-- HISTORY LIST -->


        <div class="space-y-3">


            <?php $__empty_1 = true; $__currentLoopData = $paymentHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php

                    $border = match ($payment->fee_type) {
                        'membership' => 'border-blue-500',

                        'event' => 'border-green-500',

                        'merchandise' => 'border-purple-500',

                        default => 'border-gray-400',
                    };

                ?>



                <div class="rounded-xl border-l-4 <?php echo e($border); ?> bg-white p-4 shadow-sm">


                    <div class="flex items-center">


                        <!-- DESCRIPTION -->


                        <div class="flex flex-1 items-center gap-3">


                            <div
                                class="h-10 w-10 rounded-full flex items-center justify-center

                            <?php if($payment->fee_type == 'membership'): ?> bg-blue-100 text-blue-600
                            <?php elseif($payment->fee_type == 'event'): ?>
                                bg-green-100 text-green-600
                            <?php else: ?>
                                bg-purple-100 text-purple-600 <?php endif; ?>
                        ">


                                <?php if($payment->fee_type == 'membership'): ?>
                                    👤
                                <?php elseif($payment->fee_type == 'event'): ?>
                                    ▣
                                <?php else: ?>
                                    ◇
                                <?php endif; ?>


                            </div>



                            <div>


                                <h3 class="text-sm font-semibold text-gray-900">

                                    <?php echo e(ucfirst($payment->fee_type)); ?> Fee

                                </h3>


                                <p class="text-xs text-gray-500">

                                    <?php echo e($payment->payment_title); ?>


                                </p>


                            </div>


                        </div>




                        <!-- DATE -->


                        <div class="w-40">


                            <p class="text-xs text-gray-400">

                                Date

                            </p>


                            <p class="text-xs text-gray-700">

                                <?php echo e($payment->created_at->format('F d, Y')); ?>


                            </p>


                            <p class="text-[10px] text-gray-400">

                                <?php echo e($payment->created_at->format('h:i A')); ?>


                            </p>


                        </div>




                        <!-- AMOUNT -->


                        <div class="w-28">


                            <p class="text-sm font-bold">

                                ₱<?php echo e(number_format($payment->amount, 2)); ?>


                            </p>


                        </div>




                        <!-- STATUS -->


                        <div class="w-32">


                            <?php if($payment->payment_status === 'approved'): ?>
                                <span class="rounded bg-green-100 px-2 py-1 text-[10px] text-green-700">

                                    Validated

                                </span>
                            <?php elseif($payment->payment_status === 'rejected'): ?>
                                <span class="rounded bg-red-100 px-2 py-1 text-[10px] text-red-700">

                                    Rejected

                                </span>
                            <?php else: ?>
                                <span class="rounded bg-yellow-100 px-2 py-1 text-[10px] text-yellow-700">

                                    Pending

                                </span>
                            <?php endif; ?>


                        </div>




                        <!-- RECEIPT -->


                        <div class="w-28 text-right">


                            <button onclick="openReceiptModal('<?php echo e(asset('storage/' . $payment->proof_of_payment)); ?>')"
                                class="text-xs text-blue-700 hover:underline">


                                View Receipt

                            </button>


                        </div>


                    </div>


                </div>



            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>


                <div class="rounded-xl border border-dashed bg-white py-10 text-center text-sm text-gray-500">

                    No payment history found.

                </div>
            <?php endif; ?>

        </div>

    </div>

    <!-- Receipt Modal -->

    <div id="receiptModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">

        <div class="w-full max-w-lg rounded-xl bg-white p-5 shadow-xl">

            <div class="flex items-center justify-between mb-4">

                <h2 class="text-lg font-semibold">

                    Payment Submission

                </h2>

                <button type="button" onclick="closeReceiptModal()" class="text-2xl text-gray-500 hover:text-red-500">

                    ×

                </button>

            </div>

            <img id="receiptImage" src="" class="w-full max-h-[500px] object-contain rounded-lg">

        </div>

    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            function openReceiptModal(image) {

                const receiptImage = document.getElementById('receiptImage');
                const receiptModal = document.getElementById('receiptModal');

                if (!receiptImage || !receiptModal) {
                    return;
                }

                receiptImage.src = image;

                receiptModal.classList.remove('hidden');
                receiptModal.classList.add('flex');

            }

            function closeReceiptModal() {

                const receiptModal = document.getElementById('receiptModal');

                if (!receiptModal) {
                    return;
                }

                receiptModal.classList.remove('flex');
                receiptModal.classList.add('hidden');

            }

            document.addEventListener('click', function(event) {

                const receiptModal = document.getElementById('receiptModal');

                if (event.target === receiptModal) {

                    closeReceiptModal();

                }

            });

            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    closeReceiptModal();

                }

            });
        </script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/history.blade.php ENDPATH**/ ?>