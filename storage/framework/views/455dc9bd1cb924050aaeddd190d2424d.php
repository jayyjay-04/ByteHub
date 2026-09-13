<div class="bg-white border border-[#133A50] rounded-xl overflow-hidden h-[408px]">

    <div class="h-full overflow-y-auto">

        <table class="w-full text-[12px]">

            <thead class="sticky top-0 bg-white z-20">

                <tr class="border-b border-[#133A50]">

                    <th class="px-3 py-3 text-left font-medium">
                        Name
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Email
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Student ID
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Year Level
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Section
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Role
                    </th>

                    <th class="px-3 py-3 text-left font-medium">
                        Status
                    </th>

                    <th class="px-3 py-3 text-center font-medium">
                        Actions
                    </th>

                </tr>

            </thead>


            <tbody>

                <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php

                        /*
                        |--------------------------------------------------------------------------
                        | Officer Restrictions
                        |--------------------------------------------------------------------------
                        */

                        $restricted =
                            auth()->user()->role === 'officer' && in_array($member->user->role, ['admin', 'officer']);

                        /*
|--------------------------------------------------------------------------
| Latest Payment
|--------------------------------------------------------------------------
*/

                        $latestPayment = $member->user->payments->sortByDesc('created_at')->first();

                        /*
|--------------------------------------------------------------------------
| Applicant Payment
|--------------------------------------------------------------------------
*/

                        $hasPendingPayment =
                            $member->user->status === 'pending' &&
                            $latestPayment &&
                            $latestPayment->payment_status === 'pending';

                        $isApplicant = $member->user->role === 'applicant';

                    ?>


                    <tr class="border-b border-[#d6dde5] hover:bg-gray-50 h-[52px]">


                        <!-- NAME -->

                        <td class="px-3 py-3">
                            <?php echo e($member->last_name); ?>, <?php echo e($member->first_name); ?>

                        </td>


                        <!-- EMAIL -->

                        <td class="px-3 py-3 text-gray-600 text-[11px]">

                            <?php echo e($member->user->email); ?>


                        </td>


                        <!-- STUDENT ID -->

                        <td class="px-3 py-3">

                            <?php echo e($member->student_number); ?>


                        </td>


                        <!-- YEAR LEVEL -->

                        <td class="px-3 py-3">

                            <?php echo e($member->year_level); ?>


                        </td>


                        <!-- SECTION -->

                        <td class="px-3 py-3">

                            <?php echo e($member->section); ?>


                        </td>


                        <!-- ROLE -->

                        <td class="px-3 py-3">

                            <?php switch($member->user->role):
                                case ('admin'): ?>
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-blue-100 text-blue-700">

                                        Admin

                                    </span>
                                <?php break; ?>

                                <?php case ('officer'): ?>
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-purple-100 text-purple-700">

                                        Officer

                                    </span>
                                <?php break; ?>

                                <?php case ('member'): ?>
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-green-100 text-green-700">

                                        Member

                                    </span>
                                <?php break; ?>

                                <?php case ('applicant'): ?>
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-yellow-100 text-yellow-700">

                                        Applicant

                                    </span>
                                <?php break; ?>
                            <?php endswitch; ?>

                        </td>


                        <!-- STATUS -->

                        <td class="px-3 py-3">

                            <?php switch($member->user->status):
                                case ('active'): ?>
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-green-100 text-green-700">

                                        Active

                                    </span>
                                <?php break; ?>

                                <?php case ('pending'): ?>
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-yellow-100 text-yellow-700">

                                        Pending

                                    </span>
                                <?php break; ?>

                                <?php case ('suspended'): ?>
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-red-100 text-red-700">

                                        Suspended

                                    </span>
                                <?php break; ?>

                                <?php case ('inactive'): ?>
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-gray-200 text-gray-700">

                                        Inactive

                                    </span>
                                <?php break; ?>
                            <?php endswitch; ?>

                        </td>

                        <!-- ACTIONS -->

                        <td class="px-3 py-3">

                            <div class="flex items-center justify-center gap-4">

                                <!-- VIEW DETAILS -->
                                <button type="button"
                                    onclick="openMemberModal(
    <?php echo \Illuminate\Support\Js::from($member->first_name . ' ' . $member->last_name)->toHtml() ?>,
    <?php echo \Illuminate\Support\Js::from($member->student_number)->toHtml() ?>,
    '<?php echo e($member->user->email); ?>',
    '<?php echo e($member->mobile_number ?? 'N/A'); ?>',
    '<?php echo e($member->facebook_link ?? 'N/A'); ?>',
    '<?php echo e($member->emergencyContact->guardian_name ?? 'N/A'); ?>',
    '<?php echo e($member->emergencyContact->contact_number ?? 'N/A'); ?>',
    <?php echo \Illuminate\Support\Js::from($member->emergencyContact ? $member->emergencyContact->street_address . ', ' . $member->emergencyContact->barangay . ', ' . $member->emergencyContact->city . ', ' . $member->emergencyContact->province : 'N/A')->toHtml() ?>,
    '<?php echo e($member->course ?? 'N/A'); ?>',
    '<?php echo e($member->year_level ?? 'N/A'); ?>',
    '<?php echo e($member->section ?? 'N/A'); ?>',
    '<?php echo e($member->user->role); ?>',
    '<?php echo e($member->user->officer_position); ?>',
    '<?php echo e($member->user->status); ?>',
    '<?php echo e($member->created_at->format('F d, Y h:i A')); ?>',
    '<?php echo e($member->membership_id ?? 'Not Assigned Yet'); ?>'
)"
                                    class="flex items-center justify-center transition hover:opacity-70"
                                    title="View Details" aria-label="View Details">

                                    <img src="<?php echo e(asset('Images/member-mngt-imgs/view.png')); ?>" alt="View Details"
                                        class="w-5 h-5 object-contain">

                                </button>


                                
                                <?php if($member->user->role !== 'admin'): ?>
                                    <!-- MANAGE MEMBERS -->
                                    <?php if(!$restricted): ?>
                                        <button type="button"
                                            onclick="openEditMemberModal(
                        '<?php echo e($member->id); ?>',
                        '<?php echo e($member->first_name); ?>',
                        '<?php echo e($member->middle_name); ?>',
                        '<?php echo e($member->last_name); ?>',
                        '<?php echo e($member->student_number); ?>',
                        '<?php echo e($member->mobile_number); ?>',
                        '<?php echo e($member->facebook_link); ?>',
                        '<?php echo e($member->course); ?>',
                        '<?php echo e($member->year_level); ?>',
                        '<?php echo e($member->section); ?>',
                        '<?php echo e($member->user->status); ?>',
                        '<?php echo e($member->user->role); ?>',
                        '<?php echo e($member->user->officer_position); ?>'
                    )"
                                            class="flex items-center justify-center transition hover:opacity-70"
                                            title="Manage Members" aria-label="Manage Members">

                                            <img src="<?php echo e(asset('Images/member-mngt-imgs/mem_profile_settings.png')); ?>"
                                                alt="Manage Members" class="w-5 h-5 object-contain">

                                        </button>
                                    <?php endif; ?>


                                    <!-- ARCHIVE -->
                                    <?php if(!$restricted): ?>
                                        <form action="<?php echo e(route('admin.members.destroy', $member->id)); ?>" method="POST"
                                            class="flex items-center"
                                            onsubmit="return confirm('Archive this user? The account can still be restored or permanently deleted later.')">

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button type="submit"
                                                class="flex items-center justify-center transition hover:opacity-70"
                                                title="Archive" aria-label="Archive">

                                                <img src="<?php echo e(asset('Images/member-mngt-imgs/Archive.png')); ?>"
                                                    alt="Archive" class="w-5 h-5 object-contain">

                                            </button>

                                        </form>
                                    <?php endif; ?>


                                    <!-- VIEW PAYMENT / RECEIPT SHORTCUT -->
                                    <?php if($isApplicant && $latestPayment): ?>
                                        <a href="<?php echo e(route('admin.fees.index', [
                                            'tab' => 'payments',
                                            'payment' => $latestPayment->id,
                                        ])); ?>"
                                            class="flex items-center justify-center transition hover:opacity-70"
                                            title="View Payment" aria-label="View Payment">

                                            <img src="<?php echo e(asset('Images/member-mngt-imgs/payment_shorcut.png')); ?>"
                                                alt="View Payment" class="w-5 h-5 object-contain">

                                        </a>
                                    <?php else: ?>
                                        <button type="button" disabled
                                            class="flex items-center justify-center cursor-not-allowed opacity-30"
                                            title="Payment Not Available" aria-label="Payment Not Available">

                                            <img src="<?php echo e(asset('Images/member-mngt-imgs/payment_shorcut.png')); ?>"
                                                alt="Payment Not Available" class="w-5 h-5 object-contain">

                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>

                            </div>

                        </td>

                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </tbody>

        </table>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/partials/members-table.blade.php ENDPATH**/ ?>