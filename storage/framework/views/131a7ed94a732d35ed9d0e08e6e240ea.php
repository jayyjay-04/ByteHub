<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Categorized Fee Transaction Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        h2,
        h3,
        p {
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 18px;
        }

        .header h3 {
            font-size: 15px;
            margin-top: 4px;
        }

        .header p {
            margin-top: 6px;
            font-size: 11px;
        }

        h4 {
            margin-top: 20px;
            margin-bottom: 8px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            font-size: 10px;
        }

        th {
            background: #e5e7eb;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .total {
            text-align: right;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .grand-total {
            margin-top: 20px;
            font-size: 13px;
            font-weight: bold;
            text-align: right;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>CS-BYTE Organization</h2>

        <h3>Categorized Fee Transaction Report</h3>

        <p>

            Generated on <?php echo e(now()->format('F d, Y h:i A')); ?>


        </p>

    </div>

    <?php

        $membership = $payments->where('fee_type', 'membership');

        $event = $payments->where('fee_type', 'event');

        $merchandise = $payments->where('fee_type', 'merchandise');

    ?>

    <?php $__currentLoopData = [
        'Membership Fees' => $membership,
        'Event Fees' => $event,
        'Merchandise Fees' => $merchandise,
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $title => $records): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <h4><?php echo e($title); ?></h4>

        <table>

            <thead>

                <tr>

                    <th>#</th>

                    <th>Member</th>

                    <th>Fee</th>

                    <th>Amount</th>

                    <th>Date Paid</th>

                </tr>

            </thead>

            <tbody>

                <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>

                        <td class="text-center">

                            <?php echo e($loop->iteration); ?>


                        </td>

                        <td>

                            <?php echo e($payment->user->memberProfile->last_name ?? ''); ?>,
                            <?php echo e($payment->user->memberProfile->first_name ?? ''); ?>


                        </td>

                        <td>

                            <?php echo e($payment->payment_title); ?>


                        </td>

                        <td class="text-center">

                            ₱<?php echo e(number_format($payment->amount, 2)); ?>


                        </td>

                        <td class="text-center">

                            <?php echo e(optional($payment->approved_at)->format('F d, Y')); ?>


                        </td>

                    </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <tr>

                        <td colspan="5" class="text-center">

                            No records found.

                        </td>

                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

        <div class="total">

            Total <?php echo e($title); ?>:
            ₱<?php echo e(number_format($records->sum('amount'), 2)); ?>


        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="grand-total">

        Grand Total Collection:
        ₱<?php echo e(number_format($payments->sum('amount'), 2)); ?>


    </div>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/reports/categorized-fee-transactions.blade.php ENDPATH**/ ?>