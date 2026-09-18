

<?php $__env->startSection('page-title', 'Fee Management'); ?>

<?php $__env->startSection('content'); ?>

    <?php if (isset($component)) { $__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-error','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3)): ?>
<?php $attributes = $__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3; ?>
<?php unset($__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3)): ?>
<?php $component = $__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3; ?>
<?php unset($__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal9d684e94d8294933a712f81f8101e557 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d684e94d8294933a712f81f8101e557 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-success','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-success'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d684e94d8294933a712f81f8101e557)): ?>
<?php $attributes = $__attributesOriginal9d684e94d8294933a712f81f8101e557; ?>
<?php unset($__attributesOriginal9d684e94d8294933a712f81f8101e557); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d684e94d8294933a712f81f8101e557)): ?>
<?php $component = $__componentOriginal9d684e94d8294933a712f81f8101e557; ?>
<?php unset($__componentOriginal9d684e94d8294933a712f81f8101e557); ?>
<?php endif; ?>

    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-2">

        <!-- HEADER -->

        <div class="flex-shrink-0">

            <h1 class="text-4xl font-bold text-gray-900">

                Fee Management

            </h1>

            <p class="text-gray-500 mt-1">

                Manage and monitor member fees, payments, and expenses.

            </p>

        </div>

        <!-- STATISTICS -->

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 flex-shrink-0">

            <!-- TOTAL COLLECTED -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center overflow-hidden">

                    <img src="<?php echo e(asset('Images/fee-management/total-collected.png')); ?>" alt="Total Collected"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Total Collected
                    </p>

                    <h2 class="font-bold text-base">
                        ₱<?php echo e(number_format($totalCollected, 2)); ?>

                    </h2>

                    <p class="text-[10px] text-gray-400">
                        This Year
                    </p>

                </div>

            </div>

            <!-- PENDING -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center overflow-hidden">

                    <img src="<?php echo e(asset('Images/fee-management/pending-payments.png')); ?>" alt="Pending Payments"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Pending Payments
                    </p>

                    <h2 class="font-bold text-base">
                        <?php echo e($pendingPayments); ?>

                    </h2>

                    <p class="text-[10px] text-gray-400">
                        Needs Verification
                    </p>

                </div>

            </div>

            <!-- VERIFIED -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center overflow-hidden">

                    <img src="<?php echo e(asset('Images/fee-management/verified-payments.png')); ?>" alt="Verified Payments"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Verified Payments
                    </p>

                    <h2 class="font-bold text-base">
                        <?php echo e($verifiedPayments); ?>

                    </h2>

                    <p class="text-[10px] text-gray-400">
                        This Year
                    </p>

                </div>

            </div>

            <!-- REJECTED -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center overflow-hidden">

                    <img src="<?php echo e(asset('Images/fee-management/rejected-payments.png')); ?>" alt="Rejected Payments"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Rejected Payments
                    </p>

                    <h2 class="font-bold text-base">
                        <?php echo e($rejectedPayments); ?>

                    </h2>

                    <p class="text-[10px] text-gray-400">
                        This Year
                    </p>

                </div>

            </div>

            <!-- TOTAL EXPENSES -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center overflow-hidden">

                    <img src="<?php echo e(asset('Images/fee-management/total-expences.png')); ?>" alt="Total Expenses"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Total Expenses
                    </p>

                    <h2 class="font-bold text-base">
                        ₱<?php echo e(number_format($totalExpenses, 2)); ?>

                    </h2>

                    <p class="text-[10px] text-gray-400">
                        This Year
                    </p>

                </div>

            </div>

        </div>

        <?php

            $tab = request('tab', 'fees');

        ?>

        <div class="flex-shrink-0">

            <?php if($tab == 'fees'): ?>
                <?php echo $__env->make('admin.fees.partials.create-fees', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php elseif($tab == 'payments'): ?>
                <?php echo $__env->make('admin.fees.partials.payments', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php elseif($tab == 'expenses'): ?>
                <?php echo $__env->make('admin.fees.partials.expenses', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php elseif($tab == 'qr'): ?>
                <?php echo $__env->make('admin.fees.partials.change-payment-qr', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>

        </div>

        <?php echo $__env->make('admin.fees.modals.payment-details-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.fees.modals.create-fee-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.fees.modals.edit-fee-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.fees.modals.view-fee-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.fees.modals.edit-payment-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.fees.modals.image-preview-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.fees.modals.add-expense-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.fees.modals.edit-expense-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const successAlert = document.getElementById('successAlert');

                if (successAlert) {

                    setTimeout(() => {

                        successAlert.style.transition = 'opacity .5s';

                        successAlert.style.opacity = '0';

                        setTimeout(() => {

                            successAlert.remove();

                        }, 500);

                    }, 5000);

                }


                /*
                |--------------------------------------------------------------------------
                | Automatically Open Payment Modal
                |--------------------------------------------------------------------------
                */

                <?php if(request('payment') && request('tab') === 'payments'): ?>

                    <?php
                        $selectedPayment = $payments->firstWhere('id', request('payment'));

                        $selectedProofUrl = null;

                        if ($selectedPayment && $selectedPayment->proof_of_payment) {
                            $selectedProofUrl = \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($selectedPayment->proof_of_payment);
                        }

                        $selectedCorUrl = null;

                        if ($selectedPayment && $selectedPayment->cor_document) {
                            $selectedCorUrl = \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($selectedPayment->cor_document);
                        }
                    ?>

                    <?php if($selectedPayment): ?>

                        openPaymentModal(
                            <?php echo json_encode($selectedPayment->id, 15, 512) ?>,

                            <?php echo json_encode(
                                ($selectedPayment->user?->memberProfile?->first_name ?? 'Unknown') .
                                    ' ' .
                                    ($selectedPayment->user?->memberProfile?->last_name ?? ''), 15, 512) ?>,

                            <?php echo json_encode($selectedPayment->fee_type, 15, 512) ?>,

                            <?php echo json_encode($selectedPayment->payment_title, 15, 512) ?>,

                            <?php echo json_encode($selectedPayment->amount, 15, 512) ?>,

                            <?php echo json_encode($selectedPayment->payment_method, 15, 512) ?>,

                            <?php echo json_encode($selectedPayment->reference_number, 15, 512) ?>,

                            <?php echo json_encode($selectedPayment->created_at ? $selectedPayment->created_at->format('M d, Y h:i A') : '', 512) ?>,

                            <?php echo json_encode($selectedPayment->approved_at ? $selectedPayment->approved_at->format('M d, Y h:i A') : '', 512) ?>,

                            <?php echo json_encode($selectedPayment->approver?->username ?? '', 15, 512) ?>,

                            <?php echo json_encode($selectedProofUrl, 15, 512) ?>,

                            <?php echo json_encode($selectedCorUrl, 15, 512) ?>
                        );
                    <?php endif; ?>
                <?php endif; ?>

            });
        </script>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/index.blade.php ENDPATH**/ ?>