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
                    <tr class="border-b border-[#d6dde5] hover:bg-gray-50 h-[52px]">

                        <!-- NAME -->

                        <td class="px-3 py-3">

                            <?php echo e($member->first_name); ?>

                            <?php echo e($member->last_name); ?>


                        </td>

                        <!-- EMAIL -->

                        <td class="px-3 py-3 text-gray-600 text-[11px]">

                            <?php echo e($member->user->email); ?>


                        </td>

                        <!-- STUDENT ID -->

                        <td class="px-3 py-3">

                            <?php echo e($member->student_number); ?>


                        </td>

                        <!-- YEAR -->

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

                                <?php case ('expired'): ?>
                                    <span class="px-2 py-[2px] text-[10px] rounded bg-gray-200 text-gray-700">

                                        Expired

                                    </span>
                                <?php break; ?>
                            <?php endswitch; ?>

                        </td>

                        <!-- ACTIONS -->

                        <td class="px-3 py-3">

                            <?php

                                $restricted =
                                    auth()->user()->role === 'officer' &&
                                    in_array($member->user->role, ['admin', 'officer']);

                            ?>

                            <div class="flex items-center justify-center gap-2">

                                <!-- VIEW ALWAYS ALLOWED -->

                                <button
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
'<?php echo e($member->user->status); ?>',
'<?php echo e($member->created_at->format('F d, Y h:i A')); ?>',
'<?php echo e($member->membership_id ?? 'Not Assigned Yet'); ?>'
)"
                                    class="hover:opacity-80 transition">

                                    <img src="<?php echo e(asset('Images/member-mngt-imgs/view.png')); ?>"
                                        class="w-4 h-4 object-contain">

                                </button>


                                <?php if(!$restricted): ?>
                                    <!-- EDIT -->

                                    <button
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
'<?php echo e($member->user->role); ?>'
)"
                                        class="hover:opacity-80 transition">

                                        <img src="<?php echo e(asset('Images/member-mngt-imgs/pencil.png')); ?>"
                                            class="w-4 h-4 object-contain">

                                    </button>


                                    <!-- MENU -->

                                    <div class="relative">

                                        <button onclick="toggleMemberMenu(<?php echo e($member->id); ?>)"
                                            class="hover:opacity-80 transition">

                                            <img src="<?php echo e(asset('Images/member-mngt-imgs/dots.png')); ?>"
                                                class="w-4 h-4 object-contain">

                                        </button>

                                        <div id="member-menu-<?php echo e($member->id); ?>"
                                            class="hidden absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg z-50">

                                            

                                            <?php if($member->user->role === 'applicant' && $member->user->status === 'pending'): ?>
                                                <form action="<?php echo e(route('admin.members.approve', $member->id)); ?>"
                                                    method="POST">

                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>

                                                    <button type="submit"
                                                        class="block w-full text-left px-3 py-2 text-xs text-green-600 hover:bg-gray-100">

                                                        Approve Applicant

                                                    </button>

                                                </form>
                                            <?php endif; ?>


                                            

                                            <?php if($member->user->status === 'active'): ?>
                                                <form action="<?php echo e(route('admin.members.suspend', $member->id)); ?>"
                                                    method="POST">

                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>

                                                    <button type="submit"
                                                        class="block w-full text-left px-3 py-2 text-xs text-yellow-600 hover:bg-gray-100">

                                                        Suspend Account

                                                    </button>

                                                </form>
                                            <?php endif; ?>


                                            

                                            <?php if($member->user->status === 'suspended'): ?>
                                                <form action="<?php echo e(route('admin.members.activate', $member->id)); ?>"
                                                    method="POST">

                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>

                                                    <button type="submit"
                                                        class="block w-full text-left px-3 py-2 text-xs text-blue-600 hover:bg-gray-100">

                                                        Activate Account

                                                    </button>

                                                </form>
                                            <?php endif; ?>


                                            

                                            <form action="<?php echo e(route('admin.members.destroy', $member->id)); ?>"
                                                method="POST"
                                                onsubmit="return confirm('Archive this user? The account can still be restored or permanently deleted later.')">

                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>

                                                <button type="submit"
                                                    class="block w-full text-left px-3 py-2 text-xs text-red-600 hover:bg-gray-100">

                                                    Archive User

                                                </button>

                                            </form>

                                        </div>

                                    </div>
                                <?php else: ?>
                                    <!-- LOCKED FOR OFFICERS -->

                                    <div class="opacity-30 cursor-not-allowed">

                                        <img src="<?php echo e(asset('Images/member-mngt-imgs/lock.png')); ?>"
                                            class="w-4 h-4 object-contain">

                                    </div>
                                <?php endif; ?>

                            </div>

                        </td>

                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </tbody>

        </table>

    </div>

</div>


<script>
    function toggleMemberMenu(memberId) {

        document
            .querySelectorAll('[id^="member-menu-"]')
            .forEach(menu => {

                if (menu.id !== 'member-menu-' + memberId) {

                    menu.classList.add('hidden');

                }

            });

        document
            .getElementById('member-menu-' + memberId)
            .classList.toggle('hidden');

    }


    document.addEventListener('click', function(event) {

        if (!event.target.closest('.relative')) {

            document
                .querySelectorAll('[id^="member-menu-"]')
                .forEach(menu => {

                    menu.classList.add('hidden');

                });

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/partials/members-table.blade.php ENDPATH**/ ?>