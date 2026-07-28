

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
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 transition hover:bg-gray-100">

                <img src="<?php echo e(asset('Images/Member-Side/Fees/left_arrow_B.png')); ?>" alt="Back"
                    class="h-4 w-4 object-contain">

                <span>

                    Back to Payment Center

                </span>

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

                    <img src="<?php echo e(asset('Images/Member-Side/Forums/search.png')); ?>" alt="Search"
                        class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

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

                            <div class="flex h-10 w-10 items-center justify-center">

                                <?php if($payment->fee_type == 'membership'): ?>
                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/membership_ic.png')); ?>" alt="Membership"
                                        class="h-10 w-10 object-contain">
                                <?php elseif($payment->fee_type == 'event'): ?>
                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/events_ic.png')); ?>" alt="Event"
                                        class="h-10 w-10 object-contain">
                                <?php else: ?>
                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/merch_ic.png')); ?>" alt="Merchandise"
                                        class="h-10 w-10 object-contain">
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
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-1 text-[10px] font-medium text-green-700">

                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/validated.png')); ?>" alt="Validated"
                                        class="h-3.5 w-3.5 object-contain">

                                    Validated

                                </span>
                            <?php elseif($payment->payment_status === 'rejected'): ?>
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-1 text-[10px] font-medium text-red-700">

                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/verified.png')); ?>" alt="Rejected"
                                        class="h-3.5 w-3.5 object-contain">

                                    Rejected

                                </span>
                            <?php else: ?>
                                <span class="rounded bg-yellow-100 px-2 py-1 text-[10px] text-yellow-700">

                                    Pending

                                </span>
                            <?php endif; ?>


                        </div>




                        <!-- RECEIPT -->


                        <div class="w-38 text-right">


                            <button onclick="openReceiptModal('<?php echo e(asset('storage/' . $payment->proof_of_payment)); ?>')"
                                class="inline-flex items-center gap-2 text-xs text-blue-700 hover:underline">

                                <img src="<?php echo e(asset('Images/Member-Side/Fees/document.png')); ?>" alt="Document"
                                    class="h-4 w-4 object-contain">

                                <span>

                                    View Receipt

                                </span>

                                <img src="<?php echo e(asset('Images/Member-Side/Fees/arrow_right_B.png')); ?>" alt="Arrow"
                                    class="h-4 w-4 object-contain">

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

                <button type="button" onclick="closeReceiptModal()"
                    class="text-3xl leading-none text-gray-500 transition hover:text-red-500">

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