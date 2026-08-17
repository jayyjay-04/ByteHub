<?php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
?>

<?php
    $tab = request('tab', 'payments');
?>

<div class="bg-white rounded-xl shadow border h-full flex flex-col overflow-hidden">

    <!-- TABS -->

    <div class="border-b flex-shrink-0">

        <div class="flex items-center">

            <a href="<?php echo e(route('admin.fees.index', ['tab' => 'fees'])); ?>"
                class="px-5 py-3 text-sm font-medium
                <?php echo e($tab == 'fees' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]'); ?>">

                Create Fee

            </a>

            <a href="<?php echo e(route('admin.fees.index', ['tab' => 'payments'])); ?>"
                class="px-5 py-3 text-sm font-medium
                <?php echo e($tab == 'payments' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]'); ?>">

                Fee Payments

            </a>

            <a href="<?php echo e(route('admin.fees.index', ['tab' => 'expenses'])); ?>"
                class="px-5 py-3 text-sm font-medium
                <?php echo e($tab == 'expenses' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]'); ?>">

                Expenses

            </a>

            <a href="<?php echo e(route('admin.fees.index', ['tab' => 'qr'])); ?>"
                class="px-5 py-3 text-sm font-medium
                <?php echo e($tab == 'qr' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]'); ?>">

                Change Payment QR

            </a>

        </div>

    </div>


    <!-- HEADER -->

    <div class="p-4 border-b flex-shrink-0">

        <h2 class="font-semibold text-sm text-gray-800">

            Expense Records

        </h2>

        <p class="text-xs text-gray-500 mt-1">

            View and manage organization expenses.

        </p>

    </div>


    <!-- FILTERS -->

    <div class="p-4 border-b flex-shrink-0">

        <div class="flex flex-wrap items-center gap-3">

            <div class="relative">

                <img src="<?php echo e(asset('Images/event-mngt-imgs/search (1).png')); ?>" alt="Search"
                    class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                <input type="text" name="search" placeholder="Search expenses..."
                    class="h-10 w-64 border rounded-lg pl-11 pr-4 text-sm">

            </div>


            <select name="category" class="h-10 w-40 border rounded-lg px-3 text-sm">

                <option value="">All Category</option>
                <option value="Event">Event</option>
                <option value="Equipment">Equipment</option>
                <option value="Marketing">Marketing</option>
                <option value="Transportation">Transportation</option>
                <option value="Food">Food</option>
                <option value="Printing">Printing</option>
                <option value="Miscellaneous">Miscellaneous</option>

            </select>


            <select name="status" class="h-10 w-36 border rounded-lg px-3 text-sm">

                <option value="">All Status</option>
                <option value="approved">Approved</option>
                <option value="pending">Pending</option>
                <option value="rejected">Rejected</option>

            </select>


            <input type="date" class="h-10 border rounded-lg px-3 text-sm">


            <input type="date" class="h-10 border rounded-lg px-3 text-sm">


            <button type="button" onclick="document.getElementById('addExpenseModal').classList.remove('hidden')"
                class="ml-auto h-10 px-4 bg-[#123f5e] text-white rounded-lg text-sm">

                + Add Expense

            </button>

        </div>

    </div>


    <!-- TABLE -->

    <div class="flex-1 p-4 overflow-hidden">

        <div class="h-[400px] border border-[#133A50] rounded-xl overflow-hidden">

            <div class="h-full overflow-y-auto">

                <table class="w-full text-[12px]">

                    <thead class="sticky top-0 bg-white z-20">

                        <tr class="border-b border-[#133A50]">

                            <th class="px-4 py-3 text-left font-medium">

                                Date

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Title

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Description

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Category

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Amount

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Recorded By

                            </th>

                            <th class="px-4 py-3 text-left font-medium">

                                Status

                            </th>

                            <th class="px-4 py-3 text-center font-medium">

                                Actions

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-[#d6dde5] hover:bg-gray-50 h-[54px]">

                                <td class="px-4 py-3">

                                    <?php echo e(\Carbon\Carbon::parse($expense->expense_date)->format('F d, Y')); ?>


                                </td>

                                <td class="px-4 py-3">

                                    <?php echo e($expense->title); ?>


                                </td>

                                <td class="px-4 py-3">

                                    <?php echo e(Str::limit($expense->description, 40)); ?>


                                </td>


                                <td class="px-4 py-3">

                                    <?php echo e($expense->category); ?>


                                </td>


                                <td class="px-4 py-3">

                                    ₱<?php echo e(number_format($expense->amount, 2)); ?>


                                </td>


                                <td class="px-4 py-3">

                                    <?php echo e($expense->creator?->memberProfile?->first_name ?? ''); ?>

                                    <?php echo e($expense->creator?->memberProfile?->last_name ?? ''); ?>


                                </td>


                                <td class="px-4 py-3">

                                    <?php if($expense->status == 'approved'): ?>
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-green-100 text-green-700">

                                            Approved

                                        </span>
                                    <?php elseif($expense->status == 'pending'): ?>
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-yellow-100 text-yellow-700">

                                            Pending

                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-red-100 text-red-700">

                                            Rejected

                                        </span>
                                    <?php endif; ?>

                                </td>


                                <td class="px-4 py-3 text-center">

                                    <div class="relative inline-block">

                                        <!-- VIEW BUTTON -->

                                        <button
                                            class="h-7 px-3 border border-[#133A50] rounded text-[11px] hover:bg-gray-50">

                                            View

                                        </button>


                                        <!-- 3 DOTS -->

                                        <button onclick="toggleExpenseMenu('<?php echo e($expense->id); ?>')"
                                            class="ml-1 h-7 w-7 hover:bg-gray-50">

                                            ⋮

                                        </button>


                                        <!-- DROPDOWN -->

                                        <div id="expense-menu-<?php echo e($expense->id); ?>"
                                            class="hidden absolute right-0 mt-1 w-36 bg-white border rounded-lg shadow-lg z-50">

                                            <button
                                                onclick="openExpenseEditModal(
                    '<?php echo e($expense->id); ?>',
                    '<?php echo e($expense->title); ?>',
                    '<?php echo e($expense->category); ?>',
                    '<?php echo e($expense->amount); ?>',
                    '<?php echo e($expense->expense_date); ?>',
                    '<?php echo e($expense->status); ?>',
                    '<?php echo e($expense->description); ?>'
                )"
                                                class="block w-full text-left px-4 py-2 text-xs hover:bg-gray-100">

                                                Edit Expense

                                            </button>


                                            <form action="<?php echo e(route('admin.expenses.destroy', $expense->id)); ?>"
                                                method="POST" onsubmit="return confirm('Delete expense record?')">

                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>

                                                <button type="submit"
                                                    class="block w-full text-left px-4 py-2 text-xs text-red-600 hover:bg-gray-100">

                                                    Delete Record

                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>

                                <td colspan="8" class="py-10 text-center text-gray-500">

                                    No expenses found.

                                </td>

                            </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- EXPORT -->

        <div class="p-4 flex justify-end flex-shrink-0 border-t">

            <button type="button" onclick="openExpenseReportModal()"
                class="h-10 px-5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm">

                Generate Report

            </button>

        </div>

    </div>


</div>

<script>
    function toggleExpenseMenu(id) {

        const menu =
            document.getElementById(
                'expense-menu-' + id
            );

        document.querySelectorAll('[id^="expense-menu-"]')
            .forEach(item => {

                if (item !== menu) {

                    item.classList.add('hidden');

                }

            });

        menu.classList.toggle('hidden');

    }


    document.addEventListener('click', function(event) {

        if (
            !event.target.closest('.relative')
        ) {

            document
                .querySelectorAll('[id^="expense-menu-"]')
                .forEach(menu => {

                    menu.classList.add('hidden');

                });

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/partials/expenses.blade.php ENDPATH**/ ?>