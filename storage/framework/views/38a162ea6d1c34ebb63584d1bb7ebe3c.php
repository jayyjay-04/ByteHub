

<?php
    use Illuminate\Support\Facades\Storage;
?>

<?php $__env->startSection('title', 'Payment Center'); ?>

<?php $__env->startSection('content'); ?>
    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-1 sm:pr-2">

        <!-- BANNER -->

        <div
            class="relative mb-5 min-h-[110px] overflow-hidden rounded-2xl bg-[#123f5e] text-white shadow-lg sm:mb-7 sm:min-h-[130px]">

            <!-- BACKGROUND -->

            <div class="absolute inset-0 z-0">

                <img src="<?php echo e(asset('Images/Member-Side/Fees/fees_headerBG.png')); ?>" alt="Fees Header"
                    class="h-full w-full object-cover">

            </div>

            <!-- CONTENT -->

            <div
                class="relative z-10 flex min-h-[110px] items-center justify-between gap-4 px-4 py-4 sm:min-h-[130px] sm:gap-5 sm:px-6 sm:py-5 lg:px-8 lg:py-6">

                <!-- LEFT SIDE -->

                <div class="min-w-0 flex-1">

                    <h1 class="text-xl font-bold sm:text-2xl">

                        Payment Center

                    </h1>

                    <p class="mt-1 text-[10px] leading-4 text-white/80 sm:mt-2 sm:text-sm sm:leading-normal">

                        Manage your fee payments and track transaction status.

                    </p>

                </div>

                <!-- PAYMENT QR -->

                <div class="flex shrink-0 items-center justify-center">

                    <div id="paymentQrPreview"
                        class="flex w-[90px] cursor-pointer flex-col items-center rounded-lg bg-white p-1.5 shadow-lg transition hover:scale-105 sm:w-[110px] sm:rounded-xl sm:p-2 lg:w-[130px] lg:p-2">

                        <?php if($paymentQr && $paymentQr->qr_code): ?>
                            <img src="<?php echo e(Storage::disk(config('filesystems.default'))->url($paymentQr->qr_code)); ?>"
                                alt="Payment QR Code"
                                class="h-[60px] w-[60px] object-contain sm:h-20 sm:w-20 lg:h-24 lg:w-24">
                        <?php else: ?>
                            <div
                                class="flex h-[60px] w-[60px] items-center justify-center text-[9px] text-gray-400 sm:h-20 sm:w-20 lg:h-24 lg:w-24">

                                No QR

                            </div>
                        <?php endif; ?>

                        <p
                            class="mt-1 w-full text-center text-[7px] leading-tight text-gray-700 sm:mt-1.5 sm:text-[9px] lg:text-[10px]">

                            View Payment QR

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- PAYMENT QR MODAL -->

        <div id="paymentQrModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60">

            <div class="relative rounded-2xl bg-white p-6">

                <button id="closePaymentQrModal" class="absolute right-4 top-3 text-3xl text-red-500">

                    ×

                </button>

                <?php if($paymentQr && $paymentQr->qr_code): ?>
                    <img src="<?php echo e(Storage::disk(config('filesystems.default'))->url($paymentQr->qr_code)); ?>"
                        alt="Payment QR Code" class="h-96 w-96 object-contain">
                <?php endif; ?>

                <p class="mt-4 text-center text-lg font-semibold">

                    Online Payment QR

                </p>

                <?php if($paymentQr && $paymentQr->contact_number): ?>
                    <p class="text-center text-gray-500">

                        <?php echo e($paymentQr->contact_number); ?>


                    </p>
                <?php endif; ?>

            </div>

        </div>

        <!-- DUE PAYMENTS -->

        <div class="flex-shrink-0">

            <!-- HEADER -->

            <div class="mb-3 flex items-center justify-between gap-2 sm:mb-4">

                <h2 class="text-base font-bold text-gray-900 sm:text-xl">

                    Due Payments

                </h2>

                <a href="<?php echo e(route('member.fees.due')); ?>"
                    class="inline-flex shrink-0 items-center gap-1 text-[8px] font-semibold text-[#2563eb] transition hover:underline sm:gap-2 sm:text-sm">

                    <span class="sm:inline">

                        View All Due Payments

                    </span>

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />

                    </svg>

                </a>

            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                <?php echo $__env->make('member.fees.partials.due-payments', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            </div>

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

    <script>
        const paymentQrPreview =
            document.getElementById('paymentQrPreview');

        const paymentQrModal =
            document.getElementById('paymentQrModal');

        const closePaymentQrModal =
            document.getElementById('closePaymentQrModal');


        if (paymentQrPreview) {

            paymentQrPreview.addEventListener('click', function() {

                paymentQrModal.classList.remove('hidden');

            });

        }


        if (closePaymentQrModal) {

            closePaymentQrModal.addEventListener('click', function() {

                paymentQrModal.classList.add('hidden');

            });

        }


        if (paymentQrModal) {

            paymentQrModal.addEventListener('click', function(event) {

                if (event.target === paymentQrModal) {

                    paymentQrModal.classList.add('hidden');

                }

            });

        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/index.blade.php ENDPATH**/ ?>