<?php
    use Illuminate\Support\Facades\Storage;
?>

<div class="mt-6 sm:mt-8">

    <!-- HEADER -->

    <div class="mb-3 sm:mb-5 flex items-center justify-between gap-2">

        <div class="min-w-0">

            <h2 class="text-[20px] sm:text-[30px] font-bold text-gray-900">

                Payment History

            </h2>

            <p class="mt-1 text-[9px] sm:text-sm text-gray-500 leading-tight">

                Review all your submitted payments and receipts.

            </p>

        </div>


        <a href="<?php echo e(route('member.fees.history')); ?>"
            class="inline-flex shrink-0 items-center gap-1 sm:gap-2
                   text-[8px] sm:text-sm
                   font-semibold
                   text-[#2563eb]
                   hover:underline transition">

            <span class="sm:hidden">

                View all

            </span>

            <span class="hidden sm:inline">

                View All Receipt

            </span>

            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />

            </svg>

        </a>

    </div>


    <!-- ====================================================== -->
    <!-- DESKTOP TABLE -->
    <!-- ====================================================== -->

    <div class="hidden md:block">

        <!-- TABLE HEADER -->

        <div
            class="grid grid-cols-[2.8fr_1.3fr_1fr_1fr_1fr]
                   items-center
                   rounded-2xl
                   bg-white
                   px-6
                   py-4
                   shadow-sm">

            <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                Description
            </div>

            <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                Date
            </div>

            <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                Amount
            </div>

            <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                Status
            </div>

            <div class="text-right text-xs font-semibold uppercase tracking-wide text-gray-400">
                Receipt
            </div>

        </div>


        <!-- DESKTOP PAYMENT ROWS -->

        <div class="mt-3 space-y-3">

            <?php $__empty_1 = true; $__currentLoopData = $paymentHistory->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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

                    $style = $colors[$payment->fee_type] ?? [
                        'border' => 'border-gray-400',
                    ];

                ?>


                <div
                    class="grid grid-cols-[2.8fr_1.3fr_1fr_1fr_1fr]
                           items-center
                           rounded-2xl
                           border-l-4
                           <?php echo e($style['border']); ?>

                           bg-white
                           px-6
                           py-4
                           shadow-sm
                           hover:shadow-md
                           transition">

                    <!-- DESCRIPTION -->

                    <div class="flex items-center gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center">

                            <?php if($payment->fee_type === 'membership'): ?>
                                <img src="<?php echo e(asset('Images/Member-Side/Fees/membership_ic.png')); ?>" alt="Membership"
                                    class="h-11 w-11 object-contain">
                            <?php elseif($payment->fee_type === 'event'): ?>
                                <img src="<?php echo e(asset('Images/Member-Side/Fees/events_ic.png')); ?>" alt="Event"
                                    class="h-11 w-11 object-contain">
                            <?php else: ?>
                                <img src="<?php echo e(asset('Images/Member-Side/Fees/merch_ic.png')); ?>" alt="Merchandise"
                                    class="h-11 w-11 object-contain">
                            <?php endif; ?>

                        </div>


                        <div class="min-w-0">

                            <p class="font-semibold text-gray-900">

                                <?php echo e($payment->payment_title); ?>


                            </p>

                            <p class="mt-1 text-xs text-gray-500">

                                <?php echo e(Str::limit($payment->fee?->description ?? '', 40)); ?>


                            </p>

                        </div>

                    </div>


                    <!-- DATE -->

                    <div>

                        <p class="text-sm font-medium text-gray-700">

                            <?php echo e($payment->created_at->format('F d, Y')); ?>


                        </p>

                        <p class="mt-1 text-xs text-gray-400">

                            <?php echo e($payment->created_at->format('h:i A')); ?>


                        </p>

                    </div>


                    <!-- AMOUNT -->

                    <div>

                        <p class="text-lg font-bold text-gray-900">

                            ₱<?php echo e(number_format($payment->amount, 2)); ?>


                        </p>

                    </div>


                    <!-- STATUS -->

                    <div>

                        <?php if($payment->payment_status === 'approved'): ?>
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">

                                Validated

                            </span>
                        <?php elseif($payment->payment_status === 'pending'): ?>
                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">

                                Pending

                            </span>
                        <?php else: ?>
                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">

                                Rejected

                            </span>
                        <?php endif; ?>

                    </div>


                    <!-- RECEIPT -->

                    <div class="flex justify-end">

                        <?php if($payment->proof_of_payment): ?>
                            <button type="button"
                                onclick="openReceiptModal('<?php echo e(Storage::disk(config('filesystems.default'))->url($payment->proof_of_payment)); ?>')"
                                class="inline-flex items-center gap-2 text-sm font-medium text-[#2563eb] hover:underline">

                                View Receipt

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />

                                </svg>

                            </button>
                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="rounded-2xl bg-white py-12 text-center shadow-sm">

                    <h3 class="text-lg font-semibold text-gray-700">

                        No Payment History

                    </h3>

                    <p class="mt-2 text-sm text-gray-500">

                        Your completed and submitted payments will appear here.

                    </p>

                </div>
            <?php endif; ?>

        </div>

    </div>


    <!-- ====================================================== -->
    <!-- MOBILE PAYMENT HISTORY -->
    <!-- ====================================================== -->

    <div class="md:hidden">

        <div class="space-y-2">

            <?php $__empty_1 = true; $__currentLoopData = $paymentHistory->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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

                    $style = $colors[$payment->fee_type] ?? [
                        'border' => 'border-gray-400',
                    ];

                ?>


                <!-- MOBILE HISTORY CARD -->

                <div
                    class="flex items-center
                           min-h-[64px]
                           rounded-lg
                           border-l-4
                           <?php echo e($style['border']); ?>

                           bg-white
                           px-2.5
                           py-2
                           shadow-md">

                    <!-- ICON -->

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center">

                        <?php if($payment->fee_type === 'membership'): ?>
                            <img src="<?php echo e(asset('Images/Member-Side/Fees/membership_ic.png')); ?>" alt="Membership"
                                class="h-7 w-7 object-contain">
                        <?php elseif($payment->fee_type === 'event'): ?>
                            <img src="<?php echo e(asset('Images/Member-Side/Fees/events_ic.png')); ?>" alt="Event"
                                class="h-7 w-7 object-contain">
                        <?php else: ?>
                            <img src="<?php echo e(asset('Images/Member-Side/Fees/merch_ic.png')); ?>" alt="Merchandise"
                                class="h-7 w-7 object-contain">
                        <?php endif; ?>

                    </div>


                    <!-- TITLE -->

                    <div class="ml-2 min-w-0 flex-1">

                        <p class="truncate text-[9px] font-semibold leading-tight text-gray-900">

                            <?php echo e($payment->payment_title); ?>


                        </p>

                        <p class="truncate text-[7px] leading-tight text-gray-500">

                            <?php echo e(Str::limit($payment->fee?->description ?? '', 30)); ?>


                        </p>

                    </div>


                    <!-- DATE -->

                    <div class="w-[78px] shrink-0 border-l border-gray-200 pl-2">

                        <p class="text-[7px] leading-tight text-gray-600">

                            <?php echo e($payment->created_at->format('F d, Y')); ?>


                        </p>

                        <p class="mt-0.5 text-[6px] text-gray-400">

                            <?php echo e($payment->created_at->format('h:i A')); ?>


                        </p>

                    </div>


                    <!-- AMOUNT + STATUS -->

                    <div class="w-[55px] shrink-0 text-right">

                        <p class="text-[8px] font-bold text-gray-900">

                            ₱<?php echo e(number_format($payment->amount, 2)); ?>


                        </p>


                        <?php if($payment->payment_status === 'approved'): ?>
                            <span
                                class="mt-0.5 inline-block rounded-full bg-green-100 px-1.5 py-0.5 text-[5px] font-semibold text-green-700">

                                Validated

                            </span>
                        <?php elseif($payment->payment_status === 'pending'): ?>
                            <span
                                class="mt-0.5 inline-block rounded-full bg-yellow-100 px-1.5 py-0.5 text-[5px] font-semibold text-yellow-700">

                                Pending

                            </span>
                        <?php else: ?>
                            <span
                                class="mt-0.5 inline-block rounded-full bg-red-100 px-1.5 py-0.5 text-[5px] font-semibold text-red-700">

                                Rejected

                            </span>
                        <?php endif; ?>

                    </div>


                    <!-- RECEIPT -->

                    <?php if($payment->proof_of_payment): ?>
                        <button type="button"
                            onclick="openReceiptModal('<?php echo e(Storage::disk(config('filesystems.default'))->url($payment->proof_of_payment)); ?>')"
                            class="ml-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[#123f5e] hover:bg-gray-100">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />

                            </svg>

                        </button>
                    <?php else: ?>
                        <div class="ml-1 w-6 shrink-0"></div>
                    <?php endif; ?>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="rounded-xl bg-white py-10 text-center shadow-sm">

                    <h3 class="text-sm font-semibold text-gray-700">

                        No Payment History

                    </h3>

                    <p class="mt-1 px-5 text-[9px] text-gray-500">

                        Your completed and submitted payments will appear here.

                    </p>

                </div>
            <?php endif; ?>

        </div>


        <!-- MOBILE BACKGROUND / FOOTER -->

        <div class="relative mt-3 min-h-[260px] overflow-hidden rounded-xl">

            <div class="absolute inset-0 opacity-40 pointer-events-none">

                <img src="<?php echo e(asset('Images/Member-Side/Fees/fees_bg.png')); ?>" alt=""
                    class="h-full w-full object-cover">

            </div>

            <div class="relative flex min-h-[260px] flex-col items-center justify-center text-center">

                <img src="<?php echo e(asset('Images/Member-Side/Fees/no_due.png')); ?>" alt=""
                    class="h-16 w-16 object-contain">

                <h3 class="mt-2 text-sm font-bold text-gray-800">

                    Showing all due payments

                </h3>

                <p class="mt-1 text-[8px] text-gray-500">

                    You're on top of your payments! Keep it up.

                </p>

            </div>

        </div>

    </div>

</div>


<!-- RECEIPT MODAL -->

<div id="receiptModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-5">

    <div class="w-full max-w-2xl rounded-3xl bg-white shadow-2xl overflow-hidden">

        <!-- HEADER -->

        <div class="flex items-center justify-between border-b px-6 py-4">

            <h3 class="text-xl font-bold text-gray-900">

                Payment Receipt

            </h3>

            <button type="button" onclick="closeReceiptModal()"
                class="text-3xl leading-none text-gray-400 hover:text-red-500 transition">

                ×

            </button>

        </div>


        <!-- BODY -->

        <div class="p-6">

            <img id="receiptImage" src="" class="w-full max-h-[600px] rounded-2xl object-contain border">

        </div>

    </div>

</div>


<script>
    const receiptModal = document.getElementById('receiptModal');

    const receiptImage = document.getElementById('receiptImage');


    function openReceiptModal(image) {

        receiptImage.src = image;

        receiptModal.classList.remove('hidden');

        receiptModal.classList.add('flex');

        document.body.classList.add('overflow-hidden');

    }


    function closeReceiptModal() {

        receiptModal.classList.remove('flex');

        receiptModal.classList.add('hidden');

        receiptImage.src = '';

        document.body.classList.remove('overflow-hidden');

    }


    receiptModal.addEventListener('click', function(e) {

        if (e.target === receiptModal) {

            closeReceiptModal();

        }

    });


    document.addEventListener('keydown', function(e) {

        if (
            e.key === 'Escape' &&
            receiptModal.classList.contains('flex')
        ) {

            closeReceiptModal();

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/partials/payment-history.blade.php ENDPATH**/ ?>