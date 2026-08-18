<?php
    use Illuminate\Support\Facades\Storage;
?>



<?php $__env->startSection('title', 'Due Payments'); ?>

<?php $__env->startSection('content'); ?>

    <div class="h-[calc(100vh-120px)] overflow-y-auto overflow-x-hidden pr-1 sm:pr-2">

        <!-- BREADCRUMB -->

        <div class="mb-2 sm:mb-3 flex items-center gap-1.5 sm:gap-2 text-[10px] sm:text-sm text-gray-400">

            <a href="<?php echo e(route('member.fees.index')); ?>" class="transition hover:text-[#123f5e]">

                Payment Center

            </a>

            <img src="<?php echo e(asset('Images/Member-Side/Fees/arrow_right_B.png')); ?>" alt="Arrow"
                class="h-2.5 w-2.5 sm:h-3 sm:w-3 object-contain">

            <span class="text-gray-600">

                Due Payments

            </span>

        </div>


        <!-- PAGE HEADER -->

        <div class="mb-4 sm:mb-7 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">

            <div class="min-w-0">

                <h1 class="text-2xl sm:text-[40px] font-bold text-gray-900">

                    Due Payments

                </h1>

                <p class="mt-1 sm:mt-2 text-[10px] sm:text-sm text-gray-500">

                    View all outstanding fees that require payment.

                </p>

            </div>


            <a href="<?php echo e(route('member.fees.index')); ?>"
                class="inline-flex w-fit items-center gap-1.5 sm:gap-2
                       rounded-lg sm:rounded-xl
                       border border-[#123f5e]
                       bg-white
                       px-3 sm:px-5
                       py-2 sm:py-3
                       text-[9px] sm:text-sm
                       font-medium
                       text-[#123f5e]
                       shadow-sm
                       transition
                       hover:bg-gray-50">

                <img src="<?php echo e(asset('Images/Member-Side/Fees/left_arrow_B.png')); ?>" alt="Back"
                    class="h-3.5 w-3.5 sm:h-5 sm:w-5 object-contain">

                Back to Payment Center

            </a>

        </div>


        <!-- FILTERS -->

        <form method="GET"
            class="mb-4 sm:mb-6 rounded-xl sm:rounded-2xl
                   border border-gray-200
                   bg-white
                   p-3 sm:p-5
                   shadow-sm">

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:gap-4">

                <!-- SEARCH -->

                <div class="sm:col-span-5">

                    <label class="mb-1.5 sm:mb-2 block text-[9px] sm:text-xs font-semibold text-gray-500">

                        Search

                    </label>

                    <div class="relative">

                        <img src="<?php echo e(asset('Images/Member-Side/Forums/search.png')); ?>" alt="Search"
                            class="absolute left-2.5 sm:left-3 top-1/2
                                   h-4 w-4 sm:h-5 sm:w-5
                                   -translate-y-1/2
                                   object-contain">

                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search payment..."
                            class="w-full
                                   rounded-lg
                                   border border-gray-300
                                   py-2 sm:py-2.5
                                   pl-9 sm:pl-10
                                   pr-3 sm:pr-4
                                   text-[10px] sm:text-sm
                                   focus:border-[#123f5e]
                                   focus:ring-2
                                   focus:ring-[#123f5e]/20">

                    </div>

                </div>


                <!-- STATUS -->

                <div class="sm:col-span-2">

                    <label class="mb-1.5 sm:mb-2 block text-[9px] sm:text-xs font-semibold text-gray-500">

                        Status

                    </label>

                    <select name="status"
                        class="w-full rounded-lg
                               border border-gray-300
                               px-2.5 sm:px-3
                               py-2 sm:py-2.5
                               text-[10px] sm:text-sm">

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


                <!-- TYPE -->

                <div class="sm:col-span-2">

                    <label class="mb-1.5 sm:mb-2 block text-[9px] sm:text-xs font-semibold text-gray-500">

                        Category

                    </label>

                    <select name="type"
                        class="w-full rounded-lg
                               border border-gray-300
                               px-2.5 sm:px-3
                               py-2 sm:py-2.5
                               text-[10px] sm:text-sm">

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


                <!-- BUTTON -->

                <div class="sm:col-span-3 flex items-end">

                    <button type="submit"
                        class="w-full rounded-lg
                               bg-[#123f5e]
                               py-2 sm:py-2.5
                               text-[10px] sm:text-sm
                               font-semibold
                               text-white
                               transition
                               hover:bg-[#0f3650]">

                        Apply Filters

                    </button>

                </div>

            </div>

        </form>


        <!-- RESULTS -->

        <div class="mb-3 sm:mb-5">

            <p class="text-[9px] sm:text-sm text-gray-500">

                <?php echo e($dueFees->count()); ?>

                payment<?php echo e($dueFees->count() != 1 ? 's' : ''); ?> found

            </p>

        </div>


        <!-- PAYMENT CARDS -->

        <div class="space-y-3 sm:space-y-5">

            <?php $__empty_1 = true; $__currentLoopData = $dueFees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <?php

                    $border = match ($fee->fee_type) {
                        'membership' => 'border-blue-500',
                        'event' => 'border-green-500',
                        'merchandise' => 'border-purple-500',
                        default => 'border-gray-400',
                    };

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


                <!-- PAYMENT CARD -->

                <div
                    class="rounded-xl sm:rounded-2xl
                           border-l-4 <?php echo e($border); ?>

                           bg-white
                           shadow-sm">


                    <!-- DESKTOP -->

                    <div class="hidden sm:flex items-center justify-between px-5 py-4">


                        <!-- LEFT -->

                        <div class="flex w-[34%] items-center gap-4">

                            <div
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full
                                <?php if($fee->fee_type == 'membership'): ?> bg-blue-100
                                <?php elseif($fee->fee_type == 'event'): ?>
                                    bg-green-100
                                <?php else: ?>
                                    bg-purple-100 <?php endif; ?>">

                                <?php if($fee->fee_type == 'membership'): ?>
                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/membership_ic.png')); ?>" alt="Membership"
                                        class="h-12 w-12 object-contain">
                                <?php elseif($fee->fee_type == 'event'): ?>
                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/events_ic.png')); ?>" alt="Event"
                                        class="h-12 w-12 object-contain">
                                <?php else: ?>
                                    <img src="<?php echo e(asset('Images/Member-Side/Fees/merch_ic.png')); ?>" alt="Merchandise"
                                        class="h-12 w-12 object-contain">
                                <?php endif; ?>

                            </div>


                            <div class="min-w-0">

                                <h3 class="truncate text-xl font-semibold text-gray-900">

                                    <?php echo e($fee->title); ?>


                                </h3>

                                <p class="mt-1 text-sm leading-5 text-gray-500">

                                    <?php echo e(Str::limit($fee->description, 55)); ?>


                                </p>

                            </div>

                        </div>


                        <!-- DATE -->

                        <div class="w-[18%]">

                            <div class="flex items-center gap-2 text-sm text-gray-500">

                                <img src="<?php echo e(asset('Images/Member-Side/Fees/due_Date.png')); ?>" alt="Due Date"
                                    class="h-4 w-4 object-contain">

                                <?php echo e(\Carbon\Carbon::parse($fee->due_date)->format('F d, Y')); ?>


                            </div>

                        </div>


                        <!-- STATUS -->

                        <div class="flex w-[14%] justify-center">

                            <span
                                class="rounded-full
                                       px-3 py-1
                                       text-xs
                                       font-semibold
                                       <?php echo e($statusClass); ?>">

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
                                        class="w-32 rounded-lg
                                               bg-[#123f5e]
                                               py-2.5
                                               text-sm
                                               font-semibold
                                               text-white
                                               hover:bg-[#0f3650]">

                                        Pay Now

                                    </button>
                                <?php elseif($fee->payment->payment_status === 'pending'): ?>
                                    <div class="flex flex-col items-end">

                                        <button disabled
                                            class="w-32 rounded-lg
                                                   border
                                                   bg-yellow-100
                                                   py-2.5
                                                   text-sm
                                                   font-semibold
                                                   text-yellow-700
                                                   cursor-not-allowed">

                                            Pending

                                        </button>


                                        <?php if($fee->payment->proof_of_payment): ?>
                                            <button type="button"
                                                onclick="openReceiptModal('<?php echo e(Storage::disk(config('filesystems.default'))->url($fee->payment->proof_of_payment)); ?>')"
                                                class="mt-2 w-32 text-center
                                                       text-xs
                                                       font-medium
                                                       text-[#123f5e]
                                                       hover:underline">

                                                View Submission

                                            </button>
                                        <?php endif; ?>

                                    </div>
                                <?php elseif($fee->payment->payment_status === 'approved'): ?>
                                    <button disabled
                                        class="w-32 rounded-lg
                                               border
                                               bg-gray-100
                                               py-2.5
                                               text-sm
                                               font-semibold
                                               text-gray-700">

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
                                        class="w-32 rounded-lg
                                               bg-[#123f5e]
                                               py-2.5
                                               text-sm
                                               font-semibold
                                               text-white
                                               hover:bg-[#0f3650]">

                                        Pay Now

                                    </button>
                                <?php endif; ?>

                            </div>

                        </div>

                    </div>


                    <!-- MOBILE -->

                    <div class="flex flex-col gap-3 p-3 sm:hidden">

                        <!-- TOP -->

                        <div class="flex items-start justify-between gap-2">

                            <div class="flex min-w-0 items-center gap-2">

                                <div
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full
                                    <?php if($fee->fee_type == 'membership'): ?> bg-blue-100
                                    <?php elseif($fee->fee_type == 'event'): ?>
                                        bg-green-100
                                    <?php else: ?>
                                        bg-purple-100 <?php endif; ?>">

                                    <?php if($fee->fee_type == 'membership'): ?>
                                        <img src="<?php echo e(asset('Images/Member-Side/Fees/membership_ic.png')); ?>"
                                            alt="Membership" class="h-9 w-9 object-contain">
                                    <?php elseif($fee->fee_type == 'event'): ?>
                                        <img src="<?php echo e(asset('Images/Member-Side/Fees/events_ic.png')); ?>" alt="Event"
                                            class="h-9 w-9 object-contain">
                                    <?php else: ?>
                                        <img src="<?php echo e(asset('Images/Member-Side/Fees/merch_ic.png')); ?>" alt="Merchandise"
                                            class="h-9 w-9 object-contain">
                                    <?php endif; ?>

                                </div>


                                <div class="min-w-0">

                                    <h3 class="truncate text-xs font-semibold text-gray-900">

                                        <?php echo e($fee->title); ?>


                                    </h3>

                                    <p class="mt-0.5 line-clamp-2 text-[8px] leading-3 text-gray-500">

                                        <?php echo e(Str::limit($fee->description, 55)); ?>


                                    </p>

                                </div>

                            </div>


                            <span
                                class="shrink-0 rounded-full
                                       px-2 py-1
                                       text-[7px]
                                       font-semibold
                                       <?php echo e($statusClass); ?>">

                                <?php echo e($status); ?>


                            </span>

                        </div>


                        <!-- BOTTOM INFO -->

                        <div class="flex items-center justify-between gap-2 border-t border-gray-100 pt-2">

                            <!-- DATE -->

                            <div class="flex min-w-0 items-center gap-1 text-[8px] text-gray-500">

                                <img src="<?php echo e(asset('Images/Member-Side/Fees/due_Date.png')); ?>" alt="Due Date"
                                    class="h-3 w-3 shrink-0 object-contain">

                                <span class="truncate">

                                    <?php echo e(\Carbon\Carbon::parse($fee->due_date)->format('M d, Y')); ?>


                                </span>

                            </div>


                            <!-- AMOUNT -->

                            <div class="shrink-0 text-right">

                                <span class="text-base font-bold text-gray-900">

                                    ₱<?php echo e(number_format($fee->amount, 2)); ?>


                                </span>

                            </div>

                        </div>


                        <!-- BUTTON -->

                        <div>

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
                                    class="w-full rounded-lg
                                           bg-[#123f5e]
                                           py-2
                                           text-[10px]
                                           font-semibold
                                           text-white
                                           transition
                                           hover:bg-[#0f3650]">

                                    Pay Now

                                </button>
                            <?php elseif($fee->payment->payment_status === 'pending'): ?>
                                <button disabled
                                    class="w-full rounded-lg
                                           bg-yellow-100
                                           py-2
                                           text-[10px]
                                           font-semibold
                                           text-yellow-700">

                                    Pending

                                </button>


                                <?php if($fee->payment->proof_of_payment): ?>
                                    <button type="button"
                                        onclick="openReceiptModal('<?php echo e(Storage::disk(config('filesystems.default'))->url($fee->payment->proof_of_payment)); ?>')"
                                        class="mt-1 w-full
                                               text-center
                                               text-[8px]
                                               font-medium
                                               text-[#123f5e]
                                               hover:underline">

                                        View Submission

                                    </button>
                                <?php endif; ?>
                            <?php elseif($fee->payment->payment_status === 'approved'): ?>
                                <button disabled
                                    class="w-full rounded-lg
                                           bg-gray-100
                                           py-2
                                           text-[10px]
                                           font-semibold
                                           text-gray-700">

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
                                    class="w-full rounded-lg
                                           bg-[#123f5e]
                                           py-2
                                           text-[10px]
                                           font-semibold
                                           text-white
                                           transition
                                           hover:bg-[#0f3650]">

                                    Pay Now

                                </button>
                            <?php endif; ?>

                        </div>

                    </div>

                </div>


            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <!-- EMPTY STATE -->

                <div
                    class="rounded-xl sm:rounded-2xl
                           border border-dashed border-gray-300
                           bg-white
                           py-10 sm:py-16
                           text-center
                           shadow-sm">

                    <div
                        class="mx-auto flex h-12 w-12 sm:h-16 sm:w-16
                               items-center justify-center
                               rounded-full
                               bg-gray-100">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 sm:h-8 sm:w-8 text-gray-400"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />

                        </svg>

                    </div>


                    <h3 class="mt-4 sm:mt-6 text-base sm:text-xl font-semibold text-gray-700">

                        No Due Payments

                    </h3>

                    <p class="mt-1.5 sm:mt-2 text-[10px] sm:text-sm text-gray-500">

                        You currently have no outstanding fees.

                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>


    <?php echo $__env->make('member.fees.partials.payment-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <!-- RECEIPT MODAL -->

    <div id="receiptModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-3 sm:p-4">

        <div class="w-full max-w-lg rounded-xl bg-white p-4 sm:p-5 shadow-xl">

            <div class="mb-3 sm:mb-4 flex items-center justify-between">

                <h2 class="text-base sm:text-lg font-semibold">

                    Payment Submission

                </h2>

                <button type="button" onclick="closeReceiptModal()" class="text-2xl text-gray-500 hover:text-red-500">

                    ×

                </button>

            </div>


            <img id="receiptImage" src="" class="w-full max-h-[70vh] rounded-lg object-contain">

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

                const paymentModal =
                    document.getElementById('paymentModal');

                const receiptModal =
                    document.getElementById('receiptModal');


                if (event.target === paymentModal) {

                    closePaymentModal();

                }


                if (event.target === receiptModal) {

                    closeReceiptModal();

                }

            });


            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    const paymentModal =
                        document.getElementById('paymentModal');

                    const receiptModal =
                        document.getElementById('receiptModal');


                    if (paymentModal &&
                        paymentModal.classList.contains('flex')) {

                        closePaymentModal();

                    }


                    if (receiptModal &&
                        receiptModal.classList.contains('flex')) {

                        closeReceiptModal();

                    }

                }

            });
        </script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/due-payments.blade.php ENDPATH**/ ?>