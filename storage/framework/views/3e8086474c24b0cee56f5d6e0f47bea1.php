<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <title>Complete Member List</title>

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

        <h3>Complete Member List</h3>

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

                <th>Email</th>

                <th>Mobile</th>

                <th>Course</th>

                <th>Year</th>

                <th>Section</th>

                <th>Role</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>

                    <td class="text-center">

                        <?php echo e($loop->iteration); ?>


                    </td>

                    <td>

                        <?php echo e($member->memberProfile->membership_id ?? '-'); ?>


                    </td>

                    <td>

                        <?php echo e($member->memberProfile->student_number ?? '-'); ?>


                    </td>

                    <td>

                        <?php echo e($member->memberProfile->last_name ?? ''); ?>,
                        <?php echo e($member->memberProfile->first_name ?? ''); ?>

                        <?php echo e($member->memberProfile->middle_name ?? ''); ?>


                    </td>

                    <td>

                        <?php echo e($member->email); ?>


                    </td>

                    <td>

                        <?php echo e($member->memberProfile->mobile_number ?? '-'); ?>


                    </td>

                    <td>

                        <?php echo e($member->memberProfile->course ?? '-'); ?>


                    </td>

                    <td class="text-center">

                        <?php echo e($member->memberProfile->year_level ?? '-'); ?>


                    </td>

                    <td class="text-center">

                        <?php echo e($member->memberProfile->section ?? '-'); ?>


                    </td>

                    <td class="text-center">

                        <?php echo e(ucfirst($member->role)); ?>


                    </td>

                    <td class="text-center">

                        <?php echo e(ucfirst($member->status)); ?>


                    </td>

                </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <tr>

                    <td colspan="11" class="text-center">

                        No members found.

                    </td>

                </tr>
            <?php endif; ?>

        </tbody>

    </table>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/reports/complete-member-list.blade.php ENDPATH**/ ?>