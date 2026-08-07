<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Expense Records Report</title>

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
        }

        th {
            background: #e5e7eb;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>CS-BYTE Organization</h2>

        <h3>Expense Records Report</h3>

        <p>

            Status:
            <?php echo e($status); ?>


        </p>

        <p>

            Generated on <?php echo e(now()->format('F d, Y h:i A')); ?>


        </p>

    </div>

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Date</th>

                <th>Description</th>

                <th>Category</th>

                <th>Amount</th>

                <th>Recorded By</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>

                    <td class="text-center">

                        <?php echo e($loop->iteration); ?>


                    </td>

                    <td class="text-center">

                        <?php echo e(\Carbon\Carbon::parse($expense->expense_date)->format('F d, Y')); ?>


                    </td>

                    <td>

                        <?php echo e($expense->description); ?>


                    </td>

                    <td>

                        <?php echo e($expense->category); ?>


                    </td>

                    <td class="text-center">

                        ₱<?php echo e(number_format($expense->amount, 2)); ?>


                    </td>

                    <td>

                        <?php echo e($expense->creator->memberProfile->fullName() ?? '-'); ?>


                    </td>

                    <td class="text-center">

                        <?php echo e(ucfirst($expense->status)); ?>


                    </td>

                </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <tr>

                    <td colspan="7" class="text-center">

                        No expense records found.

                    </td>

                </tr>
            <?php endif; ?>

        </tbody>

    </table>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/reports/expense-records.blade.php ENDPATH**/ ?>