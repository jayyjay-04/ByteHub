<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Member Payment Status Report</title>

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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            font-size: 10px;
            vertical-align: middle;
        }

        th {
            background: #e5e7eb;
            font-weight: bold;
            text-align: center;
        }

        td {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>CS-BYTE Organization</h2>

        <h3>Member Payment Status Report</h3>

        <p>

            Payment Status:
            <?php echo e($paymentStatus); ?>


        </p>

        <p>

            Generated on <?php echo e(now()->format('F d, Y h:i A')); ?>


        </p>

    </div>

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Membership ID</th>

                <th>Student No.</th>

                <th>Full Name</th>

                <th>Fee Type</th>

                <th>Fee</th>

                <th>Amount</th>

                <th>Status</th>

                <th>Date Paid</th>

            </tr>

        </thead>

        <tbody>

            <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>

                    <td class="text-center">

                        <?php echo e($loop->iteration); ?>


                    </td>

                    <td>

                        <?php echo e($payment->user->memberProfile->membership_id ?? '-'); ?>


                    </td>

                    <td>

                        <?php echo e($payment->user->memberProfile->student_number ?? '-'); ?>


                    </td>

                    <td>

                        <?php echo e($payment->user->memberProfile->last_name ?? ''); ?>,
                        <?php echo e($payment->user->memberProfile->first_name ?? ''); ?>


                    </td>

                    <td>

                        <?php echo e(ucfirst($payment->fee_type)); ?>


                    </td>

                    <td>

                        <?php echo e($payment->payment_title); ?>


                    </td>

                    <td class="text-center">

                        ₱<?php echo e(number_format($payment->amount, 2)); ?>


                    </td>

                    <td class="text-center">

                        <?php echo e(ucfirst($payment->payment_status)); ?>


                    </td>

                    <td class="text-center">

                        <?php echo e($payment->approved_at ? $payment->approved_at->format('F d, Y') : '-'); ?>


                    </td>

                </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <tr>

                    <td colspan="9" class="text-center">

                        No payment records found.

                    </td>

                </tr>
            <?php endif; ?>

        </tbody>

    </table>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/reports/member-payment-status.blade.php ENDPATH**/ ?>