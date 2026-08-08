<?php
    use Illuminate\Support\Facades\Storage;
?>



<?php $__env->startSection('title', 'Payment History'); ?>

<?php $__env->startSection('content'); ?>

    <div class="h-[calc(100vh-120px)] flex flex-col gap-3 sm:gap-4 overflow-y-auto overflow-x-hidden pr-1 sm:pr-2">

        <!-- HEADER -->

        <div class="flex-shrink-0 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div class="min-w-0">

                <!-- BREADCRUMB -->

                <div class="mb-1 text-[9px] sm:text-xs text-gray-500">

                    Payment Center

                    <span class="mx-1 sm:mx-2">
                        >
                    </span>

                    Payment History

                </div>


                <!-- TITLE -->

                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">

                    Payment History

                </h1>


                <p class="mt-1 text-[9px] sm:text-sm text-gray-500">

                    View your validated payments and their details.

                </p>

            </div>


            <!-- BACK BUTTON -->

            <a href="<?php echo e(route('member.fees.index')); ?>"
                class="inline-flex w-fit items-center gap-1.5 sm:gap-2
                       rounded-lg
                       border border-gray-300
                       bg-white
                       px-2.5 py-1.5 sm:px-4 sm:py-2
                       text-[9px] sm:text-sm
                       text-gray-700
                       transition
                       hover:bg-gray-100">

                <img src="<?php echo e(asset('Images/Member-Side/Fees/left_arrow_B.png')); ?>" alt="Back"
                    class="h-3 w-3 sm:h-4 sm:w-4 object-contain">

                <span>
                    Back to Payment Center
                </span>

            </a>

        </div>


        <!-- FILTERS -->

        <form method="GET"
            class="flex-shrink-0 rounded-xl sm:rounded-2xl border border-gray-200 bg-white px-3 py-3 sm:px-6 sm:py-4 shadow-sm">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <!-- TABS -->

                <div
                    class="flex items-center justify-between sm:justify-start gap-5 sm:gap-14 border-b sm:border-0 border-gray-100">

                    <!-- ALL -->

                    <button type="submit" name="status" value="all"
                        class="relative pb-2 sm:pb-3 text-[10px] sm:text-base transition
                        <?php echo e(request('status', 'all') == 'all'
                            ? 'font-semibold text-[#123f5e]'
                            : 'font-normal text-gray-500 hover:text-[#123f5e]'); ?>">

                        All

                        <?php if(request('status', 'all') == 'all'): ?>
                            <span
                                class="absolute left-0 -bottom-[1px] sm:-bottom-4 h-[2px] sm:h-[3px] w-full rounded-full bg-[#123f5e]">
                            </span>
                        <?php endif; ?>

                    </button>


                    <!-- VALIDATED -->

                    <button type="submit" name="status" value="approved"
                        class="relative pb-2 sm:pb-3 text-[10px] sm:text-base transition
                        <?php echo e(request('status') == 'approved'
                            ? 'font-semibold text-[#123f5e]'
                            : 'font-normal text-gray-500 hover:text-[#123f5e]'); ?>">

                        Validated

                        <?php if(request('status') == 'approved'): ?>
                            <span
                                class="absolute left-0 -bottom-[1px] sm:-bottom-4 h-[2px] sm:h-[3px] w-full rounded-full bg-[#123f5e]">
                            </span>
                        <?php endif; ?>

                    </button>


                    <!-- REJECTED -->

                    <button type="submit" name="status" value="rejected"
                        class="relative pb-2 sm:pb-3 text-[10px] sm:text-base transition
                        <?php echo e(request('status') == 'rejected'
                            ? 'font-semibold text-[#123f5e]'
                            : 'font-normal text-gray-500 hover:text-[#123f5e]'); ?>">

                        Rejected

                        <?php if(request('status') == 'rejected'): ?>
                            <span
                                class="absolute left-0 -bottom-[1px] sm:-bottom-4 h-[2px] sm:h-[3px] w-full rounded-full bg-[#123f5e]">
                            </span>
                        <?php endif; ?>

                    </button>

                </div>


                <!-- SEARCH -->

                <div class="relative w-full sm:w-64">

                    <img src="<?php echo e(asset('Images/Member-Side/Forums/search.png')); ?>" alt="Search"
                        class="absolute left-2.5 sm:left-3 top-1/2
                               h-4 w-4 sm:h-5 sm:w-5
                               -translate-y-1/2
                               object-contain">

                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search Payment..."
                        onchange="this.form.submit()"
                        class="h-9 sm:h-11 w-full
                               rounded-lg
                               border border-gray-300
                               pl-9 sm:pl-11
                               pr-3 sm:pr-4
                               text-[10px] sm:text-sm
                               focus:border-[#123f5e]
                               focus:outline-none">

                </div>

            </div>

        </form>


        <!-- RESULT COUNT -->

        <p class="flex-shrink-0 text-[9px] sm:text-xs text-gray-500">

            <?php echo e($paymentHistory->count()); ?> results found

        </p>


        <!-- HISTORY LIST -->

        <div class="space-y-2 sm:space-y-3">

            <?php $__empty_1 = true; $__currentLoopData = $paymentHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php

                    $border = match ($payment->fee_type) {
                        'membership' => 'border-blue-500',
                        'event' => 'border-green-500',
                        'merchandise' => 'border-purple-500',
                        default => 'border-gray-400',
                    };

                ?>


                <!-- PAYMENT ROW -->

                <div
                    class="rounded-lg sm:rounded-xl
                           border-l-4 <?php echo e($border); ?>

                           bg-white
                           p-2.5 sm:p-4
                           shadow-sm">


                    <!-- DESKTOP / MOBILE ROW -->

                    <div class="flex items-center gap-2 sm:gap-0">


                        <!-- DESCRIPTION -->

                        <div class="flex min-w-0 flex-1 items-center gap-2 sm:gap-3">

                            <div class="flex h-8 w-8 sm:h-10 sm:w-10 shrink-0 items-center justify-center">

                                <?php if($payment->fee_type == 'membership'): ?>
                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/membership_ic.png')); ?>" alt="Membership"
                                        class="h-8 w-8 sm:h-10 sm:w-10 object-contain">
                                <?php elseif($payment->fee_type == 'event'): ?>
                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/events_ic.png')); ?>" alt="Event"
                                        class="h-8 w-8 sm:h-10 sm:w-10 object-contain">
                                <?php else: ?>
                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/merch_ic.png')); ?>" alt="Merchandise"
                                        class="h-8 w-8 sm:h-10 sm:w-10 object-contain">
                                <?php endif; ?>

                            </div>


                            <div class="min-w-0">

                                <h3 class="truncate text-[9px] sm:text-sm font-semibold text-gray-900">

                                    <?php echo e(ucfirst($payment->fee_type)); ?> Fee

                                </h3>

                                <p class="truncate text-[7px] sm:text-xs text-gray-500">

                                    <?php echo e($payment->payment_title); ?>


                                </p>

                            </div>

                        </div>


                        <!-- DATE -->

                        <div class="hidden sm:block w-40 shrink-0">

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


                        <!-- MOBILE DATE -->

                        <div class="w-[58px] sm:hidden shrink-0">

                            <p class="text-[7px] text-gray-400">
                                Date
                            </p>

                            <p class="truncate text-[7px] text-gray-700">

                                <?php echo e($payment->created_at->format('M d, Y')); ?>


                            </p>

                            <p class="text-[6px] text-gray-400">

                                <?php echo e($payment->created_at->format('h:i A')); ?>


                            </p>

                        </div>


                        <!-- AMOUNT -->

                        <div class="w-[52px] sm:w-28 shrink-0">

                            <p class="text-[8px] sm:text-sm font-bold">

                                ₱<?php echo e(number_format($payment->amount, 2)); ?>


                            </p>

                        </div>


                        <!-- STATUS -->

                        <div class="w-[60px] sm:w-32 shrink-0">

                            <?php if($payment->payment_status === 'approved'): ?>
                                <span
                                    class="inline-flex items-center gap-0.5 sm:gap-1
                                           rounded-full
                                           bg-green-100
                                           px-1 sm:px-2
                                           py-0.5 sm:py-1
                                           text-[5px] sm:text-[10px]
                                           font-medium
                                           text-green-700">

                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/validated.png')); ?>" alt="Validated"
                                        class="h-2.5 w-2.5 sm:h-3.5 sm:w-3.5 object-contain">

                                    Validated

                                </span>
                            <?php elseif($payment->payment_status === 'rejected'): ?>
                                <span
                                    class="inline-flex items-center gap-0.5 sm:gap-1
                                           rounded-full
                                           bg-red-100
                                           px-1 sm:px-2
                                           py-0.5 sm:py-1
                                           text-[5px] sm:text-[10px]
                                           font-medium
                                           text-red-700">

                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/verified.png')); ?>" alt="Rejected"
                                        class="h-2.5 w-2.5 sm:h-3.5 sm:w-3.5 object-contain">

                                    Rejected

                                </span>
                            <?php else: ?>
                                <span
                                    class="rounded
                                           bg-yellow-100
                                           px-1 sm:px-2
                                           py-0.5 sm:py-1
                                           text-[5px] sm:text-[10px]
                                           text-yellow-700">

                                    Pending

                                </span>
                            <?php endif; ?>

                        </div>


                        <!-- RECEIPT -->

                        <div class="w-auto sm:w-38 shrink-0 text-right">

                            <button type="button"
                                onclick="openReceiptModal('<?php echo e(Storage::disk(config('filesystems.default'))->url($payment->proof_of_payment)); ?>')"
                                class="inline-flex items-center justify-center gap-1 sm:gap-2
                                       text-[7px] sm:text-xs
                                       text-blue-700
                                       hover:underline">

                                <img src="<?php echo e(asset('Images/Member-Side/Fees/document.png')); ?>" alt="Document"
                                    class="h-3 w-3 sm:h-4 sm:w-4 object-contain">

                                <span class="hidden sm:inline">
                                    View Receipt
                                </span>

                                <img src="<?php echo e(asset('Images/Member-Side/Fees/arrow_right_B.png')); ?>" alt="Arrow"
                                    class="h-3 w-3 sm:h-4 sm:w-4 object-contain">

                            </button>

                        </div>

                    </div>

                </div>


            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div
                    class="rounded-xl
                           border border-dashed
                           bg-white
                           py-8 sm:py-10
                           text-center
                           text-xs sm:text-sm
                           text-gray-500">

                    No payment history found.

                </div>
            <?php endif; ?>

        </div>

    </div>


    <!-- RECEIPT MODAL -->

    <div id="receiptModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-3 sm:p-4">

        <div class="w-full max-w-lg rounded-xl bg-white p-4 sm:p-5 shadow-xl">

            <div class="mb-3 sm:mb-4 flex items-center justify-between">

                <h2 class="text-base sm:text-lg font-semibold">

                    Payment Submission

                </h2>

                <button type="button" onclick="closeReceiptModal()"
                    class="text-2xl sm:text-3xl leading-none text-gray-500 transition hover:text-red-500">

                    ×

                </button>

            </div>

            <img id="receiptImage" src="" class="w-full max-h-[70vh] sm:max-h-[500px] object-contain rounded-lg">

        </div>

    </div>


    <?php $__env->startPush('scripts'); ?>
        <script>
            function openReceiptModal(image) {

                const receiptImage =
                    document.getElementById('receiptImage');

                const receiptModal =
                    document.getElementById('receiptModal');


                if (!receiptImage || !receiptModal) {

                    return;

                }


                receiptImage.src = image;

                receiptModal.classList.remove('hidden');

                receiptModal.classList.add('flex');

                document.body.classList.add('overflow-hidden');

            }


            function closeReceiptModal() {

                const receiptModal =
                    document.getElementById('receiptModal');


                const receiptImage =
                    document.getElementById('receiptImage');


                if (!receiptModal) {

                    return;

                }


                receiptModal.classList.remove('flex');

                receiptModal.classList.add('hidden');

                if (receiptImage) {

                    receiptImage.src = '';

                }

                document.body.classList.remove('overflow-hidden');

            }


            document.addEventListener('click', function(event) {

                const receiptModal =
                    document.getElementById('receiptModal');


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