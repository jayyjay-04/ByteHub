<div class="mt-8">

    <!-- Header -->

    <div class="mb-5 flex items-center justify-between">

        <div>

            <h2 class="text-[30px] font-bold text-gray-900">

                Payment History

            </h2>

            <p class="mt-1 text-sm text-gray-500">

                Review all your submitted payments and receipts.

            </p>

        </div>

        <a href="<?php echo e(route('member.fees.history')); ?>"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#2563eb] hover:underline transition">

            View All Receipt

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />

            </svg>

        </a>

    </div>

    <!-- Table Header -->

    <div class="grid grid-cols-[2.8fr_1.3fr_1fr_1fr_1fr] items-center rounded-2xl bg-white px-6 py-4 shadow-sm">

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

    <!-- Payment Rows -->

    <div class="mt-3 space-y-3">

        <?php $__empty_1 = true; $__currentLoopData = $paymentHistory->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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

                $style = $colors[$payment->fee_type] ?? [
                    'icon' => 'bg-gray-100 text-gray-600',
                    'border' => 'border-gray-400',
                ];

            ?>

            <div
                class="grid grid-cols-[2.8fr_1.3fr_1fr_1fr_1fr] items-center rounded-2xl border-l-4 <?php echo e($style['border']); ?> bg-white px-6 py-4 shadow-sm hover:shadow-md transition">

                <!-- Description -->

                <div class="flex items-center gap-4">

                    <div class="flex h-11 w-11 items-center justify-center rounded-full <?php echo e($style['icon']); ?>">

                        <?php if($payment->fee_type === 'membership'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5.121 17.804A9 9 0 1118.88 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                            </svg>
                        <?php elseif($payment->fee_type === 'event'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                            </svg>
                        <?php else: ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 12V7a2 2 0 00-2-2h-3l-2-2H9L7 5H4a2 2 0 00-2 2v5" />

                            </svg>
                        <?php endif; ?>

                    </div>

                    <div>

                        <p class="font-semibold text-gray-900">

                            <?php echo e($payment->payment_title); ?>


                        </p>

                        <p class="mt-1 text-xs text-gray-500">

                            <?php echo e(Str::limit($payment->fee?->description ?? '', 40)); ?>


                        </p>

                    </div>

                </div>

                <!-- Date -->

                <div>

                    <p class="text-sm font-medium text-gray-700">

                        <?php echo e($payment->created_at->format('F d, Y')); ?>


                    </p>

                    <p class="mt-1 text-xs text-gray-400">

                        <?php echo e($payment->created_at->format('h:i A')); ?>


                    </p>

                </div>

                <!-- Amount -->

                <div>

                    <p class="text-lg font-bold text-gray-900">

                        ₱<?php echo e(number_format($payment->amount, 2)); ?>


                    </p>

                </div>

                <!-- Status -->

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

                <!-- Receipt -->

                <div class="flex justify-end">

                    <?php if($payment->proof_of_payment): ?>
                        <button type="button"
                            onclick="openReceiptModal('<?php echo e(asset('storage/' . $payment->proof_of_payment)); ?>')"
                            class="inline-flex items-center gap-2 text-sm font-medium text-[#2563eb] hover:underline">

                            View Receipt

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />

                            </svg>

                        </button>
                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="rounded-2xl bg-white py-12 text-center shadow-sm">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />

                    </svg>

                </div>

                <h3 class="mt-5 text-lg font-semibold text-gray-700">

                    No Payment History

                </h3>

                <p class="mt-2 text-sm text-gray-500">

                    Your completed and submitted payments will appear here.

                </p>

            </div>
        <?php endif; ?>

    </div>

</div>

<!-- Receipt Modal -->

<div id="receiptModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-5">

    <div class="w-full max-w-2xl rounded-3xl bg-white shadow-2xl overflow-hidden">

        <!-- Header -->

        <div class="flex items-center justify-between border-b px-6 py-4">

            <h3 class="text-xl font-bold text-gray-900">

                Payment Receipt

            </h3>

            <button type="button" onclick="closeReceiptModal()"
                class="text-3xl leading-none text-gray-400 hover:text-red-500 transition">

                ×

            </button>

        </div>

        <!-- Body -->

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

        if (e.key === 'Escape' && receiptModal.classList.contains('flex')) {

            closeReceiptModal();

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/partials/payment-history.blade.php ENDPATH**/ ?>