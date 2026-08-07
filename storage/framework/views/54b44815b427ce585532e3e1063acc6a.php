<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Financial Summary Report</title>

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
            margin-bottom: 18px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 7px;
            font-size: 10px;
        }

        th {
            background: #e5e7eb;
            text-align: center;
            font-weight: bold;
        }

        td:last-child {
            text-align: right;
        }

        .section-title {
            margin: 20px 0 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .bold {
            font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>CS-BYTE Organization</h2>

        <h3>Financial Summary Report</h3>

        <p>

            Generated on <?php echo e(now()->format('F d, Y h:i A')); ?>


        </p>

    </div>

    <div class="section-title">

        Financial Summary

    </div>

    <table>

        <thead>

            <tr>

                <th>Description</th>

                <th>Amount</th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>Membership Fee Collections</td>

                <td>₱<?php echo e(number_format($membershipTotal, 2)); ?></td>

            </tr>

            <tr>

                <td>Event Fee Collections</td>

                <td>₱<?php echo e(number_format($eventTotal, 2)); ?></td>

            </tr>

            <tr>

                <td>Merchandise Fee Collections</td>

                <td>₱<?php echo e(number_format($merchandiseTotal, 2)); ?></td>

            </tr>

            <tr class="bold">

                <td>Total Collected Funds</td>

                <td>₱<?php echo e(number_format($totalCollected, 2)); ?></td>

            </tr>

            <tr>

                <td>Total Expenses</td>

                <td>₱<?php echo e(number_format($expensesTotal, 2)); ?></td>

            </tr>

            <tr class="bold">

                <td>Remaining Balance</td>

                <td>₱<?php echo e(number_format($remainingBalance, 2)); ?></td>

            </tr>

        </tbody>

    </table>

    <div class="section-title">

        Payment Statistics

    </div>

    <table>

        <thead>

            <tr>

                <th>Item</th>

                <th>Count</th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>Approved Payments</td>

                <td><?php echo e($approvedCount); ?></td>

            </tr>

            <tr>

                <td>Pending Payments</td>

                <td><?php echo e($pendingCount); ?></td>

            </tr>

            <tr>

                <td>Rejected Payments</td>

                <td><?php echo e($rejectedCount); ?></td>

            </tr>

            <tr>

                <td>Expense Records</td>

                <td><?php echo e($expenseCount); ?></td>

            </tr>

        </tbody>

    </table>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/reports/financial-summary.blade.php ENDPATH**/ ?>