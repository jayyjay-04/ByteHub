<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Member Report</title>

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
            margin-bottom: 18px;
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
            font-size: 10px;
        }

        .filters {
            border: 1px solid #999;
            padding: 8px 10px;
            margin-bottom: 15px;
        }

        .filters-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .filter-row {
            width: 100%;
        }

        .filter {
            display: inline-block;
            width: 18%;
            margin-right: 1%;
            vertical-align: top;
        }

        .filter-label {
            font-size: 8px;
            color: #666;
            margin-bottom: 2px;
        }

        .filter-value {
            font-size: 9px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            font-size: 9px;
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

        .summary {
            margin-top: 10px;
            font-size: 10px;
            text-align: right;
        }
    </style>

</head>

<body>

    <!-- HEADER -->

    <div class="header">

        <h2>
            CS-BYTE Organization
        </h2>

        <h3>
            Member Report
        </h3>

        <p>
            As of <?php echo e(now()->format('F d, Y h:i A')); ?>

        </p>

    </div>


    <!-- APPLIED FILTERS -->

    <div class="filters">

        <div class="filters-title">
            Applied Filters
        </div>

        <div class="filter-row">

            <!-- SEARCH -->

            <div class="filter">

                <div class="filter-label">
                    Search
                </div>

                <div class="filter-value">
                    <?php echo e($filters['search'] ?: 'All'); ?>

                </div>

            </div>


            <!-- YEAR LEVEL -->

            <div class="filter">

                <div class="filter-label">
                    Year Level
                </div>

                <div class="filter-value">
                    <?php echo e($filters['year_level'] ?: 'All'); ?>

                </div>

            </div>


            <!-- SECTION -->

            <div class="filter">

                <div class="filter-label">
                    Section
                </div>

                <div class="filter-value">
                    <?php echo e($filters['section'] ?: 'All'); ?>

                </div>

            </div>


            <!-- ROLE -->

            <div class="filter">

                <div class="filter-label">
                    Role
                </div>

                <div class="filter-value">
                    <?php echo e($filters['role'] ? ucfirst($filters['role']) : 'All'); ?>

                </div>

            </div>


            <!-- STATUS -->

            <div class="filter">

                <div class="filter-label">
                    Status
                </div>

                <div class="filter-value">
                    <?php echo e($filters['status'] ? ucfirst($filters['status']) : 'All'); ?>

                </div>

            </div>

        </div>

    </div>


    <!-- MEMBER TABLE -->

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Membership ID</th>

                <th>Student No.</th>

                <th>Full Name</th>

                <th>Email</th>

                <th>Mobile</th>

                <th>Year</th>

                <th>Section</th>

                <th>Role</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>

                    <!-- NUMBER -->

                    <td class="text-center">

                        <?php echo e($loop->iteration); ?>


                    </td>


                    <!-- MEMBERSHIP ID -->

                    <td>

                        <?php echo e($member->membership_id ?? '-'); ?>


                    </td>


                    <!-- STUDENT NUMBER -->

                    <td>

                        <?php echo e($member->student_number ?? '-'); ?>


                    </td>


                    <!-- FULL NAME -->

                    <td>

                        <?php echo e($member->last_name ?? ''); ?>,
                        <?php echo e($member->first_name ?? ''); ?>

                        <?php echo e($member->middle_name ?? ''); ?>


                    </td>


                    <!-- EMAIL -->

                    <td>

                        <?php echo e($member->user->email ?? '-'); ?>


                    </td>


                    <!-- MOBILE -->

                    <td>

                        <?php echo e($member->mobile_number ?? '-'); ?>


                    </td>

                    <!-- YEAR -->

                    <td class="text-center">

                        <?php echo e($member->year_level ?? '-'); ?>


                    </td>


                    <!-- SECTION -->

                    <td class="text-center">

                        <?php echo e($member->section ?? '-'); ?>


                    </td>


                    <!-- ROLE -->

                    <td class="text-center">

                        <?php echo e($member->user ? ucfirst($member->user->role) : '-'); ?>


                    </td>


                    <!-- STATUS -->

                    <td class="text-center">

                        <?php echo e($member->user ? ucfirst($member->user->status) : '-'); ?>


                    </td>

                </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <tr>

                    <td colspan="10" class="text-center">

                        No members found matching the selected filters.

                    </td>

                </tr>
            <?php endif; ?>

        </tbody>

    </table>


    <!-- SUMMARY -->

    <div class="summary">

        Total Records:
        <strong><?php echo e($members->count()); ?></strong>

    </div>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/reports/complete-member-list.blade.php ENDPATH**/ ?>