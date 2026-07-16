

<?php $__env->startSection('title', 'Due Payments'); ?>

<?php $__env->startSection('content'); ?>

    <div class="h-[calc(100vh-120px)] overflow-y-auto overflow-x-hidden pr-2">

        <!-- Breadcrumb -->

        <div class="flex items-center gap-2 text-sm text-gray-400 mb-3">

            <a href="<?php echo e(route('member.fees.index')); ?>" class="hover:text-[#123f5e] transition">

                Payment Center

            </a>

            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />

            </svg>

            <span class="text-gray-600">

                Due Payments

            </span>

        </div>

        <!-- Page Header -->

        <div class="flex items-start justify-between mb-7">

            <div>

                <h1 class="text-[40px] font-bold text-gray-900">

                    Due Payments

                </h1>

                <p class="mt-2 text-sm text-gray-500">

                    View all outstanding fees that require payment.

                </p>

            </div>

            <a href="<?php echo e(route('member.fees.index')); ?>"
                class="inline-flex items-center gap-2 rounded-xl border border-[#123f5e] bg-white px-5 py-3 text-sm font-medium text-[#123f5e] shadow-sm hover:bg-gray-50 transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />

                </svg>

                Back to Payment Center

            </a>

        </div>

        <!-- Filters -->

        <form method="GET" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 mb-6">

            <div class="grid grid-cols-12 gap-4">

                <!-- Search -->

                <div class="col-span-5">

                    <label class="block text-xs font-semibold text-gray-500 mb-2">

                        Search

                    </label>

                    <div class="relative">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />

                        </svg>

                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search payment..."
                            class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20">

                    </div>

                </div>

                <!-- Status -->

                <div class="col-span-2">

                    <label class="block text-xs font-semibold text-gray-500 mb-2">

                        Status

                    </label>

                    <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">

                        <option value="all">

                            All Status

                        </option>

                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>

                            Pending

                        </option>

                        <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>

                            Paid

                        </option>

                        <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>

                            Rejected

                        </option>

                    </select>

                </div>

                <!-- Type -->

                <div class="col-span-2">

                    <label class="block text-xs font-semibold text-gray-500 mb-2">

                        Category

                    </label>

                    <select name="type" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">

                        <option value="all">

                            All

                        </option>

                        <option value="membership" <?php echo e(request('type') == 'membership' ? 'selected' : ''); ?>>

                            Membership

                        </option>

                        <option value="event" <?php echo e(request('type') == 'event' ? 'selected' : ''); ?>>

                            Event

                        </option>

                        <option value="merchandise" <?php echo e(request('type') == 'merchandise' ? 'selected' : ''); ?>>

                            Merchandise

                        </option>

                    </select>

                </div>

                <!-- Button -->

                <div class="col-span-3 flex items-end">

                    <button type="submit"
                        class="w-full rounded-lg bg-[#123f5e] py-2.5 text-sm font-semibold text-white hover:bg-[#0f3650] transition">

                        Apply Filters

                    </button>

                </div>

            </div>

        </form>

        <!-- Results -->

        <div class="mb-5">

            <p class="text-sm text-gray-500">

                <?php echo e($dueFees->count()); ?> payment<?php echo e($dueFees->count() != 1 ? 's' : ''); ?> found

            </p>

        </div>

        <!-- Payment Cards -->

        <div class="space-y-5">

            <?php $__empty_1 = true; $__currentLoopData = $dueFees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php

                    $border = match ($fee->fee_type) {
                        'membership' => 'border-blue-500',

                        'event' => 'border-green-500',

                        'merchandise' => 'border-purple-500',

                        default => 'border-gray-400',
                    };

                ?>

                <?php

                    $status = 'Due Soon';
                    $statusClass = 'bg-amber-100 text-amber-700';

                    if ($fee->payment) {
                        if ($fee->payment->payment_status === 'pending') {
                            $status = 'In Review';
                            $statusClass = 'bg-purple-100 text-purple-700';
                        } elseif ($fee->payment->payment_status === 'approved') {
                            $status = 'Paid';
                            $statusClass = 'bg-green-100 text-green-700';
                        } elseif ($fee->payment->payment_status === 'rejected') {
                            $status = 'Rejected';
                            $statusClass = 'bg-red-100 text-red-700';
                        }
                    }

                ?>

                <div class="rounded-2xl border-l-4 <?php echo e($border); ?> bg-white shadow-sm">

                    <div class="flex items-center justify-between px-5 py-4">

                        <!-- LEFT -->

                        <div class="flex items-center gap-4 w-[34%]">

                            <div
                                class="w-12 h-12 rounded-full flex items-center justify-center shrink-0

                <?php if($fee->fee_type == 'membership'): ?> bg-blue-100 text-blue-600
                <?php elseif($fee->fee_type == 'event'): ?>
                    bg-green-100 text-green-600
                <?php else: ?>
                    bg-purple-100 text-purple-600 <?php endif; ?>">

                                <?php if($fee->fee_type == 'membership'): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5.121 17.804A9 9 0 1118.88 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                                    </svg>
                                <?php elseif($fee->fee_type == 'event'): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                                    </svg>
                                <?php else: ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 12V7a2 2 0 00-2-2h-3l-2-2H9L7 5H4a2 2 0 00-2 2v5" />

                                    </svg>
                                <?php endif; ?>

                            </div>

                            <div>

                                <h3 class="text-xl font-semibold text-gray-900">

                                    <?php echo e($fee->title); ?>


                                </h3>

                                <p class="mt-1 text-sm text-gray-500 leading-5">

                                    <?php echo e(Str::limit($fee->description, 55)); ?>


                                </p>

                            </div>

                        </div>

                        <!-- DATE -->

                        <div class="w-[18%]">

                            <div class="flex items-center gap-2 text-sm text-gray-500">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3M5 11h14" />

                                </svg>

                                <?php echo e(\Carbon\Carbon::parse($fee->due_date)->format('F d, Y')); ?>


                            </div>

                        </div>

                        <!-- STATUS -->

                        <div class="w-[14%] flex justify-center">

                            <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo e($statusClass); ?>">

                                <?php echo e($status); ?>


                            </span>

                        </div>

                        <!-- RIGHT -->

                        <div class="w-[18%] text-right">

                            <h2 class="text-3xl font-bold text-gray-900">

                                ₱<?php echo e(number_format($fee->amount, 2)); ?>


                            </h2>

                            <div class="mt-3">

                                <?php if(!$fee->payment): ?>
                                    <button type="button"
                                        onclick="openPaymentModal(
                            <?php echo \Illuminate\Support\Js::from($fee->id)->toHtml() ?>,
                            <?php echo \Illuminate\Support\Js::from($fee->title)->toHtml() ?>,
                            <?php echo \Illuminate\Support\Js::from($fee->description)->toHtml() ?>,
                            <?php echo \Illuminate\Support\Js::from($fee->fee_type)->toHtml() ?>,
                            '<?php echo e(number_format($fee->amount, 2)); ?>',
                            <?php echo \Illuminate\Support\Js::from(\Carbon\Carbon::parse($fee->due_date)->format('F d, Y'))->toHtml() ?>,
                            <?php echo \Illuminate\Support\Js::from(route('member.fees.submit', $fee->id))->toHtml() ?>
                        )"
                                        class="w-32 rounded-lg bg-[#123f5e] py-2.5 text-sm font-semibold text-white hover:bg-[#0f3650]">

                                        Pay Now

                                    </button>
                                <?php elseif($fee->payment->payment_status === 'pending'): ?>
                                    <div class="flex flex-col items-end">

                                        <button disabled
                                            class="w-32 rounded-lg border bg-yellow-100 py-2.5 text-sm font-semibold text-yellow-700 cursor-not-allowed">

                                            Pending

                                        </button>

                                        <?php if($fee->payment->proof_of_payment): ?>
                                            <button type="button"
                                                onclick="openReceiptModal('<?php echo e(asset('storage/' . $fee->payment->proof_of_payment)); ?>')"
                                                class="mt-2 w-32 text-center text-xs font-medium text-[#123f5e] hover:underline">

                                                View Submission

                                            </button>
                                        <?php endif; ?>

                                    </div>
                                <?php elseif($fee->payment->payment_status === 'approved'): ?>
                                    <button disabled
                                        class="w-32 rounded-lg border bg-gray-100 py-2.5 text-sm font-semibold text-gray-700">

                                        Paid

                                    </button>
                                <?php else: ?>
                                    <button type="button"
                                        onclick="openPaymentModal(
                            <?php echo \Illuminate\Support\Js::from($fee->id)->toHtml() ?>,
                            <?php echo \Illuminate\Support\Js::from($fee->title)->toHtml() ?>,
                            <?php echo \Illuminate\Support\Js::from($fee->description)->toHtml() ?>,
                            <?php echo \Illuminate\Support\Js::from($fee->fee_type)->toHtml() ?>,
                            '<?php echo e(number_format($fee->amount, 2)); ?>',
                            <?php echo \Illuminate\Support\Js::from(\Carbon\Carbon::parse($fee->due_date)->format('F d, Y'))->toHtml() ?>,
                            <?php echo \Illuminate\Support\Js::from(route('member.fees.submit', $fee->id))->toHtml() ?>
                        )"
                                        class="w-32 rounded-lg bg-[#123f5e] py-2.5 text-sm font-semibold text-white hover:bg-[#0f3650]">

                                        Pay Now

                                    </button>
                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="rounded-2xl border border-dashed border-gray-300 bg-white py-16 text-center shadow-sm">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />

                        </svg>

                    </div>

                    <h3 class="mt-6 text-xl font-semibold text-gray-700">

                        No Due Payments

                    </h3>

                    <p class="mt-2 text-sm text-gray-500">

                        You currently have no outstanding fees.

                    </p>

                </div>
            <?php endif; ?>

        </div>

    </div>

    <?php echo $__env->make('member.fees.partials.payment-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Receipt Modal -->

    <div id="receiptModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">

        <div class="w-full max-w-lg rounded-xl bg-white p-5 shadow-xl">

            <div class="mb-4 flex items-center justify-between">

                <h2 class="text-lg font-semibold">

                    Payment Submission

                </h2>

                <button type="button" onclick="closeReceiptModal()" class="text-2xl text-gray-500 hover:text-red-500">

                    ×

                </button>

            </div>

            <img id="receiptImage" src="" class="w-full max-h-[500px] rounded-lg object-contain">

        </div>

    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            function openPaymentModal(
                id,
                title,
                description,
                type,
                amount,
                dueDate,
                action
            ) {

                document.getElementById('feeTitle').textContent = title;
                document.getElementById('feeAmount').textContent = '₱' + amount;
                document.getElementById('feeType').textContent = type;
                document.getElementById('feeDueDate').textContent = dueDate;
                document.getElementById('feeDescription').textContent = description;
                document.getElementById('paymentForm').action = action;

                document.getElementById('paymentModal').classList.remove('hidden');
                document.getElementById('paymentModal').classList.add('flex');

                document.body.classList.add('overflow-hidden');

            }

            function closePaymentModal() {

                document.getElementById('paymentForm').reset();

                document.getElementById('paymentModal').classList.remove('flex');
                document.getElementById('paymentModal').classList.add('hidden');

                document.body.classList.remove('overflow-hidden');

            }

            function openReceiptModal(image) {

                document.getElementById('receiptImage').src = image;

                document.getElementById('receiptModal').classList.remove('hidden');
                document.getElementById('receiptModal').classList.add('flex');

                document.body.classList.add('overflow-hidden');

            }

            function closeReceiptModal() {

                document.getElementById('receiptModal').classList.remove('flex');
                document.getElementById('receiptModal').classList.add('hidden');

                document.body.classList.remove('overflow-hidden');

            }

            document.addEventListener('click', function(event) {

                const paymentModal = document.getElementById('paymentModal');
                const receiptModal = document.getElementById('receiptModal');

                if (event.target === paymentModal) {

                    closePaymentModal();

                }

                if (event.target === receiptModal) {

                    closeReceiptModal();

                }

            });

            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    if (document.getElementById('paymentModal').classList.contains('flex')) {

                        closePaymentModal();

                    }

                    if (document.getElementById('receiptModal').classList.contains('flex')) {

                        closeReceiptModal();

                    }

                }

            });
        </script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/due-payments.blade.php ENDPATH**/ ?>