<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>

        <?php echo e($type === 'attendance' ? 'Event Attendance Report' : 'Event Participant List'); ?>


    </title>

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

        .details {
            margin-bottom: 18px;
            line-height: 1.8;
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

        .summary {
            margin-top: 18px;
            line-height: 1.8;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>

            CS-BYTE Organization

        </h2>

        <h3>

            <?php echo e($type === 'attendance' ? 'Event Attendance Report' : 'Event Participant List'); ?>


        </h3>

        <p>

            Generated on <?php echo e(now()->format('F d, Y h:i A')); ?>


        </p>

    </div>

    <div class="details">

        <p>

            <strong>Event:</strong>

            <?php echo e($event->title); ?>


        </p>

        <p>

            <strong>Date:</strong>

            <?php echo e(\Carbon\Carbon::parse($event->event_date)->format('F d, Y')); ?>


        </p>

        <p>

            <strong>Venue:</strong>

            <?php echo e($event->venue); ?>


        </p>

        <p>

            <strong>Event Fee:</strong>

            ₱<?php echo e(number_format($event->event_fee ?? 0, 2)); ?>


        </p>

    </div>

    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Membership ID</th>

                <th>Student No.</th>

                <th>Full Name</th>

                <th>Registered Date</th>

                <th>Recorded Date</th>

                <th>Recorded Time</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            <?php $__empty_1 = true; $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $participant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>

                    <td class="text-center">

                        <?php echo e($loop->iteration); ?>


                    </td>

                    <td>

                        <?php echo e($participant['membership_id'] ?? '-'); ?>


                    </td>

                    <td>

                        <?php echo e($participant['student_number']); ?>


                    </td>

                    <td>

                        <?php echo e($participant['name']); ?>


                    </td>

                    <td>

                        <?php echo e($participant['date']->format('F d, Y')); ?>


                    </td>

                    <td>

                        <?php if(isset($participant['recorded_date']) && $participant['recorded_date']): ?>
                            <?php echo e($participant['recorded_date']->format('F d, Y')); ?>

                        <?php else: ?>
                            -
                        <?php endif; ?>

                    </td>

                    <td>
                        <?php echo e($participant['recorded_time'] ? $participant['recorded_time']->format('h:i A') : '-'); ?>

                    </td>

                    <td class="text-center">

                        <?php echo e(ucfirst($participant['status'])); ?>


                    </td>

                </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <tr>

                    <td colspan="8" class="text-center">

                        No participants found.

                    </td>

                </tr>
            <?php endif; ?>

        </tbody>

    </table>

    <?php if($type === 'attendance'): ?>
        <div class="summary">

            <p>

                <strong>Total Registered:</strong>

                <?php echo e($participants->count()); ?>


            </p>

            <p>

                <strong>Total Attended:</strong>

                <?php echo e($participants->where('status', 'attended')->count()); ?>


            </p>

            <p>

                <strong>Total Absent:</strong>

                <?php echo e($participants->where('status', 'absent')->count()); ?>


            </p>

        </div>
    <?php endif; ?>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/reports/event-report.blade.php ENDPATH**/ ?>